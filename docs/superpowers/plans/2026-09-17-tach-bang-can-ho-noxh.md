# Tách bảng `can_ho_noxh` — Kế hoạch triển khai

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Tạo bảng `can_ho_noxh` và di chuyển 953 căn hộ NOXH Vĩnh Lộc B ra khỏi `can_ho` để bàn giao cho đơn vị khác quản lý.

**Architecture:** Một console controller `commands/NoxhController.php` cung cấp 4 công cụ (sinh danh sách ID từ Excel, sao lưu, diễn tập, kiểm chứng), và một migration Yii thực hiện toàn bộ thay đổi trong một transaction. Danh sách 953 ID được sinh từ file Excel gốc rồi commit vào repo dưới dạng file PHP, để migration chạy tất định mà không phụ thuộc file Excel lúc thực thi.

**Tech Stack:** PHP 8.3, Yii 2.0.55, PostgreSQL, PhpSpreadsheet (đã có trong vendor).

**Spec:** `docs/superpowers/specs/2026-09-17-tach-bang-can-ho-noxh-design.md`

## Global Constraints

- CSDL là **PostgreSQL** (`pgsql:host=192.168.1.95;port=6432;dbname=taidinhcu`). Không có DB test — diễn tập bằng `BEGIN ... ROLLBACK` trên chính DB này (PostgreSQL có DDL giao dịch).
- Chung cư đích: `chungcu_id = 85` ("Khu DC Vĩnh Lộc B (30ha)").
- Số căn phải chuyển: **đúng 953**. Số dòng `dot_canho` phải xoá: **đúng 3.812**.
- ID của 953 căn: 4453–5931. **Giữ nguyên ID** khi chuyển.
- Bảng `can_ho` có **87 cột**. Bảng mới sao chép đủ 87 cột.
- Sequence mới `can_ho_noxh_id_seq` khởi đầu **trên** `last_value` hiện tại của `can_ho_id_seq` (8787 tại thời điểm khảo sát) — tính động, không hardcode.
- Phải dựng lại **8 khoá ngoại** (`LIKE ... INCLUDING ALL` không sao chép FK).
- 4 đợt đăng ký liên quan: `999121, 999125, 999164, 999177`.
- File Excel nguồn: `rawdata/DANH SÁCH 953 CĂN HỘ XÃ HỘI VĨNH LỘC B.xlsx` (dữ liệu từ dòng 8; cột A=STT, B=Khối, C=Địa chỉ căn, D=Tầng, E=Diện tích).
- **Không** đụng model/controller/view của `CanHo`. **Không** đụng 986 căn còn lại của chung cư 85.
- Nhánh làm việc: `feat/tach-bang-can-ho-noxh`.

---

## File Structure

| File | Trạng thái | Trách nhiệm |
|---|---|---|
| `commands/NoxhController.php` | Tạo mới | 4 action console: `gen-ids`, `backup`, `dry-run`, `verify`. Toàn bộ logic đọc Excel và kiểm chứng nằm ở đây. |
| `migrations/data/can_ho_noxh_ids.php` | Tạo mới (sinh tự động) | Danh sách 953 ID tường minh, commit vào repo. Nguồn sự thật cho migration. |
| `migrations/m260917_100000_create_can_ho_noxh_table.php` | Tạo mới | Toàn bộ thay đổi CSDL, có chốt chặn và kiểm chứng trong cùng transaction. |
| `docs/superpowers/specs/2026-09-17-tach-bang-can-ho-noxh-design.md` | Đã có | Spec, không sửa. |

---

### Task 1: Console controller + sinh danh sách 953 ID

**Files:**
- Create: `commands/NoxhController.php`
- Create (sinh tự động): `migrations/data/can_ho_noxh_ids.php`

**Interfaces:**
- Consumes: không có (task đầu tiên).
- Produces: `migrations/data/can_ho_noxh_ids.php` — file PHP `return` một mảng 953 số nguyên sắp xếp tăng dần; Task 2–5 đều đọc file này. Hằng số dùng lại: `NoxhController::CHUNGCU_ID = 85`, `::EXPECTED = 953`, `::EXPECTED_DOT_ROWS = 3812`, `::IDS_FILE = '@app/migrations/data/can_ho_noxh_ids.php'`. Phương thức dùng lại: `private function readExcel(): array` trả về danh sách `['khoi', 'can', 'tang', 'dientich', 'xlrow']`.

- [ ] **Step 1: Tạo `commands/NoxhController.php` với `readExcel()` và action `gen-ids`**

```php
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
}
```

- [ ] **Step 2: Chạy lệnh sinh danh sách ID**

Run: `php yii noxh/gen-ids`

Expected — đúng 4 dòng:
```
Đọc Excel: 953 dòng
Bảng can_ho, chung cư 85: 1939 dòng
Đã ghi 953 ID vào @app/migrations/data/can_ho_noxh_ids.php
Khoảng ID: 4453 – 5931
```
Bất kỳ dòng `LỖI:` nào → dừng, không đi tiếp.

- [ ] **Step 3: Kiểm chứng file vừa sinh**

Run:
```bash
php -r '$a = require "migrations/data/can_ho_noxh_ids.php"; echo count($a), " ids; unique=", count(array_unique($a)), "; min=", min($a), "; max=", max($a), "; all_int=", (count(array_filter($a, "is_int")) === count($a) ? "yes" : "no"), PHP_EOL;'
```
Expected: `953 ids; unique=953; min=4453; max=5931; all_int=yes`

- [ ] **Step 4: Commit**

```bash
git add commands/NoxhController.php migrations/data/can_ho_noxh_ids.php
git commit -m "Thêm lệnh noxh/gen-ids và danh sách 953 ID căn hộ NOXH Vĩnh Lộc B"
```

---

### Task 2: Sao lưu dữ liệu sắp bị xoá

**Files:**
- Modify: `commands/NoxhController.php` (thêm `loadIds()` và `actionBackup()`)

**Interfaces:**
- Consumes: `migrations/data/can_ho_noxh_ids.php` (Task 1); hằng số `EXPECTED`, `EXPECTED_DOT_ROWS`, `IDS_FILE`.
- Produces: `private function loadIds(): int[]` — đọc file ID kèm chốt chặn kiểu và số lượng; Task 3 dùng lại. Cùng với đó là 2 file `.sql` chứa `INSERT` tường minh, đặt **ngoài repo**: `can_ho_953_<timestamp>.sql` và `dot_canho_3812_<timestamp>.sql`. Không task nào đọc lại 2 file này — chúng là lưới an toàn cho con người.

- [ ] **Step 1: Thêm `loadIds()` và `actionBackup()` vào `commands/NoxhController.php`**

Chèn hai phương thức sau vào trong class, ngay sau `actionGenIds()`:

```php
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
            file_put_contents(rtrim($outDir, '/\\') . DIRECTORY_SEPARATOR . $fname, $out);
            $this->stdout("$table: " . count($rows) . " dòng -> $fname\n");
        }
        return ExitCode::OK;
    }
```

- [ ] **Step 2: Chạy sao lưu ra thư mục ngoài repo**

Run:
```bash
php yii noxh/backup "E:/backup_noxh"
```

Expected:
```
can_ho: 953 dòng -> can_ho_953_<timestamp>.sql
dot_canho: 3812 dòng -> dot_canho_3812_<timestamp>.sql
```

- [ ] **Step 3: Kiểm chứng nội dung file sao lưu**

Run:
```bash
ls -la "E:/backup_noxh" && grep -c "^INSERT INTO can_ho " E:/backup_noxh/can_ho_953_*.sql && grep -c "^INSERT INTO dot_canho " E:/backup_noxh/dot_canho_3812_*.sql
```
Expected: hai file tồn tại; số đếm lần lượt `953` và `3812`.

- [ ] **Step 4: Commit**

```bash
git add commands/NoxhController.php
git commit -m "Thêm lệnh noxh/backup kết xuất dữ liệu sắp xoá ra file .sql"
```

---

### Task 3: Công cụ kiểm chứng

**Files:**
- Modify: `commands/NoxhController.php` (thêm `actionVerify()`)

**Interfaces:**
- Consumes: `loadIds()` (Task 2), `readExcel()` (Task 1), hằng số `CHUNGCU_ID`, `EXPECTED`.
- Produces: `php yii noxh/verify` — thoát mã `0` khi mọi phép kiểm đạt, `65` (`ExitCode::DATAERR`) khi có phép kiểm hỏng. Task 4 dùng để chứng minh rollback sạch; Task 5 dùng làm cổng nghiệm thu cuối.

- [ ] **Step 1: Thêm `actionVerify()` vào `commands/NoxhController.php`**

Chèn phương thức sau vào trong class, sau `actionBackup()`:

```php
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

        // Đối chiếu trực tiếp với file Excel nguồn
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
```

- [ ] **Step 2: Chạy kiểm chứng khi bảng CHƯA tồn tại — phải báo hỏng**

Đây là phép thử ngược, chứng minh công cụ thật sự phát hiện được sai lệch chứ không phải lúc nào cũng báo đạt.

Run: `php yii noxh/verify; echo "exit=$?"`

Expected:
```
[HỎNG] Bảng can_ho_noxh tồn tại                        thực tế=0 kỳ vọng=1
Bảng chưa tồn tại — dừng kiểm chứng.
exit=65
```

- [ ] **Step 3: Commit**

```bash
git add commands/NoxhController.php
git commit -m "Thêm lệnh noxh/verify kiểm chứng kết quả tách bảng"
```

---

### Task 4: Migration + diễn tập BEGIN/ROLLBACK

**Files:**
- Create: `migrations/m260917_100000_create_can_ho_noxh_table.php`
- Modify: `commands/NoxhController.php` (thêm `actionDryRun()`)

**Interfaces:**
- Consumes: `migrations/data/can_ho_noxh_ids.php` (Task 1), `loadIds()` (Task 2).
- Produces: class `m260917_100000_create_can_ho_noxh_table` với `safeUp()` và `safeDown()`; lệnh `php yii noxh/dry-run`. Task 5 áp dụng migration này.

- [ ] **Step 1: Tạo `migrations/m260917_100000_create_can_ho_noxh_table.php`**

```php
<?php

use yii\db\Migration;

/**
 * Tạo bảng `can_ho_noxh` và chuyển 953 căn hộ NOXH Vĩnh Lộc B từ `can_ho` sang.
 *
 * Spec: docs/superpowers/specs/2026-09-17-tach-bang-can-ho-noxh-design.md
 *
 * Yii bọc safeUp()/safeDown() trong transaction; PostgreSQL có DDL giao dịch
 * nên mọi ngoại lệ ném ra đều rollback sạch, không để lại trạng thái dở dang.
 */
class m260917_100000_create_can_ho_noxh_table extends Migration
{
    const CHUNGCU_ID = 85;
    const EXPECTED = 953;
    const EXPECTED_DOT_ROWS = 3812;

    /** dot_id => created_at của các dòng dot_canho bị xoá (đồng nhất trong mỗi đợt) */
    const DOT_ROWS = [
        999121 => '2026-07-21 15:10:45.572056',
        999125 => '2026-07-23 17:52:00.363582',
        999164 => '2026-08-09 22:36:31.318124',
        999177 => '2026-09-09 15:53:10.836586',
    ];

    /**
     * @return int[] 953 ID đã kiểm tra kiểu và số lượng
     */
    private function ids()
    {
        $path = Yii::getAlias('@app/migrations/data/can_ho_noxh_ids.php');
        if (!file_exists($path)) {
            throw new \RuntimeException("Thiếu $path — chạy: php yii noxh/gen-ids");
        }
        $ids = require $path;
        if (!is_array($ids) || count($ids) !== self::EXPECTED) {
            throw new \RuntimeException('Danh sách ID phải có đúng ' . self::EXPECTED . ' phần tử');
        }
        foreach ($ids as $id) {
            if (!is_int($id)) {
                throw new \RuntimeException('Danh sách ID chứa giá trị không phải số nguyên');
            }
        }
        return $ids;
    }

    public function safeUp()
    {
        $ids = $this->ids();
        $in = implode(',', $ids);
        $db = $this->db;

        // ---- Chốt chặn: sai bất kỳ điều gì thì dừng trước khi ghi ----
        $co = (int)$db->createCommand("SELECT COUNT(*) FROM can_ho WHERE id IN ($in)")->queryScalar();
        if ($co !== self::EXPECTED) {
            throw new \RuntimeException("Chốt chặn hỏng: can_ho chỉ có $co/" . self::EXPECTED . ' ID cần chuyển');
        }
        $sai = (int)$db->createCommand("SELECT COUNT(*) FROM can_ho WHERE id IN ($in) AND chungcu_id <> " . self::CHUNGCU_ID)->queryScalar();
        if ($sai !== 0) {
            throw new \RuntimeException("Chốt chặn hỏng: $sai căn không thuộc chung cư " . self::CHUNGCU_ID);
        }
        $daBoTri = (int)$db->createCommand("SELECT COUNT(*) FROM can_ho WHERE id IN ($in) AND nguoidan_id IS NOT NULL")->queryScalar();
        if ($daBoTri !== 0) {
            throw new \RuntimeException("Chốt chặn hỏng: $daBoTri căn đã gán người dân — không được chuyển");
        }
        $dotRows = (int)$db->createCommand("SELECT COUNT(*) FROM dot_canho WHERE canho_id IN ($in)")->queryScalar();
        if ($dotRows !== self::EXPECTED_DOT_ROWS) {
            throw new \RuntimeException("Chốt chặn hỏng: dot_canho có $dotRows dòng, kỳ vọng " . self::EXPECTED_DOT_ROWS);
        }
        $rpRows = (int)$db->createCommand("SELECT COUNT(*) FROM resettlement_process WHERE canho_id IN ($in)")->queryScalar();
        if ($rpRows !== 0) {
            throw new \RuntimeException("Chốt chặn hỏng: resettlement_process có $rpRows dòng trỏ tới các căn này");
        }
        $canHoTruoc = (int)$db->createCommand('SELECT COUNT(*) FROM can_ho')->queryScalar();
        $dotCanHoTruoc = (int)$db->createCommand('SELECT COUNT(*) FROM dot_canho')->queryScalar();

        // ---- 1. Tạo bảng, sao chép cấu trúc 87 cột ----
        $this->execute('CREATE TABLE can_ho_noxh (LIKE can_ho INCLUDING ALL)');

        // LIKE sao chép nguyên default nextval('can_ho_id_seq') -> gỡ ra để không dùng chung sequence
        $this->execute('ALTER TABLE can_ho_noxh ALTER COLUMN id DROP DEFAULT');

        // ---- 2. Dựng lại 8 khoá ngoại (LIKE không sao chép FK) ----
        $fks = [
            ['chungcu_id',         'chung_cu'],
            ['nguoidan_id',        'ho_dan'],
            ['tinhtrangvatly_id',  'dm_tinhtrang_vatly'],
            ['trangthaiphaply_id', 'dm_phaply'],
            ['trangthaisudung_id', 'dm_trangthaisudung'],
            ['tiendo_id',          'dm_tiendobotri'],
            ['hinhthucbotri_id',   'dm_hinhthucbotri'],
            ['dacbiet_id',         'dm_duan_dacbiet'],
        ];
        foreach ($fks as [$col, $refTable]) {
            $this->execute("ALTER TABLE can_ho_noxh ADD CONSTRAINT can_ho_noxh_{$col}_fkey FOREIGN KEY ($col) REFERENCES $refTable(id)");
        }

        // ---- 3. Unique index chống trùng căn ----
        $this->execute('CREATE UNIQUE INDEX can_ho_noxh_khoi_sohieu_uniq ON can_ho_noxh (chungcu_id, khoi, sohieu_can)');

        // ---- 4. Chuyển dữ liệu, giữ nguyên ID ----
        $chuyen = $db->createCommand("INSERT INTO can_ho_noxh SELECT * FROM can_ho WHERE id IN ($in)")->execute();
        if ($chuyen !== self::EXPECTED) {
            throw new \RuntimeException("Chuyển được $chuyen dòng, kỳ vọng " . self::EXPECTED);
        }

        // ---- 5. Đánh dấu đúng loại hình: 2 = Nhà ở xã hội ----
        $this->execute('UPDATE can_ho_noxh SET trangthai_loai = 2');

        // ---- 6. Sequence riêng, khởi đầu trên mốc hiện tại của can_ho_id_seq ----
        $start = (int)$db->createCommand(
            'SELECT GREATEST((SELECT last_value FROM can_ho_id_seq), (SELECT COALESCE(MAX(id), 0) FROM can_ho_noxh)) + 1'
        )->queryScalar();
        $this->execute('CREATE SEQUENCE can_ho_noxh_id_seq OWNED BY can_ho_noxh.id');
        $this->execute("SELECT setval('can_ho_noxh_id_seq', $start, false)");
        $this->execute("ALTER TABLE can_ho_noxh ALTER COLUMN id SET DEFAULT nextval('can_ho_noxh_id_seq')");

        // ---- 7. Gỡ liên kết đợt đăng ký rồi xoá khỏi can_ho ----
        $xoaDot = $db->createCommand("DELETE FROM dot_canho WHERE canho_id IN ($in)")->execute();
        if ($xoaDot !== self::EXPECTED_DOT_ROWS) {
            throw new \RuntimeException("Xoá $xoaDot dòng dot_canho, kỳ vọng " . self::EXPECTED_DOT_ROWS);
        }
        $xoaCan = $db->createCommand("DELETE FROM can_ho WHERE id IN ($in)")->execute();
        if ($xoaCan !== self::EXPECTED) {
            throw new \RuntimeException("Xoá $xoaCan dòng can_ho, kỳ vọng " . self::EXPECTED);
        }

        // ---- 8. Kiểm chứng trong cùng transaction ----
        $canHoSau = (int)$db->createCommand('SELECT COUNT(*) FROM can_ho')->queryScalar();
        $dotCanHoSau = (int)$db->createCommand('SELECT COUNT(*) FROM dot_canho')->queryScalar();
        if ($canHoTruoc - $canHoSau !== self::EXPECTED) {
            throw new \RuntimeException('can_ho giảm ' . ($canHoTruoc - $canHoSau) . ' dòng, kỳ vọng ' . self::EXPECTED);
        }
        if ($dotCanHoTruoc - $dotCanHoSau !== self::EXPECTED_DOT_ROWS) {
            throw new \RuntimeException('dot_canho giảm ' . ($dotCanHoTruoc - $dotCanHoSau) . ' dòng, kỳ vọng ' . self::EXPECTED_DOT_ROWS);
        }
        $conLai = (int)$db->createCommand('SELECT COUNT(*) FROM can_ho_noxh')->queryScalar();
        if ($conLai !== self::EXPECTED) {
            throw new \RuntimeException("can_ho_noxh có $conLai dòng, kỳ vọng " . self::EXPECTED);
        }

        echo '    > Đã chuyển ' . self::EXPECTED . ' căn sang can_ho_noxh, xoá ' . self::EXPECTED_DOT_ROWS . " dòng dot_canho\n";
        return true;
    }

    public function safeDown()
    {
        $db = $this->db;
        $tonTai = (int)$db->createCommand("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='public' AND table_name='can_ho_noxh'")->queryScalar();
        if ($tonTai !== 1) {
            throw new \RuntimeException('Không có bảng can_ho_noxh để lùi');
        }

        // 1. Trả dữ liệu về can_ho, khôi phục trangthai_loai = 0 (Tái định cư)
        $cols = $db->createCommand("SELECT string_agg(quote_ident(column_name), ', ' ORDER BY ordinal_position) FROM information_schema.columns WHERE table_schema='public' AND table_name='can_ho'")->queryScalar();
        $tra = $db->createCommand("INSERT INTO can_ho ($cols) SELECT $cols FROM can_ho_noxh")->execute();
        if ($tra !== self::EXPECTED) {
            throw new \RuntimeException("Trả về $tra dòng, kỳ vọng " . self::EXPECTED);
        }
        $in = implode(',', $this->ids());
        $this->execute("UPDATE can_ho SET trangthai_loai = 0 WHERE id IN ($in)");

        // 2. Tái tạo 3.812 dòng dot_canho.
        //    id mới do sequence cấp — id cũ là khoá thay thế, không bảng nào tham chiếu tới nó.
        $tong = 0;
        foreach (self::DOT_ROWS as $dotId => $createdAt) {
            $tong += $db->createCommand(
                "INSERT INTO dot_canho (dot_id, canho_id, status, created_at) SELECT $dotId, id, 1, '$createdAt'::timestamp FROM can_ho WHERE id IN ($in)"
            )->execute();
        }
        if ($tong !== self::EXPECTED_DOT_ROWS) {
            throw new \RuntimeException("Tái tạo $tong dòng dot_canho, kỳ vọng " . self::EXPECTED_DOT_ROWS);
        }

        // 3. Bỏ bảng (sequence tự mất theo vì OWNED BY)
        $this->execute('DROP TABLE can_ho_noxh');

        echo '    > Đã lùi: trả ' . self::EXPECTED . ' căn về can_ho, tái tạo ' . self::EXPECTED_DOT_ROWS . " dòng dot_canho\n";
        return true;
    }
}
```

- [ ] **Step 2: Thêm `actionDryRun()` vào `commands/NoxhController.php`**

Chèn phương thức sau vào trong class, sau `actionVerify()`:

```php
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
```

- [ ] **Step 3: Chạy diễn tập**

Phép thử quan trọng nhất của kế hoạch: chạy đủ mọi lệnh của `safeUp()` và `safeDown()` trên DB thật rồi huỷ sạch.

Run: `php yii noxh/dry-run; echo "exit=$?"`

Expected:
```
    > Đã chuyển 953 căn sang can_ho_noxh, xoá 3812 dòng dot_canho
safeUp() chạy xong.
  so dong can_ho_noxh    953
  trangthai_loai <> 2    0
  so cot                 87
  so khoa ngoai          8
  default cua id         'nextval(\'can_ho_noxh_id_seq\'::regclass)'
  can_ho con lai         6384
    > Đã lùi: trả 953 căn về can_ho, tái tạo 3812 dòng dot_canho
safeDown() chạy xong.
ĐÃ ROLLBACK — không thay đổi gì.
exit=0
```
Bất kỳ dòng `NGOẠI LỆ:` nào → sửa migration rồi chạy lại. Không đi tiếp khi chưa sạch.

- [ ] **Step 4: Xác nhận DB không đổi sau diễn tập**

Run: `php yii noxh/verify; echo "exit=$?"`

Expected: vẫn báo `[HỎNG] Bảng can_ho_noxh tồn tại  thực tế=0 kỳ vọng=1` và `exit=65` — chứng tỏ rollback đã sạch, DB nguyên trạng.

- [ ] **Step 5: Commit**

```bash
git add migrations/m260917_100000_create_can_ho_noxh_table.php commands/NoxhController.php
git commit -m "Thêm migration tạo bảng can_ho_noxh và lệnh noxh/dry-run diễn tập"
```

---

### Task 5: Thực thi thật và nghiệm thu

**Files:** không tạo/sửa file nguồn nào — chỉ chạy lệnh.

**Interfaces:**
- Consumes: toàn bộ Task 1–4.
- Produces: bảng `can_ho_noxh` tồn tại trên DB với 953 dòng; `can_ho` giảm 953 dòng (7.337 → 6.384); `dot_canho` giảm 3.812 dòng (14.858 → 11.046).

- [ ] **Step 1: Xác nhận đã có bản sao lưu**

Run: `ls -la "E:/backup_noxh"`

Expected: có cả `can_ho_953_*.sql` và `dot_canho_3812_*.sql`. Nếu thiếu → quay lại Task 2, **không** chạy migration.

- [ ] **Step 2: Áp migration no-op đang chờ**

`m260818_103000_rename_ma_dinhdanh_columns` đang chờ và đứng trước migration của ta trong thứ tự, nên `migrate/up` sẽ chạm vào nó trước. Đã xác minh nó là **no-op**: `can_ho` đã có `ch_madinhdanh` (không còn `ma_dinhdanh`), `nen_dat` đã có `nd_madinhdanh` — cả nhánh rename lẫn nhánh addColumn đều bị bỏ qua.

Run: `php yii migrate/up 1 --interactive=0 --compact=1`

Expected: có dòng `*** applied m260818_103000_rename_ma_dinhdanh_columns` và kết thúc bằng `1 migration was applied.`

- [ ] **Step 3: Xác nhận chỉ còn đúng migration của ta đang chờ**

Run: `php yii migrate/new --interactive=0`

Expected:
```
Found 1 new migration:
	m260917_100000_create_can_ho_noxh_table
```
Nếu nhiều hơn 1 → dừng, điều tra trước khi chạy tiếp.

- [ ] **Step 4: Chạy migration thật**

Run: `php yii migrate/up 1 --interactive=0 --compact=1`

`--compact=1` chặn Yii in một dòng `> execute SQL: ...` cho mỗi lệnh — không có nó, đầu ra sẽ có thêm hàng chục dòng như vậy trước phần tóm tắt (vô hại, chỉ ồn).

Expected, kết thúc bằng:
```
    > Đã chuyển 953 căn sang can_ho_noxh, xoá 3812 dòng dot_canho
*** applied m260917_100000_create_can_ho_noxh_table (time: x.xxxs)

1 migration was applied.

Migrated up successfully.
```

- [ ] **Step 5: Nghiệm thu bằng công cụ kiểm chứng độc lập**

Run: `php yii noxh/verify; echo "exit=$?"`

Expected: mọi dòng bắt đầu bằng `[ OK ]`, kết thúc bằng:
```
Tất cả phép kiểm đạt.
exit=0
```
Nếu có bất kỳ dòng `[HỎNG]` nào → lùi ngay bằng `php yii migrate/down 1 --interactive=0`, rồi điều tra.

- [ ] **Step 6: Kết thúc nhánh**

```bash
git status --short
git log --oneline feat/tach-bang-can-ho-noxh ^main
```
Expected: cây làm việc sạch; 5 commit trên nhánh (spec + 4 commit của Task 1–4).

Sau đó dùng skill `superpowers:finishing-a-development-branch` để chọn cách gộp về `main`.

---

## Việc cần làm tiếp (ngoài kế hoạch này)

Sau khi chạy xong, 953 căn **không hiển thị trên bất kỳ màn hình nào** — hệ quả có chủ ý đã thống nhất trong spec. Bước kế tiếp là một spec riêng: model `CanHoNoxh extends CanHo` (chỉ cần override `tableName()`), `CanHoNoxhSearch`, controller, view, menu và phân quyền cho đơn vị được bàn giao.
