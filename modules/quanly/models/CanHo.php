<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\ResettlementProcess;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\danhmuc\models\DmTrangthaisudung;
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
 * @property int|null $trangthaisudung_id Trạng thái sử dụng
 * @property int|null $trangthaiphaply_id Trạng thái pháp lý
 * @property string|null $bienban_bangiao Biên bản bàn giao
 * @property float|null $giatri Giá trị tiền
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
 * @property string|null $ngay_tiepnhan Ngày tiếp nhận
 * @property string|null $ngay_bangiao Ngày bàn giao
 * @property string|null $dv_quanly Đơn vị đang quản lý vận hành
 * @property string|null $quyetdinh Quyết định bố trí tái định cư
 * @property string|null $geom
 * @property float|null $dai Dài
 * @property float|null $rong Rộng
 * @property string|null $dv_bangiao Đơn vị bàn giao
 * @property string|null $ma_dinhdanh Mã định danh
 * @property string|null $d_hinhthuc_hd Hình thức bố trí
 * @property float|null $d_giatri_hd Giá trị hợp đồng
 * @property float|null $d_sotien_thu Số tiền đã thu
 * @property float|null $d_sotien_conlai Số tiền còn lại
 * @property bool|null $d_bangiao Bàn giao nhà
 * @property bool|null $trangthai_tn Trạng thái (Chưa/ Đã tiếp nhận)
 * @property string|null $phap_ly_giao_quan_ly Pháp lý giao quản lý
 * @property string|null $don_vi_duoc_giao_quan_ly Đơn vị được giao quản lý
 * @property string|null $thoi_han_su_dung Thời hạn sử dụng
 *
 * @property ChungCu $chungcu
 * @property ResettlementProcess[] $resettlementProcesses
 * @property DmTinhtrangVatly $tinhtrangvatly
 * @property DmPhaply $trangthaiphaply
 * @property DmTrangthaisudung $trangthaisudung
 */
class CanHo extends \app\modules\base\BaseModel
{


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
            [['chungcu_id'], 'required'],
            [['chungcu_id', 'sohieu_can', 'tang', 'dientich', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'bienban_bangiao', 'giatri', 'nguoidan_id', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'tinhtrangvatly_id', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dai', 'rong', 'dv_bangiao', 'ma_dinhdanh'], 'default', 'value' => null],
            [['chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id'], 'default', 'value' => null],
            [['chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id'], 'integer'],
            [['dientich', 'giatri', 'dai', 'rong', 'd_giatri_hd', 'd_sotien_thu', 'd_sotien_conlai'], 'number'],
            [['hinhanh', 'ghichu', 'geom', 'dv_bangiao', 'd_hinhthuc_hd'], 'string'],
            [['d_bangiao', 'trangthai_tn'], 'boolean'],
            [['created_at', 'updated_at', 'ngay_tiepnhan', 'ngay_bangiao'], 'safe'],
            [['sohieu_can', 'tang', 'bienban_bangiao', 'khoi', 'dv_quanly', 'quyetdinh', 'ma_dinhdanh', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'thoi_han_su_dung'], 'string', 'max' => 255],
            [['chungcu_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChungCu::class, 'targetAttribute' => ['chungcu_id' => 'id']],
            [['trangthaiphaply_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmPhaply::class, 'targetAttribute' => ['trangthaiphaply_id' => 'id']],
            [['tinhtrangvatly_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTinhtrangVatly::class, 'targetAttribute' => ['tinhtrangvatly_id' => 'id']],
            [['trangthaisudung_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTrangthaisudung::class, 'targetAttribute' => ['trangthaisudung_id' => 'id']],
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
            'sohieu_can' => 'Số phòng/mã căn hộ',
            'tang' => 'Số tầng',
            'dientich' => 'Diện tích căn hộ (m²)',
            'sophong_ngu' => 'Số phòng ngủ',
            'trangthaisudung_id' => 'Trạng thái sử dụng',
            'trangthaiphaply_id' => 'Trạng thái pháp lý',
            'bienban_bangiao' => 'Biên bản bàn giao',
            'giatri' => 'Giá trị tiền',
            'nguoidan_id' => 'Người dân được bố trí',
            'hinhanh' => 'Ảnh thực tế căn hộ',
            'ghichu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'tinhtrangvatly_id' => 'Tình trạng căn hộ',
            'khoi' => 'Block/ Khối',
            'ngay_tiepnhan' => 'Ngày tiếp nhận',
            'ngay_bangiao' => 'Ngày bàn giao',
            'dv_quanly' => 'Đơn vị đang quản lý vận hành',
            'quyetdinh' => 'Quyết định bố trí tái định cư',
            'geom' => 'Geom',
            'dai' => 'Dài',
            'rong' => 'Rộng',
            'dv_bangiao' => 'Đơn vị bàn giao',
            'ma_dinhdanh' => 'Mã định danh',
            'd_hinhthuc_hd' => 'Hình thức bố trí',
            'd_giatri_hd' => 'Giá trị hợp đồng',
            'd_sotien_thu' => 'Số tiền đã thu',
            'd_sotien_conlai' => 'Số tiền còn lại',
            'd_bangiao' => 'Bàn giao nhà',
            'trangthai_tn' => 'Trạng thái (Chưa/ Đã tiếp nhận)',
            'phap_ly_giao_quan_ly' => 'Pháp lý giao quản lý',
            'don_vi_duoc_giao_quan_ly' => 'Đơn vị được giao quản lý',
            'thoi_han_su_dung' => 'Thời hạn sử dụng',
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
     * Gets query for [[Chungcu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChungcu()
    {
        return $this->hasOne(ChungCu::class, ['id' => 'chungcu_id']);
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
     * Gets query for [[Trangthaiphaply]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHodan()
    {
        return $this->hasOne(HoDan::class, ['id' => 'nguoidan_id']);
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
