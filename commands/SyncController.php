<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use PhpOffice\PhpSpreadsheet\IOFactory;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\NenDat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SyncController extends Controller
{
    /**
     * Đồng bộ dữ liệu từ file Excel vào bảng can_ho và nen_dat (Chỉ sheet Visible)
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
            
            foreach ($spreadsheet->getSheetNames() as $index => $sheetName) {
                $sheet = $spreadsheet->getSheet($index);
                
                // CHỈ XỬ LÝ SHEET ĐANG HIỂN THỊ
                if ($sheet->getSheetState() !== Worksheet::SHEETSTATE_VISIBLE) {
                    echo "Skipping hidden sheet: $sheetName\n";
                    continue;
                }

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
            $ts = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToTimestamp($date);
            return date('Y-m-d', $ts);
        }
        
        $dateStr = (string)$date;
        // Thử format DD/MM/YYYY
        $d = \DateTime::createFromFormat('d/m/Y', $dateStr);
        if ($d && $d->format('d/m/Y') === $dateStr) {
            return $d->format('Y-m-d');
        }
        
        // Thử format MM/DD/YYYY
        $d = \DateTime::createFromFormat('m/d/Y', $dateStr);
        if ($d && $d->format('m/d/Y') === $dateStr) {
            return $d->format('Y-m-d');
        }

        // Fallback dùng strtotime
        $ts = strtotime(str_replace('/', '-', $dateStr));
        if ($ts) return date('Y-m-d', $ts);

        return null;
    }

    protected function syncCanHo($sheet)
    {
        echo "Syncing Apartments (Sheet: " . $sheet->getTitle() . ")...\n";
        $data = $sheet->toArray(null, true, true, true);
        
        // Tìm dòng tiêu đề (Dòng chứa 'chungcu_id')
        $headerRowIndex = -1;
        foreach ($data as $idx => $row) {
            if (isset($row['B']) && $row['B'] === 'chungcu_id') {
                $headerRowIndex = $idx;
                break;
            }
        }

        if ($headerRowIndex === -1) {
            echo "  Warning: Could not find header row with 'chungcu_id' in sheet " . $sheet->getTitle() . "\n";
            return;
        }

        $headers = $data[$headerRowIndex];
        // Xóa các hàng trước và bao gồm cả hàng tiêu đề để còn lại dữ liệu
        for ($i = 0; $i <= $headerRowIndex; $i++) {
            unset($data[$i]);
        }

        $countUpdate = 0;
        $countInsert = 0;

        foreach ($data as $rowIndex => $row) {
            $chungcuId = $row['B'] ?? null; 
            $sohieuCan = $row['C'] ?? null; 
            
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
                
                // Handle ID fields (set to null if empty or 0)
                if (strpos($field, '_id') !== false && (empty($value) || $value == 0)) {
                    $value = null;
                }
                // Handle Date fields
                elseif (strpos($field, 'ngay_') === 0 || $field == 'thoi_han_su_dung') {
                    $value = $this->formatDate($value);
                } elseif (in_array($field, ['trangthai_capgiay', 'trangthai_noptien', 'trangthai_loai', 'trangthai_dacbiet'])) {
                    $value = ($value === null || $value === '') ? null : (bool)$value;
                } elseif (in_array($field, ['dientich', 'giatri_hd', 'd_sotien_thu', 'd_sotien_conlai'])) {
                    $value = $value !== null ? floatval($value) : null;
                }
                
                $model->$field = $value;
            }

            if ($model->isNewRecord) $model->status = 1;

            if (!$model->save(false)) {
                echo "  Error at row $rowIndex: Failed to save Apartment $sohieuCan\n";
            }
        }
        echo "  Done. Updated: $countUpdate, Inserted: $countInsert\n";
    }

    protected function syncNenDat($sheet)
    {
        echo "Syncing Land Plots (Sheet: " . $sheet->getTitle() . ")...\n";
        $data = $sheet->toArray(null, true, true, true);
        
        // Tìm dòng tiêu đề (Dòng chứa 'khu_tdc_id')
        $headerRowIndex = -1;
        foreach ($data as $idx => $row) {
            if (isset($row['A']) && $row['A'] === 'khu_tdc_id') {
                $headerRowIndex = $idx;
                break;
            }
        }

        if ($headerRowIndex === -1) {
            echo "  Warning: Could not find header row with 'khu_tdc_id' in sheet " . $sheet->getTitle() . "\n";
            return;
        }

        $headers = $data[$headerRowIndex];
        for ($i = 0; $i <= $headerRowIndex; $i++) {
            unset($data[$i]);
        }

        $countUpdate = 0;
        $countInsert = 0;

        foreach ($data as $rowIndex => $row) {
            $khuTdcId = $row['A'] ?? null;
            $sohieuCan = $row['B'] ?? null;
            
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
                
                // Handle ID fields (set to null if empty or 0)
                if (strpos($field, '_id') !== false && (empty($value) || $value == 0)) {
                    $value = null;
                }
                // Handle Date fields
                elseif (strpos($field, 'ngay_') === 0) {
                    $value = $this->formatDate($value);
                } elseif (in_array($field, ['trangthai_capgiay', 'trangthai_noptien'])) {
                    $value = ($value === null || $value === '') ? null : (bool)$value;
                } elseif (in_array($field, ['dientich', 'giatri_hd', 'lat', 'long', 'd_sotien_thu', 'd_sotien_conlai'])) {
                    $value = $value !== null ? floatval($value) : null;
                }
                
                $model->$field = $value;
            }

            if ($model->isNewRecord) $model->status = 1;

            if (!$model->save(false)) {
                echo "  Error at row $rowIndex: Failed to save Land Plot $sohieuCan\n";
            }
        }
        echo "  Done. Updated: $countUpdate, Inserted: $countInsert\n";
    }
}
