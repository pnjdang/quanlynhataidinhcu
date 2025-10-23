<?php

namespace app\modules;

class TransactionUtil
{
    public static function run($callback)
    {
        try {
            $result = \Yii::$app->db->transaction($callback);
            return $result;
        } catch (\Throwable $th) {
            return false;
        }
    }
}
