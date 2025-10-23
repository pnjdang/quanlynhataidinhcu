<?php

namespace app\modules\base;

use app\services\DebugService;
use app\services\UtilityService;
use Yii;
use yii\base\Model;

class ExcelTemp extends Model
{
    public $fileupload;
    public $filename;

    public function rules()
    {
        return [
            [['fileupload'], 'file', 'skipOnEmpty' => false, 'extensions' => 'xlsx', 'maxSize' => 1024 * 1024 * 5],
        ];
    }

    public function upload($folderName)
    {
        if ($this->validate()) {
            $dir = 'uploads/' . Yii::$app->user->identity->username . '/' . $folderName;
            date_default_timezone_set("Asia/Ho_Chi_Minh");
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }

            $baseName = str_replace(' ', '-', strtolower(UtilityService::utf8convert(trim($this->fileupload->baseName))));
            $extension = $this->fileupload->extension;
            $fileName = $baseName . '.' . $extension;
            $filePath = $dir . '/' . $fileName;

            $i = 1;
            while (file_exists($filePath)) {
                $fileName = $baseName . '_' . $i . '.' . $extension;
                $filePath = $dir . '/' . $fileName;
                $i++;
            }

            if ($this->fileupload->saveAs($filePath)) {
                $this->filename = $fileName;
                return true;
            }
        }
        return false;
    }
}
