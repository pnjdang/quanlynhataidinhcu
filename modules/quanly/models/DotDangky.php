<?php

namespace app\modules\quanly\models;

use Yii;

/**
 * This is the model class for table "dot_dangky".
 *
 * @property int $id
 * @property string|null $ten Tên đợt
 * @property string|null $thoihan Thời hạn người dân đăng ký
 * @property int|null $duan_id Dự án
 * @property string|null $ghichu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 *
 * @property DuanDtc $duanDtc
 * @property-read int $canho_phucvu Số căn hộ trong đợt (dot_canho) có tiendo_id = 1 trên can_ho
 * @property-read int $nendat_phucvu Số nền đất trong đợt (dot_nendat) có tiendo_id = 1 trên nen_dat
 */
class DotDangky extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */

    public $tai_lieu;

    public static function tableName()
    {
        return 'dot_dangky';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten', 'thoihan', 'duan_id', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'filter_lat', 'filter_lng', 'filter_radius', 'nhucau_canho', 'nhucau_nendat'], 'default', 'value' => null],
            [['thoihan', 'created_at', 'updated_at', 'tai_lieu'], 'safe'],
            [['duan_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['duan_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['nhucau_canho', 'nhucau_nendat'], 'number'],
            [['ten', 'ghichu'], 'string', 'max' => 255],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['duan_id' => 'id']],
            [['ghichu'], 'string'],
            [['filter_lat', 'filter_lng', 'filter_radius'], 'number'],
            [['ten'], 'string', 'max' => 255],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['duan_id' => 'id']],
            [['duan_id'], 'validateDuanHopLe'],
        ];
    }

    public function validateDuanHopLe($attribute, $params)
    {
        if (!$this->hasErrors() && $this->isNewRecord) {
            $latestDot = self::find()
                ->where(['duan_id' => $this->$attribute, 'status' => 1])
                ->orderBy(['id' => SORT_DESC])
                ->one();
            
            if ($latestDot) {
                $totalCanHo = (new \yii\db\Query())
                    ->from('dot_canho')
                    ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
                    ->where(['dot_canho.dot_id' => $latestDot->id, 'dot_canho.status' => 1, 'can_ho.status' => 1])
                    ->count('DISTINCT can_ho.id');
                $totalNenDat = (new \yii\db\Query())
                    ->from('dot_nendat')
                    ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
                    ->where(['dot_nendat.dot_id' => $latestDot->id, 'dot_nendat.status' => 1, 'nen_dat.status' => 1])
                    ->count('DISTINCT nen_dat.id');

                if ($totalCanHo == 0 && $totalNenDat == 0) {
                    $this->addError($attribute, 'Không thể tạo đợt mới. Đợt trước chưa có căn hộ hoặc nền đất nào được chọn.');
                    return;
                }

                $countCanHoTrong = (new \yii\db\Query())
                    ->from('dot_canho')
                    ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
                    ->where([
                        'dot_canho.dot_id' => $latestDot->id,
                        'dot_canho.status' => 1,
                        'can_ho.tiendo_id' => 1,
                        'can_ho.status' => 1
                    ])
                    ->count('DISTINCT can_ho.id');

                $countNenDatTrong = (new \yii\db\Query())
                    ->from('dot_nendat')
                    ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
                    ->where([
                        'dot_nendat.dot_id' => $latestDot->id,
                        'dot_nendat.status' => 1,
                        'nen_dat.tiendo_id' => 1,
                        'nen_dat.status' => 1
                    ])
                    ->count('DISTINCT nen_dat.id');

                if ($countCanHoTrong > 0 || $countNenDatTrong > 0) {
                    $this->addError($attribute, 'Không thể tạo đợt mới. Đợt trước vẫn còn căn hộ hoặc nền đất trống chưa được bố trí.');
                }
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten' => 'Tên đợt',
            'thoihan' => 'Thời hạn người dân đăng ký',
            'duan_id' => 'Dự án',
            'tai_lieu' => 'Tài liệu đính kèm',
            'ghichu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'filter_lat' => 'Vĩ độ lọc',
            'filter_lng' => 'Kinh độ lọc',
            'filter_radius' => 'Bán kính lọc',
            'nhucau_canho' => 'Nhu cầu căn hộ dự kiến',
            'nhucau_nendat' => 'Nhu cầu nền đất dự kiến',
        ];
    }

    /**
     * Gets query for [[Duan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuanDtc()
    {
        return $this->hasOne(DuanDtc::class, ['id' => 'duan_id']);
    }

    /**
     * Đếm căn hộ phục vụ TĐC: các bản ghi dot_canho của đợt này mà căn hộ có tiendo_id = 1.
     */
    public function getCanho_phucvu()
    {
        return (int) (new \yii\db\Query())
            ->from('dot_canho')
            ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
            ->where([
                'dot_canho.dot_id' => $this->id,
                'dot_canho.status' => 1,
                'can_ho.tiendo_id' => 1,
                'can_ho.status' => 1,
            ])
            ->count('DISTINCT can_ho.id');
    }

    /**
     * Đếm nền đất phục vụ TĐC: các bản ghi dot_nendat của đợt này mà nền có tiendo_id = 1.
     */
    public function getNendat_phucvu()
    {
        return (int) (new \yii\db\Query())
            ->from('dot_nendat')
            ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
            ->where([
                'dot_nendat.dot_id' => $this->id,
                'dot_nendat.status' => 1,
                'nen_dat.tiendo_id' => 1,
                'nen_dat.status' => 1,
            ])
            ->count('DISTINCT nen_dat.id');
    }

}
