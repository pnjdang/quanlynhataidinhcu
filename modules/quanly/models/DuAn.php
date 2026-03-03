<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use app\modules\danhmuc\models\DmTrangthaiDa;
use Yii;

/**
 * This is the model class for table "du_an".
 *
 * @property int $id
 * @property string|null $ten Tên dự án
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
 * @property string|null $hinhanh Ảnh thực tế chung cư
 * @property string|null $ghichu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 * @property string|null $geom
 * @property float|null $lat
 * @property float|null $long
 * @property string|null $geom_geojson
 * @property string|null $diachi_full Địa chỉ
 *
 * @property DmTrangthaiDa $dmTrangthaiDa
 * @property Phuongxa $phuongxa
 */
class DuAn extends \app\modules\base\BaseModel
{
    public $count_canho;
    public $count_nendat;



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
            [['ten', 'ma', 'chudautu', 'phuongxa_id', 'diachi', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trong_diem', 'trangthai_id', 'tien_do', 'so_qd_phaply', 'ngay_khoicong', 'ngay_hoanthanh', 'tyle_hoanthanh', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'geom', 'lat', 'long', 'geom_geojson', 'diachi_full'], 'default', 'value' => null],
            [['phuongxa_id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trangthai_id', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['phuongxa_id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trangthai_id', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by'], 'integer'],
            [['diachi', 'tien_do', 'hinhanh', 'ghichu', 'geom', 'geom_geojson', 'diachi_full'], 'string'],
            [['trong_diem'], 'boolean'],
            [['ngay_khoicong', 'ngay_hoanthanh', 'created_at', 'updated_at'], 'safe'],
            [['lat', 'long'], 'number'],
            [['ten', 'ma', 'chudautu', 'so_qd_phaply'], 'string', 'max' => 255],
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
            'ten' => 'Tên dự án',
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
            'hinhanh' => 'Ảnh thực tế chung cư',
            'ghichu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'geom' => 'Geom',
            'lat' => 'Lat',
            'long' => 'Long',
            'geom_geojson' => 'Geom Geojson',
            'diachi_full' => 'Địa chỉ',
        ];
    }

    /**
     * Gets query for [[DmTrangthaiDa]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDmTrangthaiDa()
    {
        return $this->hasOne(DmTrangthaiDa::class, ['id' => 'trangthai_id']);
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
