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

    /**
     * Kiểm chứng kết quả sau khi chạy migration.
     */
    public function actionVerify()
    {
        $db = Yii::$app->db;
        $ids = $this->loadIds();
        $in = implode(',', $ids);
        $fail = 0;

        $check = function ($ten, $thucte, $kyvong) use (&$fail) {
            $ok = ($thucte === $kyvong);
            if (!$ok) {
                $fail++;
            }
            $this->stdout(sprintf("[%s] %-50s thực tế=%s kỳ vọng=%s\n",
                $ok ? ' OK ' : 'HỎNG', $ten, var_export($thucte, true), var_export($kyvong, true)));
        };

        $tonTai = (int)$db->createCommand("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='public' AND table_name='can_ho_noxh'")->queryScalar();
        $check('Bảng can_ho_noxh tồn tại', $tonTai, 1);
        if ($tonTai !== 1) {
            $this->stderr("Bảng chưa tồn tại — dừng kiểm chứng.\n");
            return ExitCode::DATAERR;
        }

        $check('Số dòng can_ho_noxh',
            (int)$db->createCommand('SELECT COUNT(*) FROM can_ho_noxh')->queryScalar(), self::EXPECTED);
        $check('can_ho_noxh đều thuộc chung cư 85',
            (int)$db->createCommand('SELECT COUNT(*) FROM can_ho_noxh WHERE chungcu_id <> ' . self::CHUNGCU_ID)->queryScalar(), 0);
        $check('can_ho_noxh đều có trangthai_loai = 2',
            (int)$db->createCommand('SELECT COUNT(*) FROM can_ho_noxh WHERE trangthai_loai IS DISTINCT FROM 2')->queryScalar(), 0);
        $check('can_ho không còn 953 ID này',
            (int)$db->createCommand("SELECT COUNT(*) FROM can_ho WHERE id IN ($in)")->queryScalar(), 0);
        $check('dot_canho không còn trỏ tới 953 ID này',
            (int)$db->createCommand("SELECT COUNT(*) FROM dot_canho WHERE canho_id IN ($in)")->queryScalar(), 0);
        $check('resettlement_process không trỏ tới 953 ID này',
            (int)$db->createCommand("SELECT COUNT(*) FROM resettlement_process WHERE canho_id IN ($in)")->queryScalar(), 0);
        $check('Số cột can_ho_noxh',
            (int)$db->createCommand("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema='public' AND table_name='can_ho_noxh'")->queryScalar(), 87);
        $check('Số khoá ngoại trên can_ho_noxh',
            (int)$db->createCommand("SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_name='can_ho_noxh' AND constraint_type='FOREIGN KEY'")->queryScalar(), 8);
        $check('Unique index (chungcu_id, khoi, sohieu_can)',
            (int)$db->createCommand("SELECT COUNT(*) FROM pg_indexes WHERE tablename='can_ho_noxh' AND indexname='can_ho_noxh_khoi_sohieu_uniq'")->queryScalar(), 1);
        $check('Sequence riêng cho can_ho_noxh.id',
            (string)$db->createCommand("SELECT column_default FROM information_schema.columns WHERE table_name='can_ho_noxh' AND column_name='id'")->queryScalar(),
            "nextval('can_ho_noxh_id_seq'::regclass)");
        $check('Sequence mới nằm trên ID lớn nhất đã chuyển',
            (int)$db->createCommand('SELECT CASE WHEN (SELECT last_value FROM can_ho_noxh_id_seq) > (SELECT MAX(id) FROM can_ho_noxh) THEN 1 ELSE 0 END')->queryScalar(), 1);

        $map = [];
        foreach ($db->createCommand('SELECT khoi, sohieu_can, dientich FROM can_ho_noxh')->queryAll() as $r) {
            $map[trim($r['khoi']) . '|' . trim($r['sohieu_can'])] = $r['dientich'];
        }
        $khop = 0;
        $lechDt = 0;
        foreach ($this->readExcel() as $e) {
            $k = $e['khoi'] . '|' . $e['can'];
            if (!array_key_exists($k, $map)) {
                continue;
            }
            $khop++;
            if ($e['dientich'] !== null && abs((float)$map[$k] - (float)$e['dientich']) > 0.011) {
                $lechDt++;
            }
        }
        $check('Đối chiếu Excel: số căn khớp', $khop, self::EXPECTED);
        $check('Đối chiếu Excel: số căn lệch diện tích', $lechDt, 0);

        if ($fail > 0) {
            $this->stderr("\n$fail phép kiểm HỎNG.\n");
            return ExitCode::DATAERR;
        }
        $this->stdout("\nTất cả phép kiểm đạt.\n");
        return ExitCode::OK;
    }

    /**
     * Diễn tập toàn bộ migration trong một transaction rồi ROLLBACK.
     * Chạy thật mọi câu lệnh trên DB nhưng không commit gì.
     */
    public function actionDryRun()
    {
        $file = Yii::getAlias('@app/migrations/m260917_100000_create_can_ho_noxh_table.php');
        if (!file_exists($file)) {
            $this->stderr("LỖI: không tìm thấy $file\n");
            return ExitCode::NOINPUT;
        }
        require_once $file;

        $db = Yii::$app->db;
        $tx = $db->beginTransaction();
        $loi = null;
        try {
            // compact = true để chặn Yii in một dòng "> execute SQL: ..." cho mỗi lệnh
            $m = new \m260917_100000_create_can_ho_noxh_table(['db' => $db, 'compact' => true]);
            $m->safeUp();
            $this->stdout("safeUp() chạy xong.\n");

            $soi = [
                'so dong can_ho_noxh' => 'SELECT COUNT(*) FROM can_ho_noxh',
                'trangthai_loai <> 2' => 'SELECT COUNT(*) FROM can_ho_noxh WHERE trangthai_loai IS DISTINCT FROM 2',
                'so cot'              => "SELECT COUNT(*) FROM information_schema.columns WHERE table_name='can_ho_noxh'",
                'so khoa ngoai'       => "SELECT COUNT(*) FROM information_schema.table_constraints WHERE table_name='can_ho_noxh' AND constraint_type='FOREIGN KEY'",
                'default cua id'      => "SELECT column_default FROM information_schema.columns WHERE table_name='can_ho_noxh' AND column_name='id'",
                'can_ho con lai'      => 'SELECT COUNT(*) FROM can_ho',
            ];
            foreach ($soi as $ten => $sql) {
                $this->stdout(sprintf("  %-22s %s\n", $ten, var_export($db->createCommand($sql)->queryScalar(), true)));
            }

            $m->safeDown();
            $this->stdout("safeDown() chạy xong.\n");
        } catch (\Throwable $e) {
            $loi = $e->getMessage();
            $this->stderr('NGOẠI LỆ: ' . $loi . "\n");
        } finally {
            $tx->rollBack();
            $this->stdout("ĐÃ ROLLBACK — không thay đổi gì.\n");
        }
        return $loi === null ? ExitCode::OK : ExitCode::DATAERR;
    }
}
