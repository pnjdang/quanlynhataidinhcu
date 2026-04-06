<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use PhpOffice\PhpSpreadsheet\IOFactory;
use app\modules\quanly\models\DuAn;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\NenDat;
use app\modules\commons\models\Phuongxa;

/**
 * Controller for importing data from Excel to resettlement models.
 */
class ImportController extends Controller
{
    /**
     * Import data from the specified Excel file.
     * @param string $filePath The path to the Excel file.
     * @return int Exit code.
     */
    public function actionIndex($filePath)
    {
        if (!file_exists($filePath)) {
            echo "File not found: $filePath\n";
            return ExitCode::UNSPECIFIED_ERROR;
        }

        echo "Loading Excel file: $filePath...\n";
        try {
            $spreadsheet = IOFactory::load($filePath);
        } catch (\Exception $e) {
            echo "Error loading file: " . $e->getMessage() . "\n";
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            echo "Processing 'total' sheet...\n";
            $this->processTotalSheet($spreadsheet->getSheetByName('total'));

            echo "Processing 'detail' sheet...\n";
            $this->processDetailSheet($spreadsheet->getSheetByName('detail'));

            $transaction->commit();
            echo "Import completed successfully!\n";
            return ExitCode::OK;
        } catch (\Exception $e) {
            $transaction->rollBack();
            echo "Error during import: " . $e->getMessage() . "\n";
            echo $e->getTraceAsString() . "\n";
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    /**
     * Process the 'total' sheet to populate DuAn, ChungCu, and KhuTdc.
     */
    protected function processTotalSheet($sheet)
    {
        if (!$sheet) {
            echo "Warning: 'total' sheet not found.\n";
            return;
        }

        $data = $sheet->toArray(null, true, true, true);
        $headers = array_shift($data); // First row is header

        foreach ($data as $rowIndex => $row) {
            $maDuan = $row['B'] ?? null;
            if (empty($maDuan)) continue;

            echo "  Processing row " . $rowIndex . ": " . ($row['C'] ?? 'Unknown Project') . "\n";

            // Find or Create DuAn
            $duAn = DuAn::findOne(['ma' => $maDuan]) ?: new DuAn();
            $duAn->ma = (string)$maDuan;
            $duAn->ten = $row['C'] ?? null;
            $duAn->chudautu = $row['D'] ?? null; // Based on common field order
            
            // Map PhuongXa
            if (!empty($row['H'])) {
                $px = Phuongxa::find()->where(['ilike', 'ten', trim($row['H'])])->one();
                if ($px) $duAn->phuongxa_id = $px->id;
            }
            
            $duAn->diachi = $row['I'] ?? null; // Adjusted based on research sample
            $duAn->loai = $row['L'] ?? null;
            $duAn->tong = floatval($row['M'] ?? 0);
            $duAn->botri = floatval($row['N'] ?? 0);
            $duAn->sl_trong = floatval($row['O'] ?? 0);
            $duAn->status = 1;

            if (!$duAn->save()) {
                throw new \Exception("Failed to save DuAn at row $rowIndex: " . json_encode($duAn->errors));
            }

            // Create ChungCu or KhuTdc based on 'Loại'
            $loai = strtolower($row['L'] ?? '');
            if (strpos($loai, 'căn hộ') !== false || strpos($loai, 'chung cư') !== false) {
                $this->upsertChungCu($duAn, $row);
            } else if (strpos($loai, 'nền đất') !== false || strpos($loai, 'nền') !== false) {
                $this->upsertKhuTdc($duAn, $row);
            }
        }
    }

    protected function upsertChungCu($duAn, $row)
    {
        $tenChungCu = $row['D'] ?? $duAn->ten; // Sometimes column D is specific name
        $chungCu = ChungCu::findOne(['duan_id' => $duAn->id, 'ten_chungcu' => $tenChungCu]) ?: new ChungCu();
        $chungCu->duan_id = $duAn->id;
        $chungCu->ten_chungcu = $tenChungCu;
        $chungCu->sotang = (int)($row['E'] ?? 0);
        $chungCu->block = (string)($row['F'] ?? '');
        $chungCu->tongso_can = (int)($row['G'] ?? 0);
        $chungCu->phuongxa_id = $duAn->phuongxa_id;
        $chungCu->diachi = $duAn->diachi;
        $chungCu->botri = floatval($row['N'] ?? 0);
        $chungCu->sl_trong = floatval($row['O'] ?? 0);
        $chungCu->ma_dinhdanh = (string)($row['B'] ?? ''); // Use project code as identifier for now
        $chungCu->status = 1;

        if (!$chungCu->save()) {
            throw new \Exception("Failed to save ChungCu for DuAn " . $duAn->ma . ": " . json_encode($chungCu->errors));
        }
    }

    protected function upsertKhuTdc($duAn, $row)
    {
        $tenKhu = $row['D'] ?? $duAn->ten;
        $khu = KhuTdc::findOne(['duan_id' => $duAn->id, 'ten_khu' => $tenKhu]) ?: new KhuTdc();
        $khu->duan_id = $duAn->id;
        $khu->ten_khu = $tenKhu;
        $khu->tongso_can = (int)($row['G'] ?? 0); // For KhuTdc this is total plots
        $khu->phuongxa_id = $duAn->phuongxa_id;
        $khu->diachi = $duAn->diachi;
        $khu->botri = floatval($row['N'] ?? 0);
        $khu->sl_trong = floatval($row['O'] ?? 0);
        $khu->ma_dinhdanh = (string)($row['B'] ?? '');
        $khu->status = 1;

        if (!$khu->save()) {
            throw new \Exception("Failed to save KhuTdc for DuAn " . $duAn->ma . ": " . json_encode($khu->errors));
        }
    }

    /**
     * Process the 'detail' sheet to populate CanHo and NenDat.
     */
    protected function processDetailSheet($sheet)
    {
        if (!$sheet) {
            echo "Warning: 'detail' sheet not found.\n";
            return;
        }

        $data = $sheet->toArray(null, true, true, true);
        $headers = array_shift($data);

        foreach ($data as $rowIndex => $row) {
            $maParent = $row['A'] ?? null; // mã định danh
            $maUnit = $row['C'] ?? null;   // Mã căn/lô
            if (empty($maParent) || empty($maUnit)) continue;

            $loai = strtolower($row['N'] ?? ''); // Column N is 'Loại' (CH vs ND)
            
            if ($loai == 'ch' || strpos($loai, 'căn') !== false) {
                $this->upsertCanHo($row);
            } else {
                $this->upsertNenDat($row);
            }
        }
    }

    protected function upsertCanHo($row)
    {
        $maParent = $row['A'];
        $maUnit = $row['C'];
        
        $parent = ChungCu::findOne(['ma_dinhdanh' => (string)$maParent]);
        if (!$parent) {
            // Find by project code if identifier doesn't match perfectly
            $duan = DuAn::findOne(['ma' => (string)$maParent]);
            if ($duan) {
                $parent = ChungCu::findOne(['duan_id' => $duan->id]);
            }
        }

        if (!$parent) return; // Skip if no parent found

        $unit = CanHo::findOne(['chungcu_id' => $parent->id, 'sohieu_can' => (string)$maUnit]) ?: new CanHo();
        $unit->chungcu_id = $parent->id;
        $unit->sohieu_can = (string)$maUnit;
        $unit->tang = (string)($row['D'] ?? '');
        $unit->khoi = (string)($row['E'] ?? '');
        $unit->dientich = floatval($row['F'] ?? 0);
        $unit->ngay_tiepnhan = $this->formatDate($row['I'] ?? null);
        $unit->ngay_bangiao = $this->formatDate($row['J'] ?? null);
        $unit->dv_bangiao = (string)($row['K'] ?? '');
        $unit->quyetdinh = (string)($row['L'] ?? '');
        
        // Status mapping (tiendo_id)
        $statusStr = strtolower($row['M'] ?? '');
        if (strpos($statusStr, 'đã bố trí') !== false) {
             $unit->tiendo_id = 2; // ID for 'Đã hoàn thành bố trí'
        } else {
             $unit->tiendo_id = 1;
        }
        $unit->status = 1;

        if (!$unit->save()) {
            echo "    Warning: Could not save CanHo " . $maUnit . ": " . json_encode($unit->errors) . "\n";
        }
    }

    protected function upsertNenDat($row)
    {
        $maParent = $row['A'];
        $maUnit = $row['C'];

        $parent = KhuTdc::findOne(['ma_dinhdanh' => (string)$maParent]);
        if (!$parent) {
            $duan = DuAn::findOne(['ma' => (string)$maParent]);
            if ($duan) {
                $parent = KhuTdc::findOne(['duan_id' => $duan->id]);
            }
        }

        if (!$parent) return;

        $unit = NenDat::findOne(['khu_tdc_id' => $parent->id, 'sohieu_can' => (string)$maUnit]) ?: new NenDat();
        $unit->khu_tdc_id = $parent->id;
        $unit->sohieu_can = (string)$maUnit; // For NenDat, sohieu_can is used as identifier too
        $unit->dientich = floatval($row['F'] ?? 0);
        $unit->ngay_tiepnhan = $this->formatDate($row['I'] ?? null);
        $unit->ngay_bangiao = $this->formatDate($row['J'] ?? null);
        $unit->dv_bangiao = (string)($row['K'] ?? '');
        $unit->quyetdinh = (string)($row['L'] ?? '');

        $statusStr = strtolower($row['M'] ?? '');
        if (strpos($statusStr, 'đã bố trí') !== false) {
             $unit->tiendo_id = 2;
        } else {
             $unit->tiendo_id = 1;
        }
        $unit->status = 1;

        if (!$unit->save()) {
            echo "    Warning: Could not save NenDat " . $maUnit . ": " . json_encode($unit->errors) . "\n";
        }
    }

    protected function formatDate($date)
    {
        if (empty($date)) return null;
        if (is_numeric($date)) {
            // Excel serial date to YYYY-MM-DD
            return date('Y-m-d', ($date - 25569) * 86400);
        }
        if (preg_match('/(\d{1,2})\/(\d{1,2})\/(\d{4})/', $date, $matches)) {
            return "{$matches[3]}-{$matches[2]}-{$matches[1]}";
        }
        return $date;
    }
}
