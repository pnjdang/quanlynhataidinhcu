<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use app\modules\danhmuc\models\DmNguonvon;
use app\modules\auth\models\AuthUser;
use Yii;

/**
 * This is the model class for table "khu_tdc".
 *
 * @property int $id
 * @property string|null $ten_khu
 * @property string|null $diachi Địa chỉ
 * @property int|null $phuongxa_id Phường/ Xã
 * @property int|null $duan_id dự án TĐC
 * @property string|null $donvi_quanly Cơ quan, đơn vị đang quản lý vận hành
 * @property int|null $tongso_can
 * @property int|null $sotang
 * @property int|null $nam_bangiao Năm hoàn thành/bàn giao đưa vào sử dụng
 * @property string|null $tienich
 * @property string|null $hinhanh
 * @property string|null $ghichu
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 * @property float|null $lat
 * @property float|null $long
 * @property string|null $geom_geojson
 * @property string|null $diachi_full
 * @property string|null $quan_cu
 * @property string|null $geom
 * @property string|null $block
 * @property string|null $so_nha Số nhà
 * @property string|null $ten_duong Tên đường
 * @property string|null $ten_px_cu Tên phường/xã cũ
 * @property string|null $ten_qh_cu Tên quận/huyện cũ
 * @property string|null $ten_tp_cu Tên thành phố cũ
 * @property float|null $botri Số đã bố trí
 * @property float|null $sl_trong Số nền đất TĐC còn trống
 * @property string|null $ma_dinhdanh Mã định danh
 * @property float|null $tong_qm Tổng quy mô nền đất
 * @property float|null $tong_tdc Tổng số lượng nền đất phục vụ TĐC
 * @property float|null $sl_qd Số nền đất đã ban hành quyết định bố trí TĐC
 * @property float|null $sl_chua_qd Số nền đất chưa ban hành quyết định bố trí TĐC

 * @property float|null $tamung_boithuong Tạm ứng ngân sách từ tiền bồi thường của dự án đầu tư công để mua lại
 * @property float|null $tamung_tp Tạm ứng ngân sách Thành phố để mua lại
 * @property float|null $dautu_ngansach Đầu tư xây dựng bằng nguồn vốn ngân sách
 * @property float|null $vonvay_tp Vốn vay của Công ty Đầu tư Tài chính Nhà nước TP
 * @property float|null $dat_hoandoi Đất công hoán đổi
 * @property float|null $von_khac Vốn khác
 *
 * @property DuAn $duan
 * @property NenDat[] $nenDats
 * @property Phuongxa $phuongxa
 */
class KhuTdc extends \app\modules\base\BaseModel
{

    public $file_attach;

    public function init()
    {
        parent::init();
        if ($this->isNewRecord && empty($this->ma_dinhdanh) && static::class === self::class) {
            $this->ma_dinhdanh = 'N' . substr(time(), -5). '-' . str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
        }
    }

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
            [['duan_id'], 'required', 'when' => function($model) { return $model->isNewRecord; }, 'message' => 'Vui lòng chọn Dự án.'],
            [['ma_dinhdanh'], 'required'],
            [['ma_dinhdanh'], 'unique', 'message' => 'Mã định danh đã tồn tại trong hệ thống.'],
            [['ten_khu', 'diachi', 'phuongxa_id','nguonvon_id', 'duan_id', 'donvi_quanly', 'tongso_can', 'sotang', 'nam_bangiao', 'tienich', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'lat', 'long', 'geom_geojson', 'diachi_full', 'quan_cu', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'botri', 'sl_trong', 'ma_dinhdanh', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd'], 'default', 'value' => null],
            [['ten_khu', 'diachi', 'donvi_quanly', 'tienich', 'hinhanh', 'ghichu', 'geom_geojson', 'diachi_full', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'ma_dinhdanh'], 'string'],
            [['phuongxa_id','nguonvon_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['phuongxa_id','nguonvon_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['lat', 'long', 'botri', 'sl_trong', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd'], 'number'],
            [['quan_cu'], 'string', 'max' => 255],
            [['file_attach'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxFiles' => 20],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuAn::class, 'targetAttribute' => ['duan_id' => 'id']],
            [['phuongxa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Phuongxa::class, 'targetAttribute' => ['phuongxa_id' => 'id']],
            [['nguonvon_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmNguonvon::class, 'targetAttribute' => ['nguonvon_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten_khu' => 'Tên khu',
            'diachi' => 'Địa chỉ',
            'phuongxa_id' => 'Phường/ Xã',
            'nguonvon_id' => 'Nguồn vốn hình thành',
            'duan_id' => 'Khu TĐC',
            'donvi_quanly' => 'Cơ quan, đơn vị đang quản lý vận hành',
            'tongso_can' => 'Tổng số nền',
            'sotang' => 'Sotang',
            'nam_bangiao' => 'Năm hoàn thành/bàn giao đưa vào sử dụng',
            'tienich' => 'Tienich',
            'hinhanh' => 'Hinhanh',
            'ghichu' => 'Ghichu',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'lat' => 'Lat',
            'long' => 'Long',
            'geom_geojson' => 'Geom Geojson',
            'diachi_full' => 'Địa chỉ đầy đủ',
            'quan_cu' => 'Quận cũ',
            'geom' => 'Geom',
            'block' => 'Block',
            'so_nha' => 'Số nhà',
            'ten_duong' => 'Tên đường',
            'ten_px_cu' => 'Tên phường/xã cũ',
            'ten_qh_cu' => 'Tên quận/huyện cũ',
            'ten_tp_cu' => 'Tên thành phố cũ',
            'botri' => 'Số đã bố trí',
            'sl_trong' => 'Số nền đất TĐC còn trống',
            'ma_dinhdanh' => 'Mã định danh',
            'tong_qm' => 'Tổng quy mô nền đất',
            'tong_tdc' => 'Tổng số lượng nền đất phục vụ TĐC',
            'sl_qd' => 'Số nền đất đã ban hành quyết định bố trí TĐC',
            'sl_chua_qd' => 'Số nền đất chưa ban hành quyết định bố trí TĐC',
            'file_attach' => 'Hình ảnh đính kèm',
        ];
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
     * Gets query for [[NenDats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNenDats()
    {
        return $this->hasMany(NenDat::class, ['khu_tdc_id' => 'id']);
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
     * Gets query for [[DmNguonvon]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNguonvon()
    {
        return $this->hasOne(DmNguonvon::class, ['id' => 'nguonvon_id']);
    }

    public function getTongSoNenDatThucTe()
    {
        return $this->getNenDats()->where(['status' => 1])->count();
    }

    public function getSoNenDatConTrongThucTe()
    {
        return $this->getNenDats()->where(['status' => 1, 'tiendo_id' => [1, 4]])->count();
    }

    public function getTongSoNenDatChuaBocTham()
    {
        return $this->getNenDats()->where(['status' => 1, 'trangthai_boctham' => false])->count();
    }

    public function getTongSoNenDatChuaCoQd()
    {
        return $this->getNenDats()->where(['status' => 1])->andWhere(['or', ['!=', 'tiendo_id', 3], ['tiendo_id' => null]])->count();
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
