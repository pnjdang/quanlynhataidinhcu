<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%version}}`.
 */
class m260928_015736_create_version_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%version}}', [
            'id' => $this->primaryKey(),
            'object_type' => $this->string(255)->notNull(),
            'object_id' => $this->integer(),
            'created_at' => $this->dateTime(),
            'action' => $this->string(255),
            'data' => $this->text(),
            'username' => $this->string(255),
        ]);

        $this->createIndex('idx-version-object', '{{%version}}', ['object_type', 'object_id']);
        $this->createIndex('idx-version-created_at', '{{%version}}', 'created_at');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%version}}');
    }
}
