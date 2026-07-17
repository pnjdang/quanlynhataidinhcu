<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\ResettlementProcess;
use app\modules\danhmuc\models\DmDuanDacbiet;
use app\modules\danhmuc\models\DmHinhthucbotri;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTiendobotri;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\danhmuc\models\DmTrangthaisudung;
use app\modules\auth\models\AuthUser;
use Yii;

/**
 * This is the model class for table "can_ho".
 *
 * @property int $id
 * @property int|null $chungcu_id Chung cư
 * @property string|null $sohieu_can Số phòng/mã căn hộ
 * @property string|null $tang Số tầng
 * @property float|null $dientich Diện tích căn hộ (m²)
 * @property int|null $sophong_ngu Số phòng ngủ
 * @property int|null $trangthaisudung_id Hình thức bố trí
 * @property int|null $trangthaiphaply_id Trạng thái pháp lý
 * @property float|null $giatri_hd Giá trị hợp đồng
 * @property int|null $nguoidan_id Người dân được bố trí
 * @property string|null $hinhanh Ảnh thực tế căn hộ
 * @property string|null $ghichu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 * @property int|null $tinhtrangvatly_id Tình trạng căn hộ
 * @property string|null $khoi Block/ Khối
 * @property string|null $ngay_tiepnhan Ngày đơn vị đang quản lý tiếp nhận
 * @property string|null $ngay_bangiao Ngày bàn giao cho người dân
 * @property string|null $dv_quanly Đơn vị hiện đang quản lý
 * @property string|null $quyetdinh Quyết định bố trí tái định cư
 * @property string|null $geom
 * @property string|null $dv_bangiao Đơn vị bàn giao
 * @property string|null $ma_dinhdanh Mã định danh
 * @property string|null $dai Chiều dài
 * @property string|null $rong Chiều rộng
 * @property float|null $d_sotien_thu Số tiền đã thu
 * @property float|null $d_sotien_conlai Số tiền còn lại
 * @property bool|null $trangthai_capgiay Cấp giấy CNQSDĐ (Đã cấp/ Chưa cấp)
 * @property bool|null $trangthai_noptien Nộp tiền (Chưa nộp/ Đã nộp)
 * @property string|null $phap_ly_giao_quan_ly Pháp lý giao quản lý
 * @property string|null $don_vi_duoc_giao_quan_ly Đơn vị được giao quản lý
 * @property string|null $thoi_han_su_dung Thời hạn sử dụng
 * @property int|null $tiendo_id Tiến độ bố trí
 * @property bool|null $trangthai_loai Đấu giá/ Nhà ở xã hội
 * @property bool|null $trangthai_dacbiet Căn hộ thuộc dự án đặc biệt
 * @property bool|null $trangthai_boctham Bốc thăm
 * @property int|null $dacbiet_id Dự án đặc biệt (dm_duan_dacbiet)
 *
 * @property ChungCu $chungcu
 * @property HoDan $nguoidan
 * @property ResettlementProcess[] $resettlementProcesses
 * @property DmTiendobotri $tiendo
 * @property DmTinhtrangVatly $tinhtrangvatly
 * @property DmPhaply $trangthaiphaply
 * @property DmTrangthaisudung $trangthaisudung
 * @property DmDuanDacbiet $duanDacbiet
 */
class CanHo extends \app\modules\base\BaseModel
{

    public $file_attach;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'can_ho';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file_attach'], 'safe'],
            [['chungcu_id'], 'required', 'when' => function($model) { return $model->isNewRecord; }, 'message' => 'Vui lòng chọn Chung cư.'],
            [['sohieu_can'], 'required'],
            [['chungcu_id', 'sohieu_can', 'tang', 'dientich', 'sophong_ngu', 'trangthaisudung_id','hinhthucbotri_id','trangthaiphaply_id', 'giatri_hd', 'nguoidan_id', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'tinhtrangvatly_id', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dv_bangiao', 'ma_dinhdanh', 'dai', 'rong', 'd_sotien_thu', 'd_sotien_conlai', 'trangthai_capgiay', 'trangthai_noptien', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'thoi_han_su_dung', 'tiendo_id', 'trangthai_loai', 'trangthai_dacbiet', 'dacbiet_id','trangthai_boctham'], 'default', 'value' => null],
            [['chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'hinhthucbotri_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'tiendo_id', 'dacbiet_id'], 'default', 'value' => null],
            [['chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'hinhthucbotri_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'tiendo_id', 'dacbiet_id'], 'integer'],
            [['dientich', 'giatri_hd', 'd_sotien_thu', 'd_sotien_conlai'], 'number'],
            [['hinhanh', 'ghichu', 'geom', 'dv_bangiao'], 'string'],
            [['created_at', 'updated_at', 'ngay_tiepnhan', 'ngay_bangiao'], 'safe'],
            [['trangthai_capgiay', 'trangthai_noptien', 'trangthai_loai', 'trangthai_dacbiet','trangthai_boctham'], 'boolean'],
            [['sohieu_can', 'tang', 'khoi', 'dv_quanly', 'quyetdinh', 'ma_dinhdanh', 'dai', 'rong', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'thoi_han_su_dung'], 'string', 'max' => 255],
            [['chungcu_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChungCu::class, 'targetAttribute' => ['chungcu_id' => 'id']],
            [['trangthaiphaply_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmPhaply::class, 'targetAttribute' => ['trangthaiphaply_id' => 'id']],
            [['tiendo_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTiendobotri::class, 'targetAttribute' => ['tiendo_id' => 'id']],
            [['tinhtrangvatly_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTinhtrangVatly::class, 'targetAttribute' => ['tinhtrangvatly_id' => 'id']],
            [['trangthaisudung_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTrangthaisudung::class, 'targetAttribute' => ['trangthaisudung_id' => 'id']],
            [['hinhthucbotri_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmHinhthucbotri::class, 'targetAttribute' => ['hinhthucbotri_id' => 'id']],
            [['nguoidan_id'], 'exist', 'skipOnError' => true, 'targetClass' => HoDan::class, 'targetAttribute' => ['nguoidan_id' => 'id']],
            [['dacbiet_id'], 'exist', 'skipOnError' => true, 'skipOnEmpty' => true, 'targetClass' => DmDuanDacbiet::class, 'targetAttribute' => ['dacbiet_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'chungcu_id' => 'Chung cư',
            'sohieu_can' => 'Mã căn',
            'tang' => 'Tầng',
            'dientich' => 'Diện tích (m²)',
            'sophong_ngu' => 'Số phòng ngủ',
            'trangthaisudung_id' => 'Trạng thái sử dụng',
            'trangthaiphaply_id' => 'Trạng thái pháp lý',
            'giatri_hd' => 'Giá trị HĐ',
            'nguoidan_id' => 'Người dân được bố trí',
            'hinhanh' => 'Ảnh thực tế căn hộ',
            'ghichu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'tinhtrangvatly_id' => 'Tình trạng căn hộ',
            'khoi' => 'Khối',
            'ngay_tiepnhan' => 'Ngày đơn vị đang quản lý tiếp nhận',
            'ngay_bangiao' => 'Ngày bàn giao cho người dân',
            'dv_quanly' => 'Đơn vị hiện đang quản lý',
            'quyetdinh' => 'Quyết định bố trí tái định cư',
            'geom' => 'Geom',
            'dv_bangiao' => 'Đơn vị bàn giao',
            'ma_dinhdanh' => 'Mã định danh',
            'dai' => 'Chiều dài',
            'rong' => 'Chiều rộng',
            'd_sotien_thu' => 'Đã thu',
            'd_sotien_conlai' => 'Còn lại',
            'trangthai_capgiay' => 'Cấp giấy CNQSDĐ (Đã cấp/ Chưa cấp)',
            'trangthai_noptien' => 'Nộp tiền (Chưa nộp/ Đã nộp)',
            'phap_ly_giao_quan_ly' => 'Pháp lý giao quản lý',
            'don_vi_duoc_giao_quan_ly' => 'Đơn vị được giao quản lý',
            'thoi_han_su_dung' => 'Thời hạn sử dụng',
            'tiendo_id' => 'Tiến độ bố trí',
            'trangthai_loai' => 'Hình thức HĐ',
            'hinhthucbotri_id' => 'Hình thức bố trí',
            'trangthai_dacbiet' => 'Trường hợp đặc biệt',
            'trangthai_boctham' => 'Tình trạng bốc thăm',
            'dacbiet_id' => 'Dự án đặc thù',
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
            if (!$this->trangthai_dacbiet) {
                $this->dacbiet_id = null;
            }
            return true;
        }
        return false;
    }

    /**
     * Gets query for [[Chungcu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChungcu()
    {
        return $this->hasOne(ChungCu::class, ['id' => 'chungcu_id']);
    }

    /**
     * Gets query for [[Nguoidan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNguoidan()
    {
        return $this->hasOne(HoDan::class, ['id' => 'nguoidan_id']);
    }

    /**
     * Gets query for [[ResettlementProcesses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResettlementProcesses()
    {
        return $this->hasMany(ResettlementProcess::class, ['canho_id' => 'id']);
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
     * Gets query for [[Tinhtrangvatly]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTinhtrangvatly()
    {
        return $this->hasOne(DmTinhtrangVatly::class, ['id' => 'tinhtrangvatly_id']);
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
     * Gets query for [[Hinhthucbotri]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHinhthucbotri()
    {
        return $this->hasOne(DmHinhthucbotri::class, ['id' => 'hinhthucbotri_id']);
    }

    /**
     * Gets query for [[DuanDacbiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuanDacbiet()
    {
        return $this->hasOne(DmDuanDacbiet::class, ['id' => 'dacbiet_id']);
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
