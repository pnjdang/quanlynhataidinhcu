<?php

namespace app\modules\danhmuc\models;

use Yii;

/**
 * This is the model class for table "import_history".
 *
 * @property int $id
 * @property string|null $table
 * @property int|null $status
 * @property string|null $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 * @property string|null $temp_id
 * @property bool|null $trang_thai
 * @property string|null $error_log
 * @property string|null $error_file
 * @property string|null $url
 * @property int|null $record
 */
class ImportHistory extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'import_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['table', 'status', 'created_at', 'created_by', 'updated_at', 'updated_by', 'temp_id', 'trang_thai', 'error_log', 'error_file', 'url', 'record'], 'default', 'value' => null],
            [['status', 'created_by', 'updated_by', 'record'], 'default', 'value' => null],
            [['status', 'created_by', 'updated_by', 'record'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['temp_id', 'error_log', 'url', 'error_file'], 'string'],
            [['trang_thai'], 'boolean'],
            [['table'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'table' => 'Table',
            'status' => 'Status',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'temp_id' => 'Temp ID',
            'url' => 'Đường dẫn tệp tin',
            'trang_thai' => 'Trạng thái',
            'error_log' => 'Error Log',
            'error_file' => 'Error File',
            'record' => 'Số lượng dòng',
        ];
    }

}
