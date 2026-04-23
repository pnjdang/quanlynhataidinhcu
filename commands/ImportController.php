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
 * Controller for importing data from Excel to resettlement models with optimized batch processing.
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
            echo "Total sheet processed.\n";

            echo "Processing 'detail' sheet (Optimized phase)...\n";
            $this->processDetailSheetOptimized($spreadsheet->getSheetByName('detail'));
            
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
     * This remains relatively efficient given 250+ projects.
     */
    protected function processTotalSheet($sheet)
    {
        if (!$sheet) {
            echo "Warning: 'total' sheet not found.\n";
            return;
        }

        $data = $sheet->toArray(null, true, true, true);
        $headers = array_shift($data);

        foreach ($data as $rowIndex => $row) {
            $maDinhDanh = $row['B'] ?? null;
            if (empty($maDinhDanh)) continue;

            $tenDuAn = trim($row['C'] ?? 'Unknown Project');
            echo "  Processing row " . $rowIndex . ": " . $tenDuAn . "\n";

            $duAn = DuAn::find()->where(['ten' => $tenDuAn])->one();
            if (!$duAn) {
                $duAn = new DuAn();
                $duAn->ma = (string)$maDinhDanh;
                $duAn->ten = $tenDuAn;
                $duAn->chudautu = null;
                
                $px = Phuongxa::find()->where(['ilike', 'ten', trim($row['K'] ?? '')])->one();
                if (!$px && !empty($row['H'])) {
                    $px = Phuongxa::find()->where(['ilike', 'ten', trim($row['H'])])->one();
                }
                if ($px) $duAn->phuongxa_id = $px->id;
                
                $diachiParts = [];
                if (!empty($row['G'])) $diachiParts[] = trim($row['G']);
                if (!empty($row['K'])) $diachiParts[] = trim($row['K']);
                $duAn->diachi = implode(', ', $diachiParts);
                
                $duAn->loai = $row['L'] ?? null;
                $duAn->tong = 0;
                $duAn->botri = 0;
                $duAn->sl_trong = 0;
                $duAn->status = 1;

                // Coordinates from Column Q: "lat, long"
                $coords = explode(',', $row['Q'] ?? '');
                if (count($coords) == 2) {
                    $lat = trim($coords[0]);
                    $long = trim($coords[1]);
                    if (is_numeric($lat) && is_numeric($long)) {
                        $duAn->lat = $lat;
                        $duAn->long = $long;
                        $duAn->geom = new \yii\db\Expression("ST_GeomFromText('POINT($long $lat)', 4326)");
                    }
                }

                if (!$duAn->save(false)) {
                    throw new \Exception("Failed to save DuAn at row $rowIndex: " . json_encode($duAn->errors));
                }
            }

            $loai = mb_strtolower($row['L'] ?? '');
            if (strpos($loai, 'nền đất') !== false || strpos($loai, 'nền') !== false || $loai == 'nd') {
                $this->upsertKhuTdc($duAn, $row);
            } else {
                 $this->upsertChungCu($duAn, $row);
            }
        }
    }

    protected function upsertChungCu($duAn, $row)
    {
        $maDinhDanh = (string)($row['B'] ?? '');
        $chungCu = ChungCu::findOne(['ma_dinhdanh' => $maDinhDanh]);
        if (!$chungCu) {
            $chungCu = new ChungCu();
        }

        $tenChungCu = $row['D'] ?? $duAn->ten;
        $chungCu->duan_id = $duAn->id;
        $chungCu->ten_chungcu = $tenChungCu;
        $chungCu->sotang = 0;
        $chungCu->block = (string)($row['E'] ?? '');
        $chungCu->tongso_can = 0;
        $chungCu->phuongxa_id = $duAn->phuongxa_id;
        $chungCu->diachi = $duAn->diachi;
        $chungCu->botri = 0;
        $chungCu->sl_trong = 0;
        $chungCu->ma_dinhdanh = $maDinhDanh;
        $chungCu->status = 1;

        $coords = explode(',', $row['Q'] ?? '');
        if (count($coords) == 2) {
            $lat = trim($coords[0]);
            $long = trim($coords[1]);
            if (is_numeric($lat) && is_numeric($long)) {
                $chungCu->lat = $lat;
                $chungCu->long = $long;
                $chungCu->geom = new \yii\db\Expression("ST_GeomFromText('POINT($long $lat)', 4326)");
            }
        }

        if (!$chungCu->save(false)) {
            throw new \Exception("Failed to save ChungCu for DuAn " . $duAn->ma . ": " . json_encode($chungCu->errors));
        }
    }

    protected function upsertKhuTdc($duAn, $row)
    {
        $maDinhDanh = (string)($row['B'] ?? '');
        $khu = KhuTdc::findOne(['ma_dinhdanh' => $maDinhDanh]);
        if (!$khu) {
            $khu = new KhuTdc();
        }

        $tenKhu = $row['D'] ?? $duAn->ten;
        $khu->duan_id = $duAn->id;
        $khu->ten_khu = $tenKhu;
        $khu->tongso_can = 0;
        $khu->phuongxa_id = $duAn->phuongxa_id;
        $khu->diachi = $duAn->diachi;
        $khu->botri = 0;
        $khu->sl_trong = 0;
        $khu->ma_dinhdanh = $maDinhDanh;
        $khu->status = 1;

        $coords = explode(',', $row['Q'] ?? '');
        if (count($coords) == 2) {
            $lat = trim($coords[0]);
            $long = trim($coords[1]);
            if (is_numeric($lat) && is_numeric($long)) {
                $khu->lat = $lat;
                $khu->long = $long;
                $khu->geom = new \yii\db\Expression("ST_GeomFromText('POINT($long $lat)', 4326)");
            }
        }

        if (!$khu->save(false)) {
            throw new \Exception("Failed to save KhuTdc for DuAn " . $duAn->ma . ": " . json_encode($khu->errors));
        }
    }

    /**
     * Optimized process for 'detail' sheet using pre-fetching and batch inserts.
     */
    protected function processDetailSheetOptimized($sheet)
    {
        if (!$sheet) {
            echo "Warning: 'detail' sheet not found.\n";
            return;
        }

        $data = $sheet->toArray(null, true, true, true);
        $headers = array_shift($data);

        echo "  Pre-fetching lookup tables...\n";
        
        // Lookup for Parents
        $chungCuLookup = [];
        $cms = ChungCu::find()->select(['id', 'ma_dinhdanh'])->asArray()->all();
        foreach ($cms as $cm) $chungCuLookup[(string)$cm['ma_dinhdanh']] = $cm['id'];

        $khuLookup = [];
        $ks = KhuTdc::find()->select(['id', 'ma_dinhdanh'])->asArray()->all();
        foreach ($ks as $k) $khuLookup[(string)$k['ma_dinhdanh']] = $k['id'];

        $existingCanHo = [];
        $existingNenDat = [];

        // Backup mapping by Project Code if needed
        $duAnLookup = [];
        $das = DuAn::find()->select(['id', 'ma'])->asArray()->all();
        foreach ($das as $da) $duAnLookup[(string)$da['ma']] = $da['id'];

        // Determine parent ID helper
        $getParentId = function($maParent, $isCh) use (&$chungCuLookup, &$khuLookup, &$duAnLookup) {
            $maParent = (string)$maParent;
            if ($isCh) {
                if (isset($chungCuLookup[$maParent])) return $chungCuLookup[$maParent];
                if (isset($duAnLookup[$maParent])) {
                    $cmId = ChungCu::find()->select(['id'])->where(['duan_id' => $duAnLookup[$maParent]])->scalar();
                    if ($cmId) {
                        $chungCuLookup[$maParent] = $cmId;
                        return $cmId;
                    }
                }
            } else {
                if (isset($khuLookup[$maParent])) return $khuLookup[$maParent];
                if (isset($duAnLookup[$maParent])) {
                    $kId = KhuTdc::find()->select(['id'])->where(['duan_id' => $duAnLookup[$maParent]])->scalar();
                    if ($kId) {
                        $khuLookup[$maParent] = $kId;
                        return $kId;
                    }
                }
            }
            return null;
        };

        echo "  Processing " . count($data) . " rows...\n";
        
        $canHoToInsert = [];
        $nenDatToInsert = [];

        $now = date('Y-m-d H:i:s');
        $counts = ['total' => count($data), 'skipped_no_parent' => 0, 'skipped_duplicate' => 0, 'ch' => 0, 'nd' => 0];

        foreach ($data as $rowIndex => $row) {
            $maParent = $row['A'] ?? null;
            $maUnit = $row['C'] ?? null;
            if (empty($maParent) || empty($maUnit)) {
                $counts['skipped_no_parent']++;
                continue;
            }

            $loai = mb_strtolower($row['N'] ?? '');
            $isCh = ($loai == 'ch' || strpos($loai, 'căn') !== false);
            
            $parentId = $getParentId($maParent, $isCh);
            if (!$parentId) {
                // Try the other type just in case 'Loại' is misleading in 'detail'
                $parentId = $getParentId($maParent, !$isCh);
                if ($parentId) {
                    $isCh = !$isCh; // Switch type if found in the other table
                } else {
                    $counts['skipped_no_parent']++;
                    if ($rowIndex % 1000 == 0) echo "    Warning: Row $rowIndex - Parent not found for identifier: $maParent\n";
                    continue;
                }
            }

            if ($rowIndex % 1000 == 0) {
                echo "    Reading row $rowIndex...\n";
            }

            // Status mapping
            $statusStr = mb_strtolower($row['M'] ?? '');
            $tiendoId = (strpos($statusStr, 'đã bố trí') !== false) ? 2 : 1;

            $dataRow = [
                'sohieu_can' => (string)$maUnit,
                'dientich' => floatval($row['F'] ?? 0),
                'dai' => (string)($row['G'] ?? ''),
                'rong' => (string)($row['H'] ?? ''),
                'dv_bangiao' => (string)($row['K'] ?? ''),
                'quyetdinh' => (string)($row['L'] ?? ''),
                'tiendo_id' => $tiendoId,
                'status' => 1,
                'updated_at' => $now,
                'updated_by' => 0,
                'created_at' => $now,
                'created_by' => 0,
            ];

            // Add date fields safely
            $ntn = $this->formatDate($row['I'] ?? null);
            if ($ntn !== false) $dataRow['ngay_tiepnhan'] = $ntn;
            $nbg = $this->formatDate($row['J'] ?? null);
            if ($nbg !== false) $dataRow['ngay_bangiao'] = $nbg;

            if ($isCh) {
                $dataRow['chungcu_id'] = $parentId;
                $dataRow['tang'] = (string)($row['D'] ?? '');
                $dataRow['khoi'] = (string)($row['E'] ?? '');
                $canHoToInsert[] = array_values($this->orderedColumns($dataRow, 'can_ho'));
                $counts['ch']++;
                
                if (count($canHoToInsert) >= 100) {
                    Yii::$app->db->createCommand()->batchInsert('can_ho', array_keys($this->orderedColumns([], 'can_ho')), $canHoToInsert)->execute();
                    $canHoToInsert = [];
                    echo "    ... Inserted 100 apartments\n";
                }
            } else {
                $dataRow['khu_tdc_id'] = $parentId;
                $nenDatToInsert[] = array_values($this->orderedColumns($dataRow, 'nen_dat'));
                $counts['nd']++;

                if (count($nenDatToInsert) >= 100) {
                    Yii::$app->db->createCommand()->batchInsert('nen_dat', array_keys($this->orderedColumns([], 'nen_dat')), $nenDatToInsert)->execute();
                    $nenDatToInsert = [];
                    echo "    ... Inserted 100 land plots\n";
                }
            }
        }

        echo "  Summary: CH: " . $counts['ch'] . ", ND: " . $counts['nd'] . ", Skipped (No Parent): " . $counts['skipped_no_parent'] . "\n";

        // Final Flush for remaining records
        if (!empty($canHoToInsert)) {
            echo "  Inserting remaining " . count($canHoToInsert) . " apartments...\n";
            Yii::$app->db->createCommand()->batchInsert('can_ho', array_keys($this->orderedColumns([], 'can_ho')), $canHoToInsert)->execute();
        }
        if (!empty($nenDatToInsert)) {
            echo "  Inserting remaining " . count($nenDatToInsert) . " land plots...\n";
            Yii::$app->db->createCommand()->batchInsert('nen_dat', array_keys($this->orderedColumns([], 'nen_dat')), $nenDatToInsert)->execute();
        }
    }

    /**
     * Ensures columns are in fixed order for batchInsert.
     */
    protected function orderedColumns($data, $table)
    {
        $cols = [];
        if ($table == 'can_ho') {
            $cols = [
                'chungcu_id' => 0, 'sohieu_can' => '', 'tang' => '', 'khoi' => '',
                'dientich' => 0, 'dai' => '', 'rong' => '', 'ngay_tiepnhan' => null, 'ngay_bangiao' => null,
                'dv_bangiao' => '', 'quyetdinh' => '', 'tiendo_id' => 1,
                'status' => 1, 'created_at' => null, 'created_by' => 0,
                'updated_at' => null, 'updated_by' => 0
            ];
        } else {
            $cols = [
                'khu_tdc_id' => 0, 'sohieu_can' => '', 'dientich' => 0, 'dai' => '', 'rong' => '',
                'ngay_tiepnhan' => null, 'ngay_bangiao' => null, 'dv_bangiao' => '',
                'quyetdinh' => '', 'tiendo_id' => 1, 'status' => 1,
                'created_at' => null, 'created_by' => 0, 'updated_at' => null,
                'updated_by' => 0
            ];
        }
        
        foreach ($cols as $key => $default) {
            if (array_key_exists($key, $data)) {
                $cols[$key] = $data[$key];
            }
        }
        return $cols;
    }

    protected function formatDate($date)
    {
        if (empty($date)) return null;
        if (is_numeric($date)) {
            $ts = ($date - 25569) * 86400;
            return date('Y-m-d', $ts);
        }
        if (preg_match('/(\d{1,2})\/(\d{1,2})\/(\d{4})/', (string)$date, $matches)) {
            $d = (int)$matches[1];
            $m = (int)$matches[2];
            $y = (int)$matches[3];
            if ($m >= 1 && $m <= 12 && $d >= 1 && $d <= 31 && checkdate($m, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $m, $d);
            }
        }
        return false;
    }
}
