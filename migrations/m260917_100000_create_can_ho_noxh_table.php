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
