<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use app\modules\danhmuc\models\DmTiendoDtc;
use app\modules\danhmuc\models\DmChudautu;
use app\modules\auth\models\AuthUser;
use Yii;

/**
 * This is the model class for table "duan_dtc".
 *
 * @property int $id
 * @property string|null $ten Tên dự án đầu tư công
 * @property string|null $ma Mã dự án
 * @property string|null $chudautu Chủ đầu tư (Text cũ)
 * @property int|null $chudautu_id Chủ đầu tư (Khóa ngoại)
 * @property string|null $diachi Địa chỉ dự án
 * @property int|null $soho_anhhuong Tổng số trường hợp bị ảnh hưởng
 * @property int|null $nhucau_canho Số căn hộ TĐC dự kiến cần
 * @property int|null $nhucau_nendat Số nền đất TĐC dự kiến cần
 * @property bool|null $trong_diem Dự án trọng điểm/ cấp bách
 * @property bool|null $truonghop_dacbiet Trường hợp đặc biệt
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
 * @property string|null $nguonvon_dautu Nguồn vốn đầu tư
 * @property string|null $geom_geojson
 * @property string|null $diachi_full Địa chỉ
 * @property string|null $geom
 *
 * @property DotDangky[] $dotDangkies
 * @property DmTrangthaiDa $dmTrangthaiDa
 * @property Phuongxa $phuongxa
 */
class DuanDtc extends \app\modules\base\BaseModel
{

    public $file_tailieu;

    // phuongxa_ids / tiendo_ids được load lazy qua getter (tránh 4 query mỗi bản ghi trong afterFind)
    private $_phuongxa_ids;
    private $_phuongxa_ids_loaded = false;
    private $_tiendo_ids;
    private $_tiendo_ids_loaded = false;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'duan_dtc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten', 'ma', 'chudautu', 'diachi', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trong_diem','theotuyen', 'truonghop_dacbiet', 'tien_do', 'so_qd_phaply', 'ngay_khoicong', 'ngay_hoanthanh', 'tyle_hoanthanh', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'lat', 'long','nguonvon_dautu', 'geom_geojson', 'diachi_full', 'diadiem_phanbo', 'geom'], 'default', 'value' => null],
            [['ten', 'ma', 'chudautu', 'diachi', 'tien_do', 'so_qd_phaply', 'hinhanh', 'ghichu', 'geom_geojson', 'diachi_full','diadiem_phanbo', 'geom', 'nguonvon_dautu'], 'string'],
            [['soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by', 'chudautu_id'], 'default', 'value' => null],
            [['soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by', 'chudautu_id'], 'integer'],
            [['trong_diem','theotuyen', 'truonghop_dacbiet'], 'boolean'],
            [['ngay_khoicong', 'ngay_hoanthanh', 'created_at', 'updated_at', 'phuongxa_ids', 'tiendo_ids'], 'safe'],
            [['ten', 'ma', 'phuongxa_ids', 'tiendo_ids', 'soho_anhhuong', 'lat', 'long'], 'required'],
            [['lat', 'long'], 'number'],
            [['file_tailieu'], 'file', 'skipOnEmpty' => true, 'maxFiles' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten' => 'Tên dự án có nhu cầu tái định cư',
            'ma' => 'Mã dự án',
            'chudautu' => 'Chủ đầu tư',
            'chudautu_id' => 'Chủ đầu tư (danh mục)',
            'phuongxa_ids' => 'Phường/Xã',
            'diachi' => 'Địa chỉ dự án',
            'soho_anhhuong' => 'Tổng số trường hợp bị ảnh hưởng',
            'nhucau_canho' => 'Số căn hộ TĐC dự kiến cần',
            'nhucau_nendat' => 'Số nền đất TĐC dự kiến cần',
            'trong_diem' => 'Dự án trọng điểm/ cấp bách',
            'theotuyen' => 'Dự án theo tuyến',
            'truonghop_dacbiet' => 'Trường hợp đặc biệt',
            'tiendo_ids' => 'Tiến độ dự án',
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
            'file_tailieu' => 'Đính kèm pháp lý',
            'diadiem_phanbo' => 'Địa điểm phân bổ',
            'nguonvon_dautu' => 'Nguồn vốn đầu tư',

        ];
    }

    /**
     * Gets query for [[DotDangkies]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDotDangkies()
    {
        return $this->hasMany(DotDangky::class, ['duan_id' => 'id']);
    }

    /**
     * Gets query for [[DuandtcTiendos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuandtcTiendos()
    {
        return $this->hasMany(DuandtcTiendo::class, ['duandtc_id' => 'id']);
    }

    /**
     * Gets query for [[DmChudautu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDmChudautu()
    {
        return $this->hasOne(DmChudautu::class, ['id' => 'chudautu_id']);
    }

    /**
     * Gets query for [[DuantdcPxs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuantdcPxs()
    {
        return $this->hasMany(DuantdcPx::class, ['duan_id' => 'id']);
    }

    /**
     * Gets query for [[Phuongxas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhuongxas()
    {
        return $this->hasMany(Phuongxa::class, ['id' => 'phuongxa_id'])->viaTable('duantdc_px', ['duan_id' => 'id']);
    }

    /**
     * Gets query for [[Tiendos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTiendos()
    {
        return $this->hasMany(DmTiendoDtc::class, ['id' => 'tiendo_id'])->viaTable('duandtc_tiendo', ['duandtc_id' => 'id']);
    }

    public function getPhuongxa_ids()
    {
        if (!$this->_phuongxa_ids_loaded) {
            $this->_phuongxa_ids = $this->isNewRecord ? null : $this->getPhuongxas()->select('id')->column();
            $this->_phuongxa_ids_loaded = true;
        }
        return $this->_phuongxa_ids;
    }

    public function setPhuongxa_ids($value)
    {
        $this->_phuongxa_ids = $value;
        $this->_phuongxa_ids_loaded = true;
    }

    public function getTiendo_ids()
    {
        if (!$this->_tiendo_ids_loaded) {
            $this->_tiendo_ids = $this->isNewRecord ? null : $this->getTiendos()->select('id')->column();
            $this->_tiendo_ids_loaded = true;
        }
        return $this->_tiendo_ids;
    }

    public function setTiendo_ids($value)
    {
        $this->_tiendo_ids = $value;
        $this->_tiendo_ids_loaded = true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ((int)$this->status === 0) {
            return;
        }

        // Đọc trước khi deleteAll để getter lazy không load ra danh sách rỗng
        $phuongxaIds = $this->phuongxa_ids;
        $tiendoIds = $this->tiendo_ids;

        DuantdcPx::deleteAll(['duan_id' => $this->id]);

        if (!empty($phuongxaIds)) {
            foreach ($phuongxaIds as $phuongxa_id) {
                $duanPx = new DuantdcPx();
                $duanPx->duan_id = $this->id;
                $duanPx->phuongxa_id = $phuongxa_id;
                $duanPx->save();
            }
        }
        
        DuandtcTiendo::deleteAll(['duandtc_id' => $this->id]);
        
        if (!empty($tiendoIds)) {
            foreach ($tiendoIds as $tiendo_id) {
                $tiendo = new DuandtcTiendo();
                $tiendo->duandtc_id = $this->id;
                $tiendo->tiendo_id = $tiendo_id;
                $tiendo->save();
            }
        }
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
