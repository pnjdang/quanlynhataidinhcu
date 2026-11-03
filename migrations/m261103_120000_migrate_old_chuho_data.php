<?php

use yii\db\Migration;
use yii\db\Query;

/**
 * Class m261103_120000_migrate_old_chuho_data
 * Chuyển tất cả dữ liệu cũ chuho_1/chuho_2 từ bảng can_ho và nen_dat vào bảng chuho.
 */
class m261103_120000_migrate_old_chuho_data extends Migration
{
    /**
     * Helper to clean date
     */
    private function cleanDate($val)
    {
        if (empty($val) || $val === '0000-00-00' || $val === '0000-00-00 00:00:00') {
            return null;
        }
        $ts = strtotime($val);
        if ($ts === false || $ts <= 0) {
            return null;
        }
        return date('Y-m-d', $ts);
    }

    /**
     * Helper to clean string
     */
    private function cleanStr($val)
    {
        if ($val === null) {
            return null;
        }
        $trimmed = trim($val);
        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $db = $this->db;
        $now = date('Y-m-d H:i:s');

        // Mở rộng độ dài các trường trong bảng chuho để chứa toàn bộ dữ liệu lịch sử
        $this->alterColumn('chuho', 'hoten', $this->string(500)->notNull());
        $this->alterColumn('chuho', 'cccd', $this->string(100)->null());
        $this->alterColumn('chuho', 'noicap', $this->string(500)->null());
        $this->alterColumn('chuho', 'sdt', $this->string(100)->null());

        // Lấy danh sách ID đã có trong chuho để tránh chèn trùng lặp
        $existingCanHoIds = (new Query())
            ->select('canho_id')
            ->from('chuho')
            ->where(['not', ['canho_id' => null]])
            ->column($db);
        $existingCanHoMap = array_flip($existingCanHoIds);

        $existingNenDatIds = (new Query())
            ->select('nendat_id')
            ->from('chuho')
            ->where(['not', ['nendat_id' => null]])
            ->column($db);
        $existingNenDatMap = array_flip($existingNenDatIds);

        // ==================== 1. MIGRATE TỪ CAN_HO ====================
        $canHoQuery = (new Query())
            ->from('can_ho')
            ->where([
                'or',
                ['not', ['chuho_1' => null]],
                ['not', ['chuho_2' => null]],
                ['not', ['cccd_ch1' => null]],
                ['not', ['cccd_ch2' => null]],
            ]);

        $canHoCount = 0;
        $batch = [];

        foreach ($canHoQuery->each(200, $db) as $row) {
            $canhoId = (int)$row['id'];
            if (isset($existingCanHoMap[$canhoId])) {
                continue;
            }

            $hoten1 = $this->cleanStr($row['chuho_1'] ?? null);
            $cccd1 = $this->cleanStr($row['cccd_ch1'] ?? null);
            $hoten2 = $this->cleanStr($row['chuho_2'] ?? null);
            $cccd2 = $this->cleanStr($row['cccd_ch2'] ?? null);

            // Chủ hộ 1
            if ($hoten1 !== null || $cccd1 !== null) {
                $batch[] = [
                    'canho_id'   => $canhoId,
                    'nendat_id'  => null,
                    'hoten'      => $hoten1 !== null ? $hoten1 : 'Chủ hộ',
                    'ngaysinh'   => $this->cleanDate($row['ngaysinh_ch1'] ?? null),
                    'cccd'       => $cccd1,
                    'ngaycap'    => $this->cleanDate($row['cccd_ngaycap_ch1'] ?? null),
                    'noicap'     => $this->cleanStr($row['cccd_noicap_ch1'] ?? null),
                    'sdt'        => $this->cleanStr($row['sdt_ch1'] ?? null),
                    'ghichu'     => null,
                    'status'     => 1,
                    'created_by' => $row['created_by'] ?? 1,
                    'created_at' => $row['created_at'] ?? $now,
                    'updated_by' => $row['updated_by'] ?? 1,
                    'updated_at' => $row['updated_at'] ?? $now,
                ];
                $canHoCount++;
            }

            // Chủ hộ 2
            if ($hoten2 !== null || $cccd2 !== null) {
                $batch[] = [
                    'canho_id'   => $canhoId,
                    'nendat_id'  => null,
                    'hoten'      => $hoten2 !== null ? $hoten2 : 'Thành viên',
                    'ngaysinh'   => $this->cleanDate($row['ngaysinh_ch2'] ?? null),
                    'cccd'       => $cccd2,
                    'ngaycap'    => $this->cleanDate($row['cccd_ngaycap_ch2'] ?? null),
                    'noicap'     => $this->cleanStr($row['cccd_noicap_ch2'] ?? null),
                    'sdt'        => null,
                    'ghichu'     => null,
                    'status'     => 1,
                    'created_by' => $row['created_by'] ?? 1,
                    'created_at' => $row['created_at'] ?? $now,
                    'updated_by' => $row['updated_by'] ?? 1,
                    'updated_at' => $row['updated_at'] ?? $now,
                ];
                $canHoCount++;
            }

            if (count($batch) >= 100) {
                $this->insertBatchRows($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            $this->insertBatchRows($batch);
            $batch = [];
        }

        echo "    > Da chuyen {$canHoCount} ban ghi tu can_ho vao chuho.\n";

        // ==================== 2. MIGRATE TỪ NEN_DAT ====================
        $nenDatQuery = (new Query())
            ->from('nen_dat')
            ->where([
                'or',
                ['not', ['chuho_1' => null]],
                ['not', ['chuho_2' => null]],
                ['not', ['cccd_ch1' => null]],
                ['not', ['cccd_ch2' => null]],
            ]);

        $nenDatCount = 0;

        foreach ($nenDatQuery->each(200, $db) as $row) {
            $nendatId = (int)$row['id'];
            if (isset($existingNenDatMap[$nendatId])) {
                continue;
            }

            $hoten1 = $this->cleanStr($row['chuho_1'] ?? null);
            $cccd1 = $this->cleanStr($row['cccd_ch1'] ?? null);
            $hoten2 = $this->cleanStr($row['chuho_2'] ?? null);
            $cccd2 = $this->cleanStr($row['cccd_ch2'] ?? null);

            // Chủ hộ 1
            if ($hoten1 !== null || $cccd1 !== null) {
                $batch[] = [
                    'canho_id'   => null,
                    'nendat_id'  => $nendatId,
                    'hoten'      => $hoten1 !== null ? $hoten1 : 'Chủ hộ',
                    'ngaysinh'   => $this->cleanDate($row['ngaysinh_ch1'] ?? null),
                    'cccd'       => $cccd1,
                    'ngaycap'    => $this->cleanDate($row['cccd_ngaycap_ch1'] ?? null),
                    'noicap'     => $this->cleanStr($row['cccd_noicap_ch1'] ?? null),
                    'sdt'        => $this->cleanStr($row['sdt_ch1'] ?? null),
                    'ghichu'     => null,
                    'status'     => 1,
                    'created_by' => $row['created_by'] ?? 1,
                    'created_at' => $row['created_at'] ?? $now,
                    'updated_by' => $row['updated_by'] ?? 1,
                    'updated_at' => $row['updated_at'] ?? $now,
                ];
                $nenDatCount++;
            }

            // Chủ hộ 2
            if ($hoten2 !== null || $cccd2 !== null) {
                $batch[] = [
                    'canho_id'   => null,
                    'nendat_id'  => $nendatId,
                    'hoten'      => $hoten2 !== null ? $hoten2 : 'Thành viên',
                    'ngaysinh'   => $this->cleanDate($row['ngaysinh_ch2'] ?? null),
                    'cccd'       => $cccd2,
                    'ngaycap'    => $this->cleanDate($row['cccd_ngaycap_ch2'] ?? null),
                    'noicap'     => $this->cleanStr($row['cccd_noicap_ch2'] ?? null),
                    'sdt'        => null,
                    'ghichu'     => null,
                    'status'     => 1,
                    'created_by' => $row['created_by'] ?? 1,
                    'created_at' => $row['created_at'] ?? $now,
                    'updated_by' => $row['updated_by'] ?? 1,
                    'updated_at' => $row['updated_at'] ?? $now,
                ];
                $nenDatCount++;
            }

            if (count($batch) >= 100) {
                $this->insertBatchRows($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            $this->insertBatchRows($batch);
            $batch = [];
        }

        echo "    > Da chuyen {$nenDatCount} ban ghi tu nen_dat vao chuho.\n";
    }

    private function insertBatchRows(array $batch)
    {
        if (empty($batch)) {
            return;
        }
        $columns = [
            'canho_id', 'nendat_id', 'hoten', 'ngaysinh', 'cccd', 'ngaycap',
            'noicap', 'sdt', 'ghichu', 'status', 'created_by', 'created_at',
            'updated_by', 'updated_at'
        ];
        $this->db->createCommand()->batchInsert('chuho', $columns, $batch)->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->truncateTable('chuho');
    }
}
