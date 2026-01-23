<?php

namespace app\modules\quanly\models;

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
 *
 * @property ChungCu $chungcu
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
            [['chungcu_id', 'sohieu_can', 'tang', 'dientich', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'bienban_bangiao', 'giatri', 'nguoidan_id', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'tinhtrangvatly_id'], 'default', 'value' => null],
            [['chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id'], 'default', 'value' => null],
            [['chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id'], 'integer'],
            [['dientich', 'giatri'], 'number'],
            [['hinhanh', 'ghichu'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['sohieu_can', 'tang', 'bienban_bangiao'], 'string', 'max' => 255],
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
        ];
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

}
