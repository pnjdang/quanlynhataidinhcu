<?php

namespace app\modules\commons\models;

use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\DuantdcPx;
use Yii;

/**
 * This is the model class for table "phuongxa".
 *
 * @property int $id
 * @property string|null $geom
 * @property string|null $tinh
 * @property string|null $ten
 * @property float|null $ma
 * @property float|null $dan_so
 * @property float|null $dien_tich
 * @property string|null $alias
 * @property string|null $geojson
 * @property string|null $loai
 *
 * @property ChungCu[] $chungCus
 * @property NenDat[] $nenDats
 * @property DuantdcPx[] $duantdcPxs
 * @property DuanDtc[] $duans
 */
class Phuongxa extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'phuongxa';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['geom', 'tinh', 'ten', 'ma', 'dan_so', 'dien_tich', 'alias', 'geojson', 'loai'], 'default', 'value' => null],
            [['id'], 'required'],
            [['id'], 'default', 'value' => null],
            [['id'], 'integer'],
            [['ma', 'dan_so', 'dien_tich'], 'number'],
            [['geojson'], 'string'],
            [['geom', 'tinh', 'ten', 'alias', 'loai'], 'string', 'max' => 254],
            [['id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'geom' => 'Geom',
            'tinh' => 'Tỉnh',
            'ten' => 'Tên Phường/Xã',
            'ma' => 'Mã',
            'dan_so' => 'Dân Số',
            'dien_tich' => 'Diện tích',
            'alias' => 'Alias',
            'geojson' => 'Geojson',
            'loai' => 'Loại',
        ];
    }

    /**
     * Gets query for [[ChungCus]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChungCus()
    {
        return $this->hasMany(ChungCu::class, ['phuongxa_id' => 'id']);
    }

    /**
     * Gets query for [[NenDats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNenDats()
    {
        return $this->hasMany(NenDat::class, ['phuongxa_id' => 'id']);
    }

    /**
     * Gets query for [[DuantdcPxs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuantdcPxs()
    {
        return $this->hasMany(DuantdcPx::class, ['phuongxa_id' => 'id']);
    }

    /**
     * Gets query for [[Duans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuans()
    {
        return $this->hasMany(DuanDtc::class, ['id' => 'duan_id'])->viaTable('duantdc_px', ['phuongxa_id' => 'id']);
    }

}
