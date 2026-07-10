<?php

namespace app\modules\quanly\models;

use app\modules\danhmuc\models\DmLoaigiaitoa;
use app\modules\danhmuc\models\DmLoaihoso;
use app\modules\danhmuc\models\DmVitridat;
use app\modules\auth\models\AuthUser;
use Yii;

/**
 * This is the model class for table "ho_dan".
 *
 * @property int $id
 * @property string $ma_hs Mã hồ sơ
 * @property string $ten Họ và tên chủ hộ
 * @property string|null $cccd Số CCCD
 * @property string|null $diachi_thuongtru Địa chỉ thường trú
 * @property string|null $diachi_giaitoa Địa chỉ giải toả
 * @property int|null $giaitoa_id Loại giải toả
 * @property int|null $vitridat_id Vị trí đất
 * @property string|null $mota_vitri Mô tả vị trí
 * @property float|null $tong_dt_thuhoi Tổng diện tích thu hồi
 * @property float|null $dt_dat_o Diện tích đất ở
 * @property float|null $dt_dat_nn Diện tích đất nông nghiệp
 * @property float|null $dt_dat_khac Diện tích đất khác
 * @property float|null $giatri_bt_dat_o Giá trị BT, HT đất ở
 * @property float|null $tong_giatri_bt_dat Tổng giá trị BT, HT đất
 * @property float|null $tong_dt_xaydung Tổng diện tích xây dựng
 * @property float|null $dt_nha Diện tích nhà
 * @property float|null $dt_congtrinh_khac Diện tích công trình khác
 * @property float|null $dt_san Diện tích sàn
 * @property float|null $tong_giatri_bt_ht Tổng giá trị BT, HT
 * @property int|null $hoso_id Loại hồ sơ
 * @property string|null $tieuchuan_tdc Tiêu chuẩn TĐC
 * @property string|null $ghichu Ghi chú
 * @property int|null $status Trạng thái
 * @property string|null $created_at Ngày tạo
 * @property int|null $created_by Người tạo
 * @property string|null $updated_at
 * @property int|null $updated_by
 * @property string|null $thanhvien Thông tin thành viên khác
 * @property string|null $dienthoai Điện thoại
 * @property string|null $email Email
 * @property float|null $soluong Số lượng bồi thường
 * @property string|null $so_to Số tờ
 * @property string|null $so_thua Số thửa
 */
class HoDan extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ho_dan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cccd', 'diachi_thuongtru', 'diachi_giaitoa', 'giaitoa_id', 'vitridat_id', 'mota_vitri', 'tong_dt_thuhoi', 'dt_dat_o', 'dt_dat_nn', 'dt_dat_khac', 'giatri_bt_dat_o', 'tong_giatri_bt_dat', 'tong_dt_xaydung', 'dt_nha', 'dt_congtrinh_khac', 'dt_san', 'tong_giatri_bt_ht', 'hoso_id', 'tieuchuan_tdc', 'ghichu', 'status', 'created_by', 'updated_by', 'thanhvien', 'dienthoai', 'email', 'soluong', 'so_to', 'so_thua'], 'default', 'value' => null],
            [['ma_hs', 'ten'], 'required'],
            [['ten', 'cccd', 'diachi_thuongtru', 'diachi_giaitoa', 'mota_vitri', 'tieuchuan_tdc', 'ghichu', 'thanhvien', 'dienthoai', 'email', 'so_to', 'so_thua'], 'string'],
            [['email'], 'email'],
            [['giaitoa_id', 'vitridat_id', 'hoso_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['giaitoa_id', 'vitridat_id', 'hoso_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['tong_dt_thuhoi', 'dt_dat_o', 'dt_dat_nn', 'dt_dat_khac', 'giatri_bt_dat_o', 'tong_giatri_bt_dat', 'tong_dt_xaydung', 'dt_nha', 'dt_congtrinh_khac', 'dt_san', 'tong_giatri_bt_ht', 'soluong'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['so_to', 'so_thua'], 'string', 'max' => 255],
            [['ma_hs'], 'string', 'max' => 50],
            [['ma_hs'], 'unique'],
            [['cccd'], 'unique', 'message' => 'Số CCCD đã tồn tại trong hệ thống.'],
            [['dienthoai'], 'unique', 'message' => 'Số điện thoại đã tồn tại trong hệ thống.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ma_hs' => 'Mã hồ sơ',
            'ten' => 'Họ và tên người đại diện',
            'cccd' => 'Số CCCD',
            'diachi_thuongtru' => 'Địa chỉ thường trú',
            'diachi_giaitoa' => 'Địa chỉ giải toả',
            'giaitoa_id' => 'Loại giải toả',
            'vitridat_id' => 'Vị trí đất',
            'mota_vitri' => 'Mô tả vị trí',
            'tong_dt_thuhoi' => 'Tổng diện tích thu hồi',
            'dt_dat_o' => 'Diện tích đất ở',
            'dt_dat_nn' => 'Diện tích đất nông nghiệp',
            'dt_dat_khac' => 'Diện tích đất khác',
            'giatri_bt_dat_o' => 'Giá trị BT, HT đất ở',
            'tong_giatri_bt_dat' => 'Tổng giá trị BT, HT đất',
            'tong_dt_xaydung' => 'Tổng diện tích xây dựng',
            'dt_nha' => 'Diện tích nhà',
            'dt_congtrinh_khac' => 'Diện tích công trình khác',
            'dt_san' => 'Diện tích sàn',
            'tong_giatri_bt_ht' => 'Tổng giá trị BT, HT',
            'hoso_id' => 'Loại hồ sơ',
            'tieuchuan_tdc' => 'Tiêu chuẩn TĐC',
            'ghichu' => 'Ghi chú',
            'status' => 'Trạng thái',
            'created_at' => 'Ngày tạo',
            'created_by' => 'Người tạo',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'thanhvien' => 'Thông tin thành viên khác',
            'dienthoai' => 'Điện thoại',
            'email' => 'Email',
            'soluong' => 'Số lượng bồi thường',
            'so_to' => 'Số tờ',
            'so_thua' => 'Số thửa',
        ];
    }

    /**
     * Relation to pivot dot_hodan table records for this hộ dân
     * @return \yii\db\ActiveQuery
     */
    public function getDotHodans()
    {
        return $this->hasMany(DotHodan::class, ['hodan_id' => 'id']);
    }

    public function getDmLoaihoso()
    {
        return $this->hasOne(DmLoaihoso::class, ['id' => 'hoso_id']);
    }

    public function getDmLoaigiaitoa()
    {
        return $this->hasOne(DmLoaigiaitoa::class, ['id' => 'giaitoa_id']);
    }

    public function getDmVitridat()
    {
        return $this->hasOne(DmVitridat::class, ['id' => 'vitridat_id']);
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
