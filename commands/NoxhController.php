<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Công cụ tách 953 căn hộ NOXH Vĩnh Lộc B sang bảng can_ho_noxh.
 *
 * Spec: docs/superpowers/specs/2026-09-17-tach-bang-can-ho-noxh-design.md
 */
class NoxhController extends Controller
{
    const CHUNGCU_ID = 85;
    const EXPECTED   = 953;
    const EXPECTED_DOT_ROWS = 3812;
    const EXCEL_FILE = '@app/rawdata/DANH SÁCH 953 CĂN HỘ XÃ HỘI VĨNH LỘC B.xlsx';
    const IDS_FILE   = '@app/migrations/data/can_ho_noxh_ids.php';

    /**
     * Đọc file Excel nguồn.
     * @return array danh sách ['khoi', 'can', 'tang', 'dientich', 'xlrow']
     */
    private function readExcel()
    {
        $path = Yii::getAlias(self::EXCEL_FILE);
        if (!file_exists($path)) {
            throw new \RuntimeException("Không tìm thấy file Excel: $path");
        }
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $rows = $reader->load($path)->getSheet(0)->toArray(null, true, false, false);

        $out = [];
        for ($i = 7; $i < count($rows); $i++) {
            $r = $rows[$i];
            if ($r[0] === null || !is_numeric($r[0])) {
                continue;
            }
            $can = $r[2];
            if (is_float($can) || is_int($can)) {
                $can = number_format((float)$can, 2, '.', '');
            }
            $out[] = [
                'khoi'     => trim((string)$r[1]),
                'can'      => trim((string)$can),
                'tang'     => $r[3],
                'dientich' => $r[4],
                'xlrow'    => $i + 1,
            ];
        }
        return $out;
    }

    /**
     * Sinh migrations/data/can_ho_noxh_ids.php từ file Excel nguồn.
     */
    public function actionGenIds()
    {
        $excel = $this->readExcel();
        $this->stdout('Đọc Excel: ' . count($excel) . " dòng\n");
        if (count($excel) !== self::EXPECTED) {
            $this->stderr('LỖI: Excel có ' . count($excel) . ' dòng, cần ' . self::EXPECTED . "\n");
            return ExitCode::DATAERR;
        }

        $rows = Yii::$app->db->createCommand(
            'SELECT id, khoi, sohieu_can FROM can_ho WHERE chungcu_id = :cc',
            [':cc' => self::CHUNGCU_ID]
        )->queryAll();
        $map = [];
        foreach ($rows as $r) {
            $map[trim($r['khoi']) . '|' . trim($r['sohieu_can'])] = (int)$r['id'];
        }
        $this->stdout('Bảng can_ho, chung cư ' . self::CHUNGCU_ID . ': ' . count($rows) . " dòng\n");

        $ids = [];
        $miss = [];
        foreach ($excel as $e) {
            $k = $e['khoi'] . '|' . $e['can'];
            if (isset($map[$k])) {
                $ids[] = $map[$k];
            } else {
                $miss[] = "dòng {$e['xlrow']}: khoi='{$e['khoi']}' can='{$e['can']}'";
            }
        }
        if ($miss) {
            $this->stderr('LỖI: ' . count($miss) . " căn không tìm thấy trong can_ho:\n");
            foreach ($miss as $m) {
                $this->stderr("  $m\n");
            }
            return ExitCode::DATAERR;
        }

        $ids = array_values(array_unique($ids));
        sort($ids);
        if (count($ids) !== self::EXPECTED) {
            $this->stderr('LỖI: thu được ' . count($ids) . ' ID duy nhất, cần ' . self::EXPECTED . "\n");
            return ExitCode::DATAERR;
        }

        $dir = Yii::getAlias('@app/migrations/data');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $body = "<?php\n"
            . "/**\n"
            . ' * Danh sách ' . self::EXPECTED . ' ID căn hộ NOXH Vĩnh Lộc B (chung cư ' . self::CHUNGCU_ID . ").\n"
            . " *\n"
            . " * SINH TỰ ĐỘNG — KHÔNG SỬA TAY.\n"
            . " * Lệnh:    php yii noxh/gen-ids\n"
            . " * Nguồn:   rawdata/DANH SÁCH 953 CĂN HỘ XÃ HỘI VĨNH LỘC B.xlsx\n"
            . ' * Sinh lúc: ' . date('Y-m-d H:i:s') . "\n"
            . " */\n\n"
            . "return [\n";
        foreach (array_chunk($ids, 10) as $chunk) {
            $body .= '    ' . implode(', ', $chunk) . ",\n";
        }
        $body .= "];\n";

        file_put_contents(Yii::getAlias(self::IDS_FILE), $body);
        $this->stdout('Đã ghi ' . count($ids) . ' ID vào ' . self::IDS_FILE . "\n");
        $this->stdout('Khoảng ID: ' . min($ids) . ' – ' . max($ids) . "\n");
        return ExitCode::OK;
    }

    /**
     * Đọc danh sách 953 ID đã sinh, kèm chốt chặn.
     * @return int[]
     */
    private function loadIds()
    {
        $path = Yii::getAlias(self::IDS_FILE);
        if (!file_exists($path)) {
            throw new \RuntimeException("Chưa có $path — chạy: php yii noxh/gen-ids");
        }
        $ids = require $path;
        if (!is_array($ids) || count($ids) !== self::EXPECTED) {
            throw new \RuntimeException('File ID phải chứa đúng ' . self::EXPECTED . ' phần tử, đang có '
                . (is_array($ids) ? count($ids) : 'không phải mảng'));
        }
        foreach ($ids as $id) {
            if (!is_int($id)) {
                throw new \RuntimeException('File ID chứa phần tử không phải số nguyên: ' . var_export($id, true));
            }
        }
        return $ids;
    }

    /**
     * Kết xuất dữ liệu sắp bị xoá ra file .sql (INSERT tường minh, giữ nguyên ID).
     * @param string $outDir thư mục đích, nên đặt NGOÀI repo
     */
    public function actionBackup($outDir)
    {
        if (!is_dir($outDir) && !mkdir($outDir, 0775, true)) {
            $this->stderr("LỖI: không tạo được thư mục $outDir\n");
            return ExitCode::CANTCREAT;
        }
        $ids = $this->loadIds();
        $in = implode(',', $ids);
        $db = Yii::$app->db;
        $stamp = date('Ymd_His');

        $plan = [
            ['can_ho', "SELECT * FROM can_ho WHERE id IN ($in) ORDER BY id",
                self::EXPECTED, "can_ho_953_$stamp.sql"],
            ['dot_canho', "SELECT * FROM dot_canho WHERE canho_id IN ($in) ORDER BY id",
                self::EXPECTED_DOT_ROWS, "dot_canho_3812_$stamp.sql"],
        ];

        foreach ($plan as [$table, $sql, $expect, $fname]) {
            $rows = $db->createCommand($sql)->queryAll();
            if (count($rows) !== $expect) {
                $this->stderr("LỖI: $table trả về " . count($rows) . " dòng, cần $expect\n");
                return ExitCode::DATAERR;
            }
            $out = "-- Sao lưu $table trước khi tách bảng can_ho_noxh\n"
                 . '-- Sinh lúc: ' . date('Y-m-d H:i:s') . ' — ' . count($rows) . " dòng\n\n";
            $cols = array_keys($rows[0]);
            $colList = '"' . implode('", "', $cols) . '"';
            foreach ($rows as $r) {
                $vals = [];
                foreach ($cols as $c) {
                    $vals[] = $r[$c] === null ? 'NULL' : $db->quoteValue((string)$r[$c]);
                }
                $out .= "INSERT INTO $table ($colList) VALUES (" . implode(', ', $vals) . ");\n";
            }
            $dir = rtrim($outDir, "/" . chr(92));
            file_put_contents($dir . DIRECTORY_SEPARATOR . $fname, $out);
            $this->stdout("$table: " . count($rows) . " dòng -> $fname\n");
        }
        return ExitCode::OK;
    }
}
