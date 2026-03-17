<?php

use yii\db\Migration;

class m260317_074441_add_filter_circle_to_dot_dangky extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('dot_dangky', 'filter_lat', $this->double());
        $this->addColumn('dot_dangky', 'filter_lng', $this->double());
        $this->addColumn('dot_dangky', 'filter_radius', $this->double());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('dot_dangky', 'filter_lat');
        $this->dropColumn('dot_dangky', 'filter_lng');
        $this->dropColumn('dot_dangky', 'filter_radius');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260317_074441_add_filter_circle_to_dot_dangky cannot be reverted.\n";

        return false;
    }
    */
}
