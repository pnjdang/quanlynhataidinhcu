<?php

use yii\db\Migration;

/**
 * Renames `ma_dinhdanh` column in `can_ho` and `nen_dat` tables.
 */
class m260818_103000_rename_ma_dinhdanh_columns extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Check and rename in can_ho table if ma_dinhdanh exists
        $tableCanHo = $this->db->getTableSchema('can_ho');
        if ($tableCanHo && isset($tableCanHo->columns['ma_dinhdanh'])) {
            $this->renameColumn('can_ho', 'ma_dinhdanh', 'ch_madinhdanh');
        } elseif ($tableCanHo && !isset($tableCanHo->columns['ch_madinhdanh'])) {
            $this->addColumn('can_ho', 'ch_madinhdanh', $this->string(255)->unique()->null()->comment('Mã định danh căn hộ'));
        }

        // Check and rename in nen_dat table if ma_dinhdanh exists
        $tableNenDat = $this->db->getTableSchema('nen_dat');
        if ($tableNenDat && isset($tableNenDat->columns['ma_dinhdanh'])) {
            $this->renameColumn('nen_dat', 'ma_dinhdanh', 'nd_madinhdanh');
        } elseif ($tableNenDat && !isset($tableNenDat->columns['nd_madinhdanh'])) {
            $this->addColumn('nen_dat', 'nd_madinhdanh', $this->string(255)->unique()->null()->comment('Mã định danh nền đất'));
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $tableCanHo = $this->db->getTableSchema('can_ho');
        if ($tableCanHo && isset($tableCanHo->columns['ch_madinhdanh'])) {
            $this->renameColumn('can_ho', 'ch_madinhdanh', 'ma_dinhdanh');
        }

        $tableNenDat = $this->db->getTableSchema('nen_dat');
        if ($tableNenDat && isset($tableNenDat->columns['nd_madinhdanh'])) {
            $this->renameColumn('nen_dat', 'nd_madinhdanh', 'ma_dinhdanh');
        }
    }
}
