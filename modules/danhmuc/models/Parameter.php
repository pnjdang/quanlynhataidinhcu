<?php

namespace app\modules\danhmuc\models;

use app\modules\lopdulieu\models\Lopdulieu;
use Yii;

/**
 * This is the model class for table "parameter".
 *
 * @property int $id
 * @property string|null $url
 * @property string|null $username
 * @property string|null $password
 * @property string|null $method
 * @property string|null $path
 * @property int|null $dulieu_nguon
 * @property int|null $dulieu_dich
 * @property string|null $schedule_time
 * @property int|null $status
 * @property string|null $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class Parameter extends \app\modules\base\BaseModel
{

    public $mapping_fields;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parameter';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['url', 'username', 'password', 'method'], 'required'],
            [['url', 'username', 'password', 'method', 'path', 'dulieu_nguon', 'dulieu_dich', 'schedule_time', 'status', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['dulieu_nguon', 'dulieu_dich', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['dulieu_nguon', 'dulieu_dich', 'status', 'created_by', 'updated_by'], 'integer'],
            [['schedule_time', 'created_at', 'updated_at', 'mapping_fields'], 'safe'],
            [['url', 'username', 'password', 'method', 'path'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'url' => 'URL API kết nối',
            'username' => 'Username',
            'password' => 'Password',
            'method' => 'Kiểu dịch vụ',
            'path' => 'Đường dẫn',
            'dulieu_nguon' => 'Dữ liệu nguồn',
            'dulieu_dich' => 'Dữ liệu đích',
            'schedule_time' => 'Thời gian chạy tích hợp dữ liệu định kỳ',
            'status' => 'Status',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Lopdulieu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDulieunguon()
    {
        return $this->hasOne(Lopdulieu::class, ['id' => 'dulieu_nguon']);
    }

    /**
     * Gets query for [[Lopdulieu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDulieudich()
    {
        return $this->hasOne(Lopdulieu::class, ['id' => 'dulieu_dich']);
    }
}
