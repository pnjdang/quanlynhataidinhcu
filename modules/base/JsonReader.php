<?php

namespace app\modules\base;


class JsonReader
{
    public static function load($filePath)
    {
        $jsonData = file_get_contents($filePath);
        return json_decode($jsonData, true);
    }
}
