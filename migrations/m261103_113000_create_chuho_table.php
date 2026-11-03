<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%chuho}}`.
 */
class m261103_113000_create_chuho_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%chuho}}', [
            'id' => $this->primaryKey(),
            'canho_id' => $this->integer()->null(),
            'nendat_id' => $this->integer()->null(),
            'hoten' => $this->string(255)->null()->comment('Họ tên'),
            'ngaysinh' => $this->date()->null()->comment('Ngày sinh'),
            'cccd' => $this->string(20)->null()->comment('Số CCCD'),
            'ngaycap' => $this->date()->null()->comment('Ngày cấp'),
            'noicap' => $this->string(255)->null()->comment('Nơi cấp'),
            'sdt' => $this->string(50)->null()->comment('Số điện thoại'),
            'ghichu' => $this->text()->null()->comment('Ghi chú'),
            'status' => $this->integer()->defaultValue(1),
            'created_by' => $this->integer()->null(),
            'created_at' => $this->timestamp()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_at' => $this->timestamp()->null(),
        ]);

        $this->createIndex(
            '{{%idx-chuho-canho_id}}',
            '{{%chuho}}',
            'canho_id'
        );

        $this->addForeignKey(
            '{{%fk-chuho-canho_id}}',
            '{{%chuho}}',
            'canho_id',
            '{{%can_ho}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex(
            '{{%idx-chuho-nendat_id}}',
            '{{%chuho}}',
            'nendat_id'
        );

        $this->addForeignKey(
            '{{%fk-chuho-nendat_id}}',
            '{{%chuho}}',
            'nendat_id',
            '{{%nen_dat}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('{{%fk-chuho-nendat_id}}', '{{%chuho}}');
        $this->dropIndex('{{%idx-chuho-nendat_id}}', '{{%chuho}}');
        $this->dropForeignKey('{{%fk-chuho-canho_id}}', '{{%chuho}}');
        $this->dropIndex('{{%idx-chuho-canho_id}}', '{{%chuho}}');
        $this->dropTable('{{%chuho}}');
    }
}

