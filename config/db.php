<?php

$db = [
    'class' => 'yii\db\Connection',
    'dsn' => 'pgsql:host=192.168.1.95;port=6432;dbname=mophong_lun',
    'password' => '123!@#123',
    'username' => 'postgres',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    'enableSchemaCache' => true,
    'schemaCacheDuration' => 60,
    'schemaCache' => 'cache',
];

if (YII_ENV_DEV) {
    $db['dsn'] = 'pgsql:host=192.168.1.95;port=6432;dbname=mophong_lun';
    $db['enableSchemaCache'] = false;
}

return $db;
