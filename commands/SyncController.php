<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use PhpOffice\PhpSpreadsheet\IOFactory;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\NenDat;

class SyncController extends Controller
{
    /**
     * Đồng bộ dữ liệu từ file Excel vào bảng can_ho và nen_dat
     * @param string $filePath Đường dẫn tới file Excel
     */
    public function actionIndex($filePath)
    {
        if (!file_exists($filePath)) {
            echo "File not found: $filePath\n";
            return ExitCode::UNSPECIFIED_ERROR;
        }

        try {
            echo "Loading Excel file: $filePath...\n";
            $spreadsheet = IOFactory::load($filePath);
            $transaction = Yii::$app->db->beginTransaction();
            
            foreach ($spreadsheet->getSheetNames() as $sheetName) {
                $sheet = $spreadsheet->getSheetByName($sheetName);
                if (strpos(mb_strtolower($sheetName), 'can_ho') !== false) {
                    $this->syncCanHo($sheet);
                } elseif (strpos(mb_strtolower($sheetName), 'nen_dat') !== false) {
                    $this->syncNenDat($sheet);
                }
            }
            
            $transaction->commit();
            echo "Sync completed successfully!\n";
            return ExitCode::OK;
        } catch (\Exception $e) {
            if (isset($transaction)) $transaction->rollBack();
            echo "Error: " . $e->getMessage() . "\n";
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    /**
     * Định dạng lại ngày tháng từ Excel/String sang Y-m-d
     */
    protected function formatDate($date)
    {
        if (empty($date)) return null;
        if (is_numeric($date)) {
            $ts = ($date - 25569) * 86400;
            return date('Y-m-d', $ts);
        }
        if (preg_match('/(\d{1,2})\/(\d{1,2})\/(\d{4})/', (string)$date, $matches)) {
            return sprintf('%04d-%02d-%02d', $matches[3], $matches[2], $matches[1]);
        }
        return null;
    }

    protected function syncCanHo($sheet)
    {
        echo "Syncing Apartments (Sheet: " . $sheet->getTitle() . ")...\n";
        $data = $sheet->toArray(null, true, true, true);
        
        // Row 1 (index 1) contains DB field names based on inspection
        $headers = $data[1] ?? []; 
        unset($data[0], $data[1]); // Skip descriptive row and header row

        $countUpdate = 0;
        $countInsert = 0;

        foreach ($data as $rowIndex => $row) {
            $chungcuId = $row['B'] ?? null; // Column B: chungcu_id
            $sohieuCan = $row['C'] ?? null; // Column C: sohieu_can
            
            if (empty($chungcuId) || empty($sohieuCan) || !is_numeric($chungcuId)) continue;

            $model = CanHo::find()->where([
                'chungcu_id' => $chungcuId, 
                'sohieu_can' => (string)$sohieuCan
            ])->one();

            if ($model) {
                $countUpdate++;
            } else {
                $model = new CanHo();
                $countInsert++;
            }

            foreach ($headers as $col => $field) {
                if (empty($field) || !$model->hasAttribute($field)) continue;
                
                $value = $row[$col] ?? null;
                
                // Handle Date fields
                if (strpos($field, 'ngay_') === 0 || $field == 'thoi_han_su_dung') {
                    $value = $this->formatDate($value);
                } 
                // Handle Boolean fields
                elseif (in_array($field, [
                    'trangthai_capgiay', 'trangthai_noptien', 'trangthai_loai', 
                    'trangthai_dacbiet', 'trangthai_noptien'
                ])) {
                    if ($value === null || $value === '') {
                        $value = null;
                    } else {
                        $value = (bool)$value;
                    }
                }
                // Handle Numeric fields
                elseif (in_array($field, ['dientich', 'giatri_hd', 'd_sotien_thu', 'd_sotien_conlai'])) {
                    $value = $value !== null ? floatval($value) : null;
                }
                
                $model->$field = $value;
            }

            // Set default status if new
            if ($model->isNewRecord) {
                $model->status = 1;
            }

            if (!$model->save(false)) {
                echo "  Error at row $rowIndex: Failed to save Apartment $sohieuCan\n";
                print_r($model->getErrors());
            }
        }
        echo "  Done. Updated: $countUpdate, Inserted: $countInsert\n";
    }

    protected function syncNenDat($sheet)
    {
        echo "Syncing Land Plots (Sheet: " . $sheet->getTitle() . ")...\n";
        $data = $sheet->toArray(null, true, true, true);
        
        // Row 1 (index 1) contains DB field names for nen_dat
        $headers = $data[1] ?? []; 
        unset($data[0], $data[1]); // Skip descriptive row and header row

        $countUpdate = 0;
        $countInsert = 0;

        foreach ($data as $rowIndex => $row) {
            $khuTdcId = $row['A'] ?? null; // Column A: khu_tdc_id
            $sohieuCan = $row['B'] ?? null; // Column B: sohieu_can (Mã nền)
            
            if (empty($khuTdcId) || empty($sohieuCan) || !is_numeric($khuTdcId)) continue;

            $model = NenDat::find()->where([
                'khu_tdc_id' => $khuTdcId, 
                'sohieu_can' => (string)$sohieuCan
            ])->one();

            if ($model) {
                $countUpdate++;
            } else {
                $model = new NenDat();
                $countInsert++;
            }

            foreach ($headers as $col => $field) {
                if (empty($field) || !$model->hasAttribute($field)) continue;
                
                $value = $row[$col] ?? null;
                
                // Handle Date fields
                if (strpos($field, 'ngay_') === 0) {
                    $value = $this->formatDate($value);
                } 
                // Handle Boolean fields
                elseif (in_array($field, ['trangthai_capgiay', 'trangthai_noptien'])) {
                    if ($value === null || $value === '') {
                        $value = null;
                    } else {
                        $value = (bool)$value;
                    }
                }
                // Handle Numeric fields
                elseif (in_array($field, ['dientich', 'giatri_hd', 'lat', 'long', 'd_sotien_thu', 'd_sotien_conlai'])) {
                    $value = $value !== null ? floatval($value) : null;
                }
                
                $model->$field = $value;
            }

            // Set default status if new
            if ($model->isNewRecord) {
                $model->status = 1;
            }

            if (!$model->save(false)) {
                echo "  Error at row $rowIndex: Failed to save Land Plot $sohieuCan\n";
                print_r($model->getErrors());
            }
        }
        echo "  Done. Updated: $countUpdate, Inserted: $countInsert\n";
    }
}
