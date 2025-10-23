<?php

namespace app\modules\danhmuc\controllers;

use Yii;
use app\modules\base\BaseController;
use app\modules\base\Constant;
use app\modules\base\ExcelTemp;
use app\modules\danhmuc\models\ImportHistory;
use app\modules\danhmuc\models\ImportHistorySearch;
use app\services\UtilityService;
use DateTime;
use Exception;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;
use \yii\web\Response;
use yii\web\UploadedFile;

/**
 * DataController implements the CRUD actions for Data model.
 */
class DataController extends BaseController
{

    public $const;

    public function init()
    {
        parent::init();
        $this->const = [
            'title' => 'Nhập dữ liệu hàng loạt',
            'label' => [
                'import' => 'Nhập dữ liệu hàng loạt',
                'detail' => 'Chi tiết',
                'view' => 'Bảng dữ liệu',
                'error-data' => 'Quản lý dữ liệu bị lỗi dữ liệu',
                'error-import' => 'Quản lý dữ liệu bị lỗi nhập liệu'
            ],
            'url' => [
                'import' => 'Nhập dữ liệu hàng loạt',
            ],
        ];
    }

    /**
     * Import data from excel.
     * @param String $table
     * @return mixed
     */
    public function actionImport($table)
    {
        UtilityService::validateTable($table);
        $searchModel = new ImportHistorySearch();
        $searchModel->table = $table;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $request = Yii::$app->request;
        $excelTemp = new ExcelTemp();
        $db = Yii::$app->db;
        $schema = $db->schema->getTableSchema($table);
        $tableData = array_filter($schema->columns, function ($column) {
            return !in_array($column->name, ['id']);
        });

        if ($request->isPost) {
            $folderName = $request->post('folderName');
            $filename = $this->handleFileUpload($excelTemp, $folderName);
            if (!$filename) return $this->redirect(['import', 'table' => $table]);
            $path = Yii::$app->user->identity->username . '/' . $folderName . '/' . $filename;
            list($spreadsheet, $worksheet, $columnNames, $errors) = $this->validateExcelFile($filename, $schema, $folderName);
            $error_file = json_encode($errors, JSON_UNESCAPED_UNICODE);
            if (!empty($errors)) {
                $this->logImportHistory($table, null, false, null, $path, 0, $error_file);
                Yii::$app->session->setFlash('uploadError', implode('<br>', $errors));
                return $this->render('import', [
                    'table' => $table,
                    'excelTemp' => $excelTemp,
                    'const' => $this->const,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
                ]);
            }
            list($dataRows, $allErrors, $errorLog, $record) = $this->processExcelData($worksheet, $schema, $columnNames);
            if (!empty($allErrors)) {
                $this->logImportHistory($table, null, false, $errorLog, $path, $record, null);
                Yii::$app->session->setFlash('uploadError', implode('<br>', $allErrors));
                return $this->render('import', [
                    'table' => $table,
                    'excelTemp' => $excelTemp,
                    'const' => $this->const,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
                ]);
            }
            $insertedIds = $this->insertDataIntoTable($table, $dataRows);
            if ($insertedIds) {
                $historyId = $this->logImportHistory($table, $insertedIds, true, null, $path, $record, null);
                Yii::$app->session->setFlash('uploadSuccess', "Đã nhập thành công " . count($insertedIds) . " bản ghi.");
                return $this->redirect(['detail', 'id' => $historyId]);
            }
        }

        return $this->render('import', [
            'table' => $table,
            'excelTemp' => $excelTemp,
            'const' => $this->const,
            'tableData' => $tableData,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }


    /**
     * Handle file upload.
     */
    private function handleFileUpload($excelTemp, $folderName)
    {
        $excelTemp->fileupload = UploadedFile::getInstance($excelTemp, 'fileupload');
        if (!$excelTemp->fileupload) {
            Yii::$app->session->setFlash('uploadError', 'Vui lòng chọn tệp Excel để tải lên.');
            return false;
        }
        if ($excelTemp->upload($folderName)) {
            return $excelTemp->filename ?? false;
        }

        return false;
    }


    /**
     * Validate the uploaded Excel file.
     */
    private function validateExcelFile($filename, $schema, $folderName)
    {
        $spreadsheet = IOFactory::load('uploads/' . Yii::$app->user->identity->username . '/' . $folderName . '/' . $filename);
        $worksheet = $spreadsheet->getSheet(0);
        $columnNames = $worksheet->rangeToArray("A1:" . $worksheet->getHighestColumn() . "1", NULL, TRUE, FALSE)[0];
        $schemaColumns = array_diff(array_keys($schema->columns), ['id']);
        $errors = [];
        if ($worksheet->getHighestRow() <= 1) {
            $errors[] = "File Excel không có dữ liệu.";
        } else {
            if ($missingColumns = array_diff($schemaColumns, $columnNames)) {
                $errors[] = "Thiếu các cột: " . implode(', ', $missingColumns);
            }
            if ($extraColumns = array_diff($columnNames, $schemaColumns)) {
                $errors[] = "Các cột không hợp lệ: " . implode(', ', $extraColumns);
            }
        }
        return [$spreadsheet, $worksheet, $columnNames, $errors];
    }

    /**
     * Process the Excel data and validate each row.
     */
    private function processExcelData($worksheet, $schema, $columnNames)
    {
        $error_data = [];
        $errors = [];
        $dataRows = [];
        $record = 0;

        for ($row = 2; $row <= $worksheet->getHighestRow(); $row++) {
            $rowData = $worksheet->rangeToArray("A$row:" . $worksheet->getHighestColumn() . "$row", NULL, TRUE, FALSE)[0];
            $data = array_combine($columnNames, $rowData);
            $dataColumn = [];
            foreach ($data as $key => $value) {
                if (!array_key_exists($key, $schema->columns)) continue;

                $columnType = $schema->columns[$key]->type;
                $dbType = $schema->columns[$key]->dbType;
                $isRequired = $schema->columns[$key]->allowNull === false;
                // Format log data
                $dataString = implode(', ', array_map(
                    fn($k, $v) => "$k: " . ($v !== null && $v !== '' ? $v : 'null'),
                    array_keys($data),
                    $data
                ));

                // Required field check
                if ($isRequired && ($value === null || $value === '')) {
                    $errorMsg = "{$schema->columns[$key]->name} không được để trống";
                    $errors[] = "Dòng số $row: cột $key là bắt buộc.";

                    if (isset($error_data[$dataString])) {
                        $error_data[$dataString] .= ', ' . $errorMsg;
                    } else {
                        $error_data[$dataString] = $errorMsg;
                    }
                    continue;
                }

                // Numeric check
                if (in_array($columnType, ['integer', 'decimal', 'float']) && $value !== null && $value !== '' && !is_numeric($value)) {
                    $errorMsg = "{$schema->columns[$key]->name} phải là kiểu số";
                    $errors[] = "Dòng số $row: cột $key phải là kiểu số.";

                    if (isset($error_data[$dataString])) {
                        $error_data[$dataString] .= ', ' . $errorMsg;
                    } else {
                        $error_data[$dataString] = $errorMsg;
                    }
                    continue;
                }

                // Date check
                if (in_array($columnType, ['date', 'datetime', 'timestamp']) && $value !== null && $value !== '') {
                    $date = DateTime::createFromFormat('d/m/Y', $value);
                    if (!$date) {
                        $errorMsg = "{$schema->columns[$key]->name} phải có định dạng DD/MM/YYYY";
                        $errors[] = "Dòng số $row: cột $key phải có định dạng DD/MM/YYYY.";

                        if (isset($error_data[$dataString])) {
                            $error_data[$dataString] .= ', ' . $errorMsg;
                        } else {
                            $error_data[$dataString] = $errorMsg;
                        }
                        continue;
                    }
                    $value = $date->format('Y-m-d');
                }

                // Geometry check
                if ($dbType == 'geometry' && $value !== null && $value !== '') {
                    if (!$this->isValidGeometry($value)) {
                        $errorMsg = "{$schema->columns[$key]->name} phải là kiểu dữ liệu WKT";
                        $errors[] = "Dòng số $row: dữ liệu $key yêu cầu phải là kiểu dữ liệu WKT.";

                        if (isset($error_data[$dataString])) {
                            $error_data[$dataString] .= ', ' . $errorMsg;
                        } else {
                            $error_data[$dataString] = $errorMsg;
                        }
                        continue;
                    }
                }

                $dataColumn[$key] = $value;
            }

            if (empty($dataColumn)) continue;

            $dataRows[] = $dataColumn;
            $record++;
        }

        // Convert log error map to final format
        $log_error = [];
        foreach ($error_data as $data => $error) {
            $log_error[] = [
                'data' => $data,
                'error' => $error
            ];
        }
        $errorLog = json_encode($log_error, JSON_UNESCAPED_UNICODE);
        return [$dataRows, $errors, $errorLog, $record];
    }

    /**
     * Insert data into the database table.
     */
    private function insertDataIntoTable($table, $dataRows)
    {
        $lastId = (new \yii\db\Query())
            ->from($table)
            ->max('id');
        Yii::$app->db->createCommand()->batchInsert($table, array_keys($dataRows[0]), $dataRows)->execute();
        $afterIds = (new \yii\db\Query())
            ->select('id')
            ->from($table)
            ->where(['>', 'id', $lastId])
            ->orderBy(['id' => SORT_ASC])
            ->column();
        return $afterIds;
    }

    /**
     * Log the import history.
     */
    private function logImportHistory($table, $insertedIds, $flg, $errors, $url, $record, $error_file)
    {
        $history = new ImportHistory();
        $history->table = $table;
        $history->temp_id = $insertedIds ? json_encode($insertedIds) : null;
        $history->trang_thai = $flg;
        $history->url = $url;
        $history->error_log = $flg ? null : $errors;
        $history->error_file = $error_file;
        $history->record = $record;
        if (!$history->save()) {
            echo '<pre>';
            print_r($history->getErrors());
            echo '<pre>';
            die;
        };

        return $history->id;
    }


    //Download template import
    public function actionTemplate($table)
    {
        $db = Yii::$app->db;

        $schema = $db->schema->getTableSchema($table);

        if (!$schema) {
            throw new NotFoundHttpException('Table not found!');
        }

        $columns = array_keys($schema->columns);
        $excludedColumns = ['id'];
        $columns = array_diff($columns, $excludedColumns);
        $columns = array_values($columns);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set column headers in Excel
        foreach ($columns as $index => $columnName) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($columnLetter . '1', $columnName);  // Set header
        }

        $fileName = $table . '_file_mau.xlsx';

        // Prepare for download
        $response = Yii::$app->response;
        $response->format = Response::FORMAT_RAW;
        $headers = $response->headers;
        $headers->add('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $headers->add('Content-Disposition', "attachment; filename={$fileName}");
        $headers->add('Cache-Control', 'max-age=0');

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $content = ob_get_contents();
        ob_end_clean();

        return $content;
    }

    /**
     * Displays a detail ImportHistory model.
     * @param integer $id
     * @return mixed
     */
    public function actionDetail($id)
    {
        $model = $this->findModel($id);
        $tempIds = is_array($model->temp_id) ? $model->temp_id : json_decode($model->temp_id, true);
        $data = (new \yii\db\Query())
            ->from($model->table)
            ->where(['id' => $tempIds])
            ->all();
        $data = array_map(function ($row) {
            unset($row['id']);
            return $row;
        }, $data);
        $dataProvider = new ArrayDataProvider([
            'allModels' => $data,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('detail', [
            'dataProvider' => $dataProvider,
            'const' => $this->const
        ]);
    }

    // Helper function to check if the geometry is valid GeoJSON
    private function isValidGeoJSON($geometry)
    {
        $decoded = json_decode($geometry, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return false; // Invalid JSON
        }

        if (!isset($decoded['type']) || !isset($decoded['coordinates'])) {
            return false; // Missing required keys
        }
        $validTypes = [
            'Point',
            'LineString',
            'Polygon',
            'MultiPoint',
            'MultiLineString',
            'MultiPolygon',
            'GeometryCollection'
        ];

        if (!in_array($decoded['type'], $validTypes)) {
            return false; // Invalid geometry type
        }

        // Optional: Ensure coordinates is an array
        if (!is_array($decoded['coordinates'])) {
            return false;
        }

        return true;
    }


    // Helper function to check if the geometry is valid WKT
    private function isValidWKT($geometry)
    {
        $geometry = trim($geometry); // Remove leading/trailing whitespace

        // Regular expressions for various WKT formats
        $patterns = [
            'POINT' => '^POINT\s*\(\s*[-+]?\d+(\.\d+)?\s+[-+]?\d+(\.\d+)?\s*\)$',
            'LINESTRING' => '^LINESTRING\s*\(\s*([-+]?\d+(\.\d+)?\s+[-+]?\d+(\.\d+)?(,\s*)?)+\s*\)$',
            'POLYGON' => '^POLYGON\s*\(\s*\(\s*([-+]?\d+(\.\d+)?\s+[-+]?\d+(\.\d+)?(,\s*)?)+\s*\)\s*(,\s*\(\s*([-+]?\d+(\.\d+)?\s+[-+]?\d+(\.\d+)?(,\s*)?)+\s*\)\s*)*\)$',
            'MULTIPOINT' => '^MULTIPOINT\s*\(\s*(\(\s*[-+]?\d+(\.\d+)?\s+[-+]?\d+(\.\d+)?\s*\)(,\s*)?)+\s*\)$',
            'MULTILINESTRING' => '^MULTILINESTRING\s*\(\s*(\(\s*([-+]?\d+(\.\d+)?\s+[-+]?\d+(\.\d+)?(,\s*)?)+\s*\)(,\s*)?)+\s*\)$',
            'MULTIPOLYGON' => '^MULTIPOLYGON\s*\(\s*(\(\s*\(\s*([-+]?\d+(\.\d+)?\s+[-+]?\d+(\.\d+)?(,\s*)?)+\s*\)\s*(,\s*\(\s*([-+]?\d+(\.\d+)?\s+[-+]?\d+(\.\d+)?(,\s*)?)+\s*\)\s*)*\)(,\s*)?)+\s*\)$',
        ];

        foreach ($patterns as $type => $pattern) {
            if (preg_match('/' . $pattern . '/i', $geometry)) {
                return true;
            }
        }
        return false;
    }

    private function isValidGeometry($geometry)
    {
        if ($this->isValidGeoJSON($geometry)) {
            return true;
        }

        if ($this->isValidWKT($geometry)) {
            return true;
        }

        return false;
    }

    public function actionErrorData($id)
    {
        $model = $this->findModel($id);
        $errors = json_decode($model->error_log, true);
        $this->view->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js', [
            'position' => \yii\web\View::POS_HEAD,
        ]);
        $this->view->registerCssFile('https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css');
        $this->view->registerJsFile('https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js', [
            'depends' => [\yii\web\JqueryAsset::class],
        ]);
        $this->view->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
        $this->view->registerJsFile('https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
        $this->view->registerJsFile('https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

        return $this->render('error_data', [
            'model' => $errors,
            'id' => $model->id,
            'const' => $this->const,
        ]);
    }


    /**
     * Finds the ImportHistory model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ImportHistory the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ImportHistory::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    /**
     * Delete an existing DmQuanhuyen model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isPost) {
                if (!empty($model->url)) {
                    $filePath = str_replace('/', DIRECTORY_SEPARATOR, Yii::getAlias('@webroot') . '/uploads/' . $model->url);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                $model->status = Constant::STATUS_DELETED;
                $model->save();
                return [
                    'forcedClose' => true,
                    'redirect' => Url::to(['import', 'table' => $model->table]),
                ];
            } else {
                return [
                    'title' => "Xoá #" . $id,
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                        'const' => $this->const,
                    ]),
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-right', 'data-bs-dismiss' => "modal"]) .
                        Html::submitButton('Xóa', ['class' => 'btn btn-danger'])
                ];
            }
        } else {
            return $this->redirect(['index', 'table' => $model->table]);
        }
    }

    public function actionDeleteAll()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $id = Yii::$app->request->post('id');
        if ($id) {
            $model = $this->findModel($id);
            $model->error_log = null;
            if ($model->save()) {
                return ['success' => true];
            }
        } else {
            ImportHistory::updateAll(['status' => Constant::STATUS_DELETED], ['IS NOT', 'error_file', null]);
            return ['success' => true];
        }
    }

    /**
     * Error history data.
     * @param String $table
     * @return mixed
     */
    public function actionErrorImport()
    {
        $searchModel = new ImportHistorySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['IS NOT', 'error_file', null]);
        return $this->render('error_import', [
            'const' => $this->const,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionView($id)
    {
        $model = ImportHistory::findOne($id);
        if (!$model || !$model->url) {
            throw new NotFoundHttpException('Tệp không tồn tại.');
        }
        $filePath = str_replace('/', DIRECTORY_SEPARATOR, Yii::getAlias('@webroot') . '/uploads/' . $model->url);
        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('Không tìm thấy tệp.');
        }
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        $headers = $rows[0];
        $data = array_slice($rows, 1);
        $provider = new ArrayDataProvider([
            'allModels' => $data,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('view', [
            'headers' => $headers,
            'provider' => $provider,
            'model' => $model,
            'const' => $this->const,
        ]);
    }
}
