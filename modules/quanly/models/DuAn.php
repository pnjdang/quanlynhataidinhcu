<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use app\modules\danhmuc\models\DmTrangthaiDa;
use app\modules\auth\models\AuthUser;
use Yii;

/**
 * This is the model class for table "du_an".
 *
 * @property int $id
 * @property string|null $ten Tên dự án TĐC
 * @property string|null $ma Mã dự án
 * @property string|null $chudautu Chủ đầu tư
 * @property int|null $phuongxa_id Phường/Xã
 * @property string|null $diachi Địa chỉ dự án
 * @property int|null $soho_anhhuong Tổng số hộ dân bị giải toả
 * @property int|null $nhucau_canho Số căn hộ TĐC dự kiến cần
 * @property int|null $nhucau_nendat Số nền đất TĐC dự kiến cần
 * @property bool|null $trong_diem Dự án trọng điểm/ cấp bách
 * @property int|null $trangthai_id Trạng thái tổng thể
 * @property string|null $tien_do Mô tả tiến độ
 * @property string|null $so_qd_phaply Số QĐ phê duyệt dự án
 * @property string|null $ngay_khoicong Ngày khởi công
 * @property string|null $ngay_hoanthanh Ngày dự kiến hoàn thành
 * @property int|null $tyle_hoanthanh % tiến độ (VD: 45%)
 * @property string|null $hinhanh Ảnh thực tế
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
 * @property string|null $ten_cc_tdc Tên chung cư TĐC
 * @property string|null $block Block/Lô/Khối
 * @property string|null $so_nha Số nhà
 * @property string|null $ten_duong Tên đường
 * @property string|null $ten_px_cu Tên phường/xã cũ
 * @property string|null $ten_qh_cu Tên quận/huyện cũ
 * @property string|null $ten_tp_cu Tên thành phố cũ
 * @property string|null $loai Loại căn hộ/nền đất
 * @property float|null $tong Tổng căn hộ/nền đất
 * @property float|null $botri Số đã bố trí
 * @property float|null $sl_trong Số lượng còn trống
 * @property float|null $tong_qm_canho Tổng quy mô căn hộ
 * @property float|null $tong_qm_nendat Tổng quy mô nền đất
 * @property float|null $tong_sl_canho Tổng số lượng căn hộ phục vụ TĐC
 * @property float|null $tong_sl_nendat Tổng số lượng nền đất phục vụ TĐC
 * @property float|null $sl_canho_trong Số căn hộ TĐC còn trống
 * @property float|null $sl_nendat_trong Số nền đất TĐC còn trống
 * @property float|null $sl_canho_qd Số căn hộ đã ban hành quyết định bố trí TĐC
 * @property float|null $sl_nendat_qd Số nền đất đã ban hành quyết định bố trí TĐC
 * @property float|null $sl_canho_chua_qd Số căn hộ chưa ban hành quyết định bố trí TĐC
 * @property float|null $sl_nendat_chua_qd Số nền đất chưa ban hành quyết định bố trí TĐC
 *
 * @property ChungCu[] $chungCus
 * @property KhuTdc[] $khuTdcs
 * @property Phuongxa $phuongxa
 * @property DmTrangthaiDa $trangthai
 */
class DuAn extends \app\modules\base\BaseModel
{

    public $file_phaply;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'du_an';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file_phaply'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, pdf, doc, docx, xls, xlsx', 'maxFiles' => 20],
            [['ten', 'ma', 'chudautu', 'phuongxa_id', 'diachi', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trong_diem', 'trangthai_id', 'tien_do', 'so_qd_phaply', 'ngay_khoicong', 'ngay_hoanthanh', 'tyle_hoanthanh', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'lat', 'long', 'geom_geojson', 'diachi_full', 'geom', 'ten_cc_tdc', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'loai', 'tong', 'botri', 'sl_trong', 'tong_qm_canho', 'tong_qm_nendat', 'tong_sl_canho', 'tong_sl_nendat', 'sl_canho_trong', 'sl_nendat_trong', 'sl_canho_qd', 'sl_nendat_qd', 'sl_canho_chua_qd', 'sl_nendat_chua_qd'], 'default', 'value' => null],
            [['phuongxa_id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trangthai_id', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['phuongxa_id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trangthai_id', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by'], 'integer'],
            [['diachi', 'tien_do', 'hinhanh', 'ghichu', 'geom_geojson', 'diachi_full', 'geom', 'ten_cc_tdc'], 'string'],
            [['trong_diem'], 'boolean'],
            [['ngay_khoicong', 'ngay_hoanthanh', 'created_at', 'updated_at'], 'safe'],
            [['lat', 'long', 'tong', 'botri', 'sl_trong', 'tong_qm_canho', 'tong_qm_nendat', 'tong_sl_canho', 'tong_sl_nendat', 'sl_canho_trong', 'sl_nendat_trong', 'sl_canho_qd', 'sl_nendat_qd', 'sl_canho_chua_qd', 'sl_nendat_chua_qd'], 'number'],
            [['ten', 'ma', 'chudautu', 'so_qd_phaply', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'loai'], 'string', 'max' => 255],
            [['trangthai_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTrangthaiDa::class, 'targetAttribute' => ['trangthai_id' => 'id']],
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
            'ten' => 'Tên dự án TĐC',
            'ma' => 'Mã dự án',
            'chudautu' => 'Chủ đầu tư',
            'phuongxa_id' => 'Phường/Xã',
            'diachi' => 'Địa chỉ dự án',
            'soho_anhhuong' => 'Tổng số hộ dân bị giải toả',
            'nhucau_canho' => 'Số căn hộ TĐC dự kiến cần',
            'nhucau_nendat' => 'Số nền đất TĐC dự kiến cần',
            'trong_diem' => 'Dự án trọng điểm/ cấp bách',
            'trangthai_id' => 'Trạng thái tổng thể',
            'tien_do' => 'Mô tả tiến độ',
            'so_qd_phaply' => 'Số QĐ phê duyệt dự án',
            'ngay_khoicong' => 'Ngày khởi công',
            'ngay_hoanthanh' => 'Ngày dự kiến hoàn thành',
            'tyle_hoanthanh' => '% tiến độ (VD: 45%)',
            'hinhanh' => 'Ảnh thực tế',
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
            'ten_cc_tdc' => 'Tên chung cư TĐC',
            'block' => 'Block/Lô/Khối',
            'so_nha' => 'Số nhà',
            'ten_duong' => 'Tên đường',
            'ten_px_cu' => 'Tên phường/xã cũ',
            'ten_qh_cu' => 'Tên quận/huyện cũ',
            'ten_tp_cu' => 'Tên thành phố cũ',
            'loai' => 'Loại căn hộ/nền đất',
            'tong' => 'Tổng căn hộ/nền đất',
            'botri' => 'Số đã bố trí',
            'sl_trong' => 'Số lượng còn trống',
            'tong_qm_canho' => 'Tổng quy mô căn hộ',
            'tong_qm_nendat' => 'Tổng quy mô nền đất',
            'tong_sl_canho' => 'Tổng số lượng căn hộ phục vụ TĐC',
            'tong_sl_nendat' => 'Tổng số lượng nền đất phục vụ TĐC',
            'sl_canho_trong' => 'Số căn hộ TĐC còn trống',
            'sl_nendat_trong' => 'Số nền đất TĐC còn trống',
            'sl_canho_qd' => 'Số căn hộ đã ban hành quyết định bố trí TĐC',
            'sl_nendat_qd' => 'Số nền đất đã ban hành quyết định bố trí TĐC',
            'sl_canho_chua_qd' => 'Số căn hộ chưa ban hành quyết định bố trí TĐC',
            'sl_nendat_chua_qd' => 'Số nền đất chưa ban hành quyết định bố trí TĐC',
            'file_phaply' => 'Đính kèm pháp lý',
        ];
    }

    /**
     * Gets query for [[ChungCus]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChungCus()
    {
        return $this->hasMany(ChungCu::class, ['duan_id' => 'id']);
    }

    /**
     * Gets query for [[KhuTdcs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKhuTdcs()
    {
        return $this->hasMany(KhuTdc::class, ['duan_id' => 'id']);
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
     * Gets query for [[Trangthai]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrangthai()
    {
        return $this->hasOne(DmTrangthaiDa::class, ['id' => 'trangthai_id']);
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
