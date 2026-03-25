<?php

namespace app\modules\quanly\models;

use Yii;

/**
 * This is the model class for table "dot_dangky".
 *
 * @property int $id
 * @property string|null $ten Tên đợt
 * @property string|null $thoihan Thời hạn người dân đăng ký
 * @property int|null $duan_id Dự án
 * @property string|null $ghichu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 *
 * @property DuanDtc $duanDtc
 */
class DotDangky extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */

    public $tai_lieu;

    public static function tableName()
    {
        return 'dot_dangky';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten', 'thoihan', 'duan_id', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'filter_lat', 'filter_lng', 'filter_radius', 'nhucau_canho', 'nhucau_nendat'], 'default', 'value' => null],
            [['thoihan', 'created_at', 'updated_at', 'tai_lieu'], 'safe'],
            [['duan_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['duan_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['nhucau_canho', 'nhucau_nendat'], 'number'],
            [['ten', 'ghichu'], 'string', 'max' => 255],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['duan_id' => 'id']],
            [['ghichu'], 'string'],
            [['filter_lat', 'filter_lng', 'filter_radius'], 'number'],
            [['ten'], 'string', 'max' => 255],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['duan_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten' => 'Tên đợt',
            'thoihan' => 'Thời hạn người dân đăng ký',
            'duan_id' => 'Dự án',
            'tai_lieu' => 'Tài liệu đính kèm',
            'ghichu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'filter_lat' => 'Vĩ độ lọc',
            'filter_lng' => 'Kinh độ lọc',
            'filter_radius' => 'Bán kính lọc',
            'nhucau_canho' => 'Nhu cầu căn hộ dự kiến',
            'nhucau_nendat' => 'Nhu cầu nền đất dự kiến',
        ];
    }

    /**
     * Gets query for [[Duan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuanDtc()
    {
        return $this->hasOne(DuanDtc::class, ['id' => 'duan_id']);
    }

}
