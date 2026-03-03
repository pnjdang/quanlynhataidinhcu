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
 * @property float|null $lat
 * @property float|null $long
 * @property string|null $geom_geojson
 * @property string|null $diachi_full Địa chỉ
 * @property string|null $geom
 * @property string|null $block Block/Lô/Khối
 * @property string|null $so_nha Số nhà
 * @property string|null $ten_duong Tên đường
 * @property string|null $ten_px_cu Tên phường/xã cũ
 * @property string|null $ten_qh_cu Tên quận/huyện cũ
 * @property string|null $ten_tp_cu Tên thành phố cũ
 * @property float|null $botri Số đã bố trí
 * @property float|null $sl_trong Số lượng còn trống
 * @property string|null $ma_dinhdanh Mã định danh
 *
 * @property CanHo[] $canHos
 * @property DuAn $duan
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
            [['ten_chungcu', 'diachi', 'phuongxa_id', 'duan_id', 'donvi_quanly', 'tongso_can', 'sotang', 'nam_bangiao', 'tienich', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'lat', 'long', 'geom_geojson', 'diachi_full', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'botri', 'sl_trong', 'ma_dinhdanh'], 'default', 'value' => null],
            [['phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'integer'],
            [['tienich', 'hinhanh', 'ghichu', 'geom_geojson', 'diachi_full', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'ma_dinhdanh'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['lat', 'long', 'botri', 'sl_trong'], 'number'],
            [['ten_chungcu', 'diachi', 'donvi_quanly'], 'string', 'max' => 255],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuAn::class, 'targetAttribute' => ['duan_id' => 'id']],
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
            'lat' => 'Lat',
            'long' => 'Long',
            'geom_geojson' => 'Geom Geojson',
            'diachi_full' => 'Địa chỉ',
            'geom' => 'Geom',
            'block' => 'Block/Lô/Khối',
            'so_nha' => 'Số nhà',
            'ten_duong' => 'Tên đường',
            'ten_px_cu' => 'Tên phường/xã cũ',
            'ten_qh_cu' => 'Tên quận/huyện cũ',
            'ten_tp_cu' => 'Tên thành phố cũ',
            'botri' => 'Số đã bố trí',
            'sl_trong' => 'Số lượng còn trống',
            'ma_dinhdanh' => 'Mã định danh',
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
     * Gets query for [[Duan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuan()
    {
        return $this->hasOne(DuAn::class, ['id' => 'duan_id']);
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
