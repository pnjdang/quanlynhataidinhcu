<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%can_ho}}`.
 */
class m260320_024947_add_new_columns_to_can_ho_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('can_ho', 'phap_ly_giao_quan_ly', $this->string(255)->comment('Pháp lý giao quản lý'));
        $this->addColumn('can_ho', 'don_vi_duoc_giao_quan_ly', $this->string(255)->comment('Đơn vị được giao quản lý'));
        $this->addColumn('can_ho', 'thoi_han_su_dung', $this->string(255)->comment('Thời hạn sử dụng'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('can_ho', 'phap_ly_giao_quan_ly');
        $this->dropColumn('can_ho', 'don_vi_duoc_giao_quan_ly');
        $this->dropColumn('can_ho', 'thoi_han_su_dung');
    }
}
