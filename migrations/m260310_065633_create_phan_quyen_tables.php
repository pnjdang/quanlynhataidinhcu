<?php

use yii\db\Migration;

class m260310_065633_create_phan_quyen_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // 1. Tạo bảng dm_chudautu
        if ($this->db->getTableSchema('dm_chudautu') === null) {
            $this->createTable('dm_chudautu', [
                'id' => $this->primaryKey(),
                'ma' => $this->string(50),
                'ten' => $this->string(255)->notNull(),
                'status' => $this->integer()->defaultValue(1),
                'created_at' => $this->dateTime(),
                'created_by' => $this->integer(),
                'updated_at' => $this->dateTime(),
                'updated_by' => $this->integer(),
            ]);
        }

        // 2. Tạo bảng donvi_quanly (nếu chưa có)
        if ($this->db->getTableSchema('donvi_quanly') === null) {
            $this->createTable('donvi_quanly', [
                'id' => $this->primaryKey(),
                'ten' => $this->string(255)->notNull(),
                'status' => $this->integer()->defaultValue(1),
                'created_at' => $this->dateTime(),
                'created_by' => $this->integer(),
                'updated_at' => $this->dateTime(),
                'updated_by' => $this->integer(),
            ]);
        }

        // 3. Thêm các cột phân quyền vào bảng auth_user
        $tableAuthUser = $this->db->getTableSchema('auth_user');
        if ($tableAuthUser !== null) {
            if (!isset($tableAuthUser->columns['loaitaikhoan_id'])) {
                $this->addColumn('auth_user', 'loaitaikhoan_id', $this->integer());
            }
            if (!isset($tableAuthUser->columns['phuongxa_id'])) {
                $this->addColumn('auth_user', 'phuongxa_id', $this->integer());
            }
            if (!isset($tableAuthUser->columns['chudautu_id'])) {
                $this->addColumn('auth_user', 'chudautu_id', $this->integer());
            }
            if (!isset($tableAuthUser->columns['donvi_quanly_id'])) {
                $this->addColumn('auth_user', 'donvi_quanly_id', $this->integer());
            }
            // Tạo foreign keys (tùy chọn, ở đây có thể bỏ qua FK để linh hoạt)
        }

        // 4. Bổ sung dữ liệu cho bảng auth_loaitaikhoan (nếu chưa có)
        // Check nếu bảng tồn tại
        if ($this->db->getTableSchema('auth_loaitaikhoan') !== null) {
            $loaiTaiKhoans = [
                ['code' => 'SOXAYDUNG', 'ten' => 'Sở Xây dựng', 'status' => 1],
                ['code' => 'CHUDAUTU', 'ten' => 'Chủ đầu tư', 'status' => 1],
                ['code' => 'PHUONGXA', 'ten' => 'Phường, Xã', 'status' => 1],
                ['code' => 'DONVIQUANLY', 'ten' => 'Đơn vị quản lý vận hành', 'status' => 1],
            ];
            foreach ($loaiTaiKhoans as $ltk) {
                $exists = (new \yii\db\Query())
                    ->from('auth_loaitaikhoan')
                    ->where(['code' => $ltk['code']])
                    ->exists();
                if (!$exists) {
                    $this->insert('auth_loaitaikhoan', $ltk);
                }
            }
        } else {
            // Tạo bảng auth_loaitaikhoan nếu chưa có
            $this->createTable('auth_loaitaikhoan', [
                'id' => $this->primaryKey(),
                'code' => $this->string(50)->unique(),
                'ten' => $this->string(255)->notNull(),
                'status' => $this->integer()->defaultValue(1),
            ]);
            
            $this->batchInsert('auth_loaitaikhoan', ['code', 'ten', 'status'], [
                ['SOXAYDUNG', 'Sở Xây dựng', 1],
                ['CHUDAUTU', 'Chủ đầu tư', 1],
                ['PHUONGXA', 'Phường, Xã', 1],
                ['DONVIQUANLY', 'Đơn vị quản lý vận hành', 1],
            ]);
        }

        // 5. Cập nhật bảng duan_dtc
        $tableDuan = $this->db->getTableSchema('duan_dtc');
        if ($tableDuan !== null) {
            if (!isset($tableDuan->columns['chudautu_id'])) {
                $this->addColumn('duan_dtc', 'chudautu_id', $this->integer());
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('duan_dtc', 'chudautu_id');
        $this->dropColumn('auth_user', 'donvi_quanly_id');
        $this->dropColumn('auth_user', 'chudautu_id');
        $this->dropColumn('auth_user', 'phuongxa_id');
        $this->dropColumn('auth_user', 'loaitaikhoan_id');
        $this->dropTable('donvi_quanly');
        $this->dropTable('dm_chudautu');
    }
}
