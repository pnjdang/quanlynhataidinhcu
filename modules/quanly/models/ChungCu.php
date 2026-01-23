<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use Yii;

/**
 * This is the model class for table "chung_cu".
 *
 * @property int $id
 * @property string|null $ten_chungcu Tên chung cư
 * @property string|null $diachi Địa chỉ
 * @property int|null $phuongxa_id Phường/Xã
 * @property int|null $duan_id dự án đầu tư công/TĐC
 * @property string|null $donvi_quanly Cơ quan, đơn vị đang quản lý vận hành
 * @property int|null $tongso_can Tổng số lượng căn hộ trong chung cư
 * @property int|null $sotang Số tầng
 * @property int|null $nam_bangiao Năm hoàn thành/bàn giao đưa vào sử dụng
 * @property string|null $tienich Danh sách tiện ích (thang máy, bãi xe, công viên...)
 * @property string|null $hinhanh Ảnh thực tế chung cư
 * @property string|null $ghichu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 * @property string|null $geom
 * @property float|null $lat
 * @property float|null $long
 * @property string|null $geom_geojson
 * @property string|null $diachi_full Địa chỉ
 *
 * @property CanHo[] $canHos
 * @property Phuongxa $phuongxa
 */
class ChungCu extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'chung_cu';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten_chungcu', 'diachi', 'phuongxa_id', 'duan_id', 'donvi_quanly', 'tongso_can', 'sotang', 'nam_bangiao', 'tienich', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'geom', 'lat', 'long', 'geom_geojson', 'diachi_full'], 'default', 'value' => null],
            [['phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'integer'],
            [['tienich', 'hinhanh', 'ghichu', 'geom', 'geom_geojson', 'diachi_full'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['lat', 'long'], 'number'],
            [['ten_chungcu', 'diachi', 'donvi_quanly'], 'string', 'max' => 255],
            [['phuongxa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Phuongxa::class, 'targetAttribute' => ['phuongxa_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten_chungcu' => 'Tên chung cư',
            'diachi' => 'Địa chỉ',
            'phuongxa_id' => 'Phường/Xã',
            'duan_id' => 'dự án đầu tư công/TĐC',
            'donvi_quanly' => 'Cơ quan, đơn vị đang quản lý vận hành',
            'tongso_can' => 'Tổng số lượng căn hộ trong chung cư',
            'sotang' => 'Số tầng',
            'nam_bangiao' => 'Năm hoàn thành/bàn giao đưa vào sử dụng',
            'tienich' => 'Danh sách tiện ích (thang máy, bãi xe, công viên...)',
            'hinhanh' => 'Ảnh thực tế chung cư',
            'ghichu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'geom' => 'Geom',
            'lat' => 'Lat',
            'long' => 'Long',
            'geom_geojson' => 'Geom Geojson',
            'diachi_full' => 'Địa chỉ',
        ];
    }

    /**
     * Gets query for [[CanHos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCanHos()
    {
        return $this->hasMany(CanHo::class, ['chungcu_id' => 'id']);
    }

    /**
     * Gets query for [[Phuongxa]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhuongxa()
    {
        return $this->hasOne(Phuongxa::class, ['id' => 'phuongxa_id']);
    }

}
