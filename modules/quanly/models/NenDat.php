<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use app\modules\commons\models\ResettlementProcess;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTrangthaisudung;
use Yii;

/**
 * This is the model class for table "nen_dat".
 *
 * @property int $id
 * @property int|null $khu_tdc_id Khu TĐC
 * @property string|null $diachi Địa chỉ
 * @property int|null $phuongxa_id Phường/Xã
 * @property string|null $soto_bando Số tờ bản đồ
 * @property string|null $sothua Số thửa đất
 * @property float|null $dientich Diện tích nền đất
 * @property string|null $hientrang Hiện trạng hạ tầng kỹ thuật
 * @property int|null $trangthaisudung_id Trạng thái sử dụng
 * @property int|null $trangthaiphaply_id Trạng thái pháp lý
 * @property float|null $giatri Giá trị định giá của nền đất
 * @property string|null $hinhanh Ảnh thực tế nền đất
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
 * @property string|null $ma_dinhdanh Mã định danh
 * @property string|null $sohieu_can Số hiệu căn
 * @property string|null $tang Tầng
 * @property string|null $khoi Khối
 * @property string|null $ngay_tiepnhan Ngày tiếp nhận
 * @property string|null $ngay_bangiao Ngày bàn giao
 * @property string|null $dv_bangiao Đơn vị bàn giao
 * @property string|null $d_hinhthuc_hd Hình thức hợp đồng
 * @property float|null $d_giatri_hd Giá trị hợp đồng
 * @property float|null $d_sotien_thu Số tiền đã thu
 * @property float|null $d_sotien_conlai Số tiền còn lại
 * @property bool|null $d_bangiao Bàn giao nhà
 * @property bool|null $trangthai_tn Trạng thái (Chưa/ Đã tiếp nhận)
 *
 * @property KhuTdc $khuTdc
 * @property Phuongxa $phuongxa
 * @property ResettlementProcess[] $resettlementProcesses
 * @property DmPhaply $trangthaiphaply
 * @property DmTrangthaisudung $trangthaisudung
 */
class NenDat extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'nen_dat';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // khu_tdc_id must always be selected when creating/editing a record
            [['khu_tdc_id'], 'required'],
            [['khu_tdc_id', 'diachi', 'phuongxa_id', 'soto_bando', 'sothua', 'dientich', 'hientrang', 'trangthaisudung_id', 'trangthaiphaply_id', 'giatri', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'lat', 'long', 'geom_geojson', 'diachi_full', 'geom', 'ma_dinhdanh', 'sohieu_can', 'tang', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_bangiao'], 'default', 'value' => null],
            [['khu_tdc_id', 'phuongxa_id', 'trangthaisudung_id', 'trangthaiphaply_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['khu_tdc_id', 'phuongxa_id', 'trangthaisudung_id', 'trangthaiphaply_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['dientich', 'giatri', 'lat', 'long', 'd_giatri_hd', 'd_sotien_thu', 'd_sotien_conlai'], 'number'],
            [['hientrang', 'hinhanh', 'ghichu', 'geom_geojson', 'diachi_full', 'geom', 'ma_dinhdanh', 'dv_bangiao', 'd_hinhthuc_hd'], 'string'],
            [['d_bangiao', 'trangthai_tn'], 'boolean'],
            [['created_at', 'updated_at', 'ngay_tiepnhan', 'ngay_bangiao'], 'safe'],
            [['diachi', 'soto_bando', 'sothua', 'sohieu_can', 'tang', 'khoi'], 'string', 'max' => 255],
            [['trangthaiphaply_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmPhaply::class, 'targetAttribute' => ['trangthaiphaply_id' => 'id']],
            [['trangthaisudung_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTrangthaisudung::class, 'targetAttribute' => ['trangthaisudung_id' => 'id']],
            [['khu_tdc_id'], 'exist', 'skipOnError' => true, 'targetClass' => KhuTdc::class, 'targetAttribute' => ['khu_tdc_id' => 'id']],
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
            'khu_tdc_id' => 'Khu TĐC',
            'diachi' => 'Địa chỉ',
            'phuongxa_id' => 'Phường/Xã',
            'soto_bando' => 'Số tờ bản đồ',
            'sothua' => 'Số thửa đất',
            'dientich' => 'Diện tích nền đất',
            'hientrang' => 'Hiện trạng hạ tầng kỹ thuật',
            'trangthaisudung_id' => 'Trạng thái sử dụng',
            'trangthaiphaply_id' => 'Trạng thái pháp lý',
            'giatri' => 'Giá trị định giá của nền đất',
            'hinhanh' => 'Ảnh thực tế nền đất',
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
            'ma_dinhdanh' => 'Mã định danh',
            'sohieu_can' => 'Số hiệu',
            'tang' => 'Tầng',
            'khoi' => 'Khối',
            'ngay_tiepnhan' => 'Ngày tiếp nhận',
            'ngay_bangiao' => 'Ngày bàn giao',
            'dv_bangiao' => 'Đơn vị bàn giao',
            'd_hinhthuc_hd' => 'Hình thức hợp đồng',
            'd_giatri_hd' => 'Giá trị hợp đồng',
            'd_sotien_thu' => 'Số tiền đã thu',
            'd_sotien_conlai' => 'Số tiền còn lại',
            'd_bangiao' => 'Bàn giao nhà',
            'trangthai_tn' => 'Trạng thái (Chưa/ Đã tiếp nhận)',
        ];
    }

    /**
     * Gets query for [[KhuTdc]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKhuTdc()
    {
        return $this->hasOne(KhuTdc::class, ['id' => 'khu_tdc_id']);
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
     * Gets query for [[ResettlementProcesses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResettlementProcesses()
    {
        return $this->hasMany(ResettlementProcess::class, ['nen_dat_id' => 'id']);
    }

    /**
     * Gets query for [[Trangthaiphaply]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrangthaiphaply()
    {
        return $this->hasOne(DmPhaply::class, ['id' => 'trangthaiphaply_id']);
    }

    /**
     * Gets query for [[Trangthaisudung]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrangthaisudung()
    {
        return $this->hasOne(DmTrangthaisudung::class, ['id' => 'trangthaisudung_id']);
    }

}
