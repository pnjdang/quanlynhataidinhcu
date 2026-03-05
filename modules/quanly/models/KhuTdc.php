<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use Yii;

/**
 * This is the model class for table "khu_tdc".
 *
 * @property int $id
 * @property string|null $ten_khu Tên khu TĐC
 * @property string|null $diachi Địa chỉ
 * @property int|null $phuongxa_id Phường/Xã
 * @property int|null $duan_id dự án đầu tư công/TĐC
 * @property string|null $donvi_quanly Cơ quan, đơn vị đang quản lý
 * @property int|null $tongso_can Tổng số lượng nền đất
 * @property int|null $sotang Số tầng
 * @property int|null $nam_bangiao Năm hoàn thành/bàn giao đưa vào sử dụng
 * @property string|null $tienich Danh sách tiện ích (thang máy, bãi xe, công viên...)
 * @property string|null $hinhanh Ảnh thực tế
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
 * @property string|null $quan_cu Quận cũ
 *
 * @property Phuongxa $phuongxa
 */
class KhuTdc extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'khu_tdc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten_khu', 'diachi', 'phuongxa_id', 'duan_id', 'donvi_quanly', 'tongso_can', 'sotang', 'nam_bangiao', 'tienich', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'geom', 'lat', 'long', 'geom_geojson', 'diachi_full', 'quan_cu'], 'default', 'value' => null],
            [['ten_khu', 'diachi', 'donvi_quanly', 'tienich', 'hinhanh', 'ghichu', 'geom', 'geom_geojson', 'diachi_full'], 'string'],
            [['phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['lat', 'long'], 'number'],
            [['quan_cu'], 'string', 'max' => 255],
            [['phuongxa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Phuongxa::class, 'targetAttribute' => ['phuongxa_id' => 'id']],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuAn::class, 'targetAttribute' => ['duan_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten_khu' => 'Tên khu TĐC',
            'diachi' => 'Địa chỉ',
            'phuongxa_id' => 'Phường/Xã',
            'duan_id' => 'Dự án',
            'donvi_quanly' => 'Cơ quan, đơn vị đang quản lý',
            'tongso_can' => 'Tổng số lượng nền đất',
            'sotang' => 'Số tầng',
            'nam_bangiao' => 'Năm hoàn thành/bàn giao đưa vào sử dụng',
            'tienich' => 'Danh sách tiện ích (thang máy, bãi xe, công viên...)',
            'hinhanh' => 'Ảnh thực tế',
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
            'quan_cu' => 'Quận cũ',
        ];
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

    /**
     * Gets query for [[Duan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuan()
    {
        return $this->hasOne(DuAn::class, ['id' => 'duan_id']);
    }

}
