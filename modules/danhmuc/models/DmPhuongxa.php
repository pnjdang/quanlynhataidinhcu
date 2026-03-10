<?php

namespace app\modules\danhmuc\models;

use app\modules\base\BaseModel;
use Yii;

/**
 * This is the model class for table "dm_phuongxa".
 *
 * @property int $id
 * @property string|null $ten Tên
 * @property string|null $ma_phuong Mã
 * @property string|null $ma_quan
 * @property string|null $status
 *
 */
class DmPhuongxa extends BaseModel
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
            [['ten'], 'string', 'max' => 255],
            [['tinh', 'alias', 'loai'], 'string', 'max' => 255],
            [['ma', 'dan_so', 'dien_tich'], 'number'],
            [['geojson', 'geom'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ma' => 'Mã phường',
            'ten' => 'Tên phường',
            'tinh' => 'Tỉnh / Thành phố',
            'dan_so' => 'Dân số',
            'dien_tich' => 'Diện tích',
            'loai' => 'Loại',
        ];
    }
}
