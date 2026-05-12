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
        // Sẽ được triển khai ở Task 2
        echo "Placeholder for syncCanHo\n";
    }

    protected function syncNenDat($sheet)
    {
        // Sẽ được triển khai ở Task 3
        echo "Placeholder for syncNenDat\n";
    }
}
