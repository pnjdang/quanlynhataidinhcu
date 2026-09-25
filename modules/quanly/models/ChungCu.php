<?php

namespace app\modules\quanly\models;

use app\modules\danhmuc\models\DmNguonvon;
use app\modules\commons\models\Phuongxa;
use app\modules\auth\models\AuthUser;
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
 * @property string|null $block Khối
 * @property string|null $so_nha Số nhà
 * @property string|null $ten_duong Tên đường
 * @property string|null $ten_px_cu Tên phường/xã cũ
 * @property string|null $ten_qh_cu Tên quận/huyện cũ
 * @property string|null $ten_tp_cu Tên thành phố cũ
 * @property float|null $botri Số đã bố trí
 * @property float|null $sl_trong Số lượng căn hộ TĐC còn trống
 * @property string|null $ma_dinhdanh Mã định danh
 * @property float|null $tong_qm Tổng quy mô căn hộ
 * @property float|null $tong_tdc Tổng số lượng căn hộ phụ vụ TĐC
 * @property float|null $sl_qd Số lượng căn hộ đã ban hành quyết định bố trí TĐC
 * @property float|null $sl_chua_qd Số lượng căn hộ chưa ban hành quyết định bố trí TĐC
 * @property int|null $nguonvon_id Nguồn vốn
 *
 * @property CanHo[] $canHos
 * @property DuAn $duan
 * @property Phuongxa $phuongxa
 * @property DmNguonvon $nguonvon
 */
class ChungCu extends \app\modules\base\BaseModel
{
    public $file_attach;
    public $tienich_list = [];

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
        return 'chung_cu';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten_chungcu', 'diachi', 'phuongxa_id', 'duan_id', 'donvi_quanly', 'tongso_can', 'sotang', 'nam_bangiao', 'tienich', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'lat', 'long', 'geom_geojson', 'diachi_full', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'botri', 'sl_trong', 'ma_dinhdanh', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd', 'nguonvon_id'], 'default', 'value' => null],
            [['phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by', 'nguonvon_id'], 'default', 'value' => null],
            [['phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by', 'nguonvon_id'], 'integer'],
            [['tienich', 'hinhanh', 'ghichu', 'geom_geojson', 'diachi_full', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'ma_dinhdanh'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['duan_id'], 'required', 'when' => function($model) { return $model->isNewRecord; }, 'message' => 'Vui lòng chọn Dự án.'],
            [['ma_dinhdanh'], 'required'],
            [['ma_dinhdanh'], 'unique', 'message' => 'Mã định danh đã tồn tại trong hệ thống.'],
            [['lat', 'long', 'botri', 'sl_trong', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd'], 'number'],
            [['ten_chungcu', 'diachi', 'donvi_quanly'], 'string', 'max' => 255],
            [['file_attach'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxFiles' => 20],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuAn::class, 'targetAttribute' => ['duan_id' => 'id']],
            [['phuongxa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Phuongxa::class, 'targetAttribute' => ['phuongxa_id' => 'id']],
            [['nguonvon_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmNguonvon::class, 'targetAttribute' => ['nguonvon_id' => 'id']],
            [['tienich_list'], 'safe'],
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
            'duan_id' => 'Khu TĐC',
            'donvi_quanly' => 'Cơ quan, đơn vị đang quản lý vận hành',
            'tongso_can' => 'Tổng số lượng căn hộ trong chung cư',
            'sotang' => 'Số tầng',
            'nam_bangiao' => 'Năm hoàn thành/bàn giao đưa vào sử dụng',
            'tienich' => 'Tiện ích nội khu (nhấn Enter hoặc dấu phẩy để thêm)',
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
            'block' => 'Khối',
            'so_nha' => 'Số nhà',
            'ten_duong' => 'Tên đường',
            'ten_px_cu' => 'Tên phường/xã cũ',
            'ten_qh_cu' => 'Tên quận/huyện cũ',
            'ten_tp_cu' => 'Tên thành phố cũ',
            'botri' => 'Số đã bố trí',
            'sl_trong' => 'Số lượng căn hộ TĐC còn trống',
            'ma_dinhdanh' => 'Mã định danh',
            'tong_qm' => 'Tổng quy mô căn hộ',
            'tong_tdc' => 'Tổng số lượng căn hộ phục vụ TĐC',
            'sl_qd' => 'Số lượng căn hộ đã ban hành quyết định bố trí TĐC',
            'sl_chua_qd' => 'Số lượng căn hộ chưa ban hành quyết định bố trí TĐC',
            'nguonvon_id' => 'Nguồn vốn',
            'file_attach' => 'Hình ảnh đính kèm',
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

    /**
     * Gets query for [[Nguonvon]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNguonvon()
    {
        return $this->hasOne(DmNguonvon::class, ['id' => 'nguonvon_id']);
    }

    public function getTongSoCanHoThucTe()
    {
        return $this->getCanHos()->where(['status' => 1])->count();
    }

    public function getSoCanHoConTrongThucTe()
    {
        return $this->getCanHos()->where(['status' => 1, 'tiendo_id' => [1, 4]])->count();
    }

    public function getSoCanHoChuaBocTham()
    {
        return $this->getCanHos()->where(['status' => 1, 'trangthai_boctham' => false])->count();
    }

    public function getSoCanHoChuaCoQd()
    {
        return $this->getCanHos()->where(['status' => 1])->andWhere(['or', ['!=', 'tiendo_id', 3], ['tiendo_id' => null]])->count();
    }

    /**
     * Load tienich_list khi update
     */
    public function afterFind()
    {
        parent::afterFind();
        
        if ($this->tienich) {
            $this->tienich_list = array_map('trim', explode(',', $this->tienich));
        }
    }

    /**
     * Ghi lại chuỗi tiện ích trước khi save
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (is_array($this->tienich_list) && !empty($this->tienich_list)) {
                $this->tienich = implode(', ', $this->tienich_list);
            } else {
                $this->tienich = null;
            }
            return true;
        }
        return false;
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