<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use app\modules\commons\models\ResettlementProcess;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTiendobotri;
use app\modules\danhmuc\models\DmTrangthaisudung;
use app\modules\auth\models\AuthUser;
use Yii;

/**
 * This is the model class for table "nen_dat".
 *
 * @property int $id
 * @property int|null $khu_tdc_id Khu hạ tầng kỹ thuật
 * @property string|null $diachi Địa chỉ
 * @property int|null $phuongxa_id Phường/Xã
 * @property string|null $soto_bando Số tờ bản đồ
 * @property string|null $sothua Số thửa đất
 * @property float|null $dientich Diện tích
 * @property string|null $hientrang Hiện trạng hạ tầng kỹ thuật
 * @property int|null $trangthaisudung_id Trạng thái sử dụng
 * @property int|null $trangthaiphaply_id Trạng thái pháp lý
 * @property float|null $giatri_hd Giá trị HĐ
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
 * @property string|null $dai Chiều dài
 * @property string|null $rong Chiều rộng
 * @property string|null $sohieu_can Mã căn
 * @property string|null $tang Tầng
 * @property string|null $khoi Khối
 * @property string|null $ngay_bangiao Ngày bàn giao
 * @property string|null $d_hinhthuc_hd Hình thức hợp đồng
 * @property string|null $ngay_tiepnhan Ngày đơn vị đang quản lý tiếp nhận
 * @property string|null $dv_quanly Đơn vị hiện đang quản lý
 * @property string|null $quyetdinh Quyết định bố trí tái định cư
 * @property string|null $dv_bangiao Đơn vị bàn giao
 * @property float|null $d_sotien_thu Số tiền đã thu
 * @property float|null $d_sotien_conlai Số tiền còn lại
 * @property bool|null $trangthai_capgiay Cấp giấy CNQSDĐ (Đã cấp/ Chưa cấp)
 * @property bool|null $trangthai_noptien Nộp tiền (Chưa nộp/ Đã nộp)
 * @property bool|null $trangthai_boctham Tình trạng bốc thăm
 * @property string|null $phap_ly_giao_quan_ly Pháp lý giao quản lý
 * @property string|null $don_vi_duoc_giao_quan_ly Đơn vị được giao quản lý
 * @property int|null $tiendo_id Tiến độ bố trí
 *
 * @property KhuTdc $khuTdc
 * @property Phuongxa $phuongxa
 * @property ResettlementProcess[] $resettlementProcesses
 * @property DmTiendobotri $tiendo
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
            [['khu_tdc_id'], 'required', 'when' => function($model) { return $model->isNewRecord; }, 'message' => 'Vui lòng chọn Khu tái định cư.'],
            [['sohieu_can'], 'required'],
            [['khu_tdc_id', 'diachi', 'phuongxa_id', 'soto_bando', 'sothua', 'dientich', 'hientrang', 'trangthaisudung_id', 'trangthaiphaply_id', 'giatri_hd', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'lat', 'long', 'geom_geojson', 'diachi_full', 'geom', 'ma_dinhdanh', 'dai', 'rong', 'sohieu_can', 'tang', 'khoi', 'ngay_bangiao', 'd_hinhthuc_hd', 'ngay_tiepnhan', 'dv_quanly', 'quyetdinh', 'dv_bangiao', 'd_sotien_thu', 'd_sotien_conlai', 'trangthai_capgiay', 'trangthai_noptien', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'tiendo_id','trangthai_boctham'], 'default', 'value' => null],
            [['khu_tdc_id', 'phuongxa_id', 'trangthaisudung_id', 'trangthaiphaply_id', 'status', 'created_by', 'updated_by', 'tiendo_id'], 'default', 'value' => null],
            [['khu_tdc_id', 'phuongxa_id', 'trangthaisudung_id', 'trangthaiphaply_id', 'status', 'created_by', 'updated_by', 'tiendo_id'], 'integer'],
            [['dientich', 'giatri_hd', 'lat', 'long', 'd_sotien_thu', 'd_sotien_conlai'], 'number'],
            [['hientrang', 'hinhanh', 'ghichu', 'geom_geojson', 'diachi_full', 'geom', 'ma_dinhdanh', 'd_hinhthuc_hd', 'dv_quanly', 'quyetdinh', 'dv_bangiao', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly'], 'string'],
            [['created_at', 'updated_at', 'ngay_bangiao', 'ngay_tiepnhan'], 'safe'],
            [['trangthai_capgiay', 'trangthai_noptien', 'trangthai_boctham'], 'boolean'],
            [['diachi', 'soto_bando', 'sothua', 'sohieu_can', 'tang', 'khoi', 'dai', 'rong'], 'string', 'max' => 255],
            [['trangthaiphaply_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmPhaply::class, 'targetAttribute' => ['trangthaiphaply_id' => 'id']],
            [['tiendo_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTiendobotri::class, 'targetAttribute' => ['tiendo_id' => 'id']],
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
            'khu_tdc_id' => 'Khu hạ tầng kỹ thuật',
            'diachi' => 'Địa chỉ',
            'phuongxa_id' => 'Phường/Xã',
            'soto_bando' => 'Số tờ bản đồ',
            'sothua' => 'Số thửa đất',
            'dientich' => 'Diện tích (m2)',
            'hientrang' => 'Hiện trạng hạ tầng kỹ thuật',
            'trangthaisudung_id' => 'Trạng thái sử dụng',
            'trangthaiphaply_id' => 'Trạng thái pháp lý',
            'giatri_hd' => 'Giá trị HĐ',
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
            'dai' => 'Chiều dài',
            'rong' => 'Chiều rộng',
            'sohieu_can' => 'Mã nền',
            'tang' => 'Tầng',
            'khoi' => 'Khối',
            'ngay_bangiao' => 'Ngày bàn giao',
            'd_hinhthuc_hd' => 'Hình thức hợp đồng',
            'ngay_tiepnhan' => 'Ngày đơn vị đang quản lý tiếp nhận',
            'dv_quanly' => 'Đơn vị hiện đang quản lý',
            'quyetdinh' => 'Quyết định bố trí tái định cư',
            'dv_bangiao' => 'Đơn vị bàn giao',
            'd_sotien_thu' => 'Số tiền đã thu',
            'd_sotien_conlai' => 'Số tiền còn lại',
            'trangthai_capgiay' => 'Cấp giấy CNQSDĐ (Đã cấp/ Chưa cấp)',
            'trangthai_noptien' => 'Nộp tiền (Chưa nộp/ Đã nộp)',
            'phap_ly_giao_quan_ly' => 'Pháp lý giao quản lý',
            'don_vi_duoc_giao_quan_ly' => 'Đơn vị được giao quản lý',
            'trangthai_boctham' => 'Tình trạng bốc thăm',
            'tiendo_id' => 'Tiến độ bố trí',
        ];
    }

     /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (!empty($this->ngay_tiepnhan) && strpos($this->ngay_tiepnhan, '/') !== false) {
                $date = \DateTime::createFromFormat('d/m/Y', $this->ngay_tiepnhan);
                if ($date) {
                    $this->ngay_tiepnhan = $date->format('Y-m-d');
                }
            }

            if (!empty($this->ngay_bangiao) && strpos($this->ngay_bangiao, '/') !== false) {
                $date = \DateTime::createFromFormat('d/m/Y', $this->ngay_bangiao);
                if ($date) {
                    $this->ngay_bangiao = $date->format('Y-m-d');
                }
            }
            return true;
        }
        return false;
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
        return $this->hasMany(ResettlementProcess::class, ['nendat_id' => 'id']);
    }

    /**
     * Gets query for [[Tiendo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTiendo()
    {
        return $this->hasOne(DmTiendobotri::class, ['id' => 'tiendo_id']);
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

    /**
     * Gets query for [[CreatedUser]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedUser()
    {
        return $this->hasOne(AuthUser::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[UpdatedUser]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedUser()
    {
        return $this->hasOne(AuthUser::class, ['id' => 'updated_by']);
    }

}
