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
        return 'dm_phuongxa';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'integer'],
            [['ten_phuong', 'ma_phuong'], 'string', 'max' => 255],
            [['ma_quan'], 'string', 'max' => 10],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ma_phuong' => 'Mã phường',
            'ten_phuong' => 'Tên phường',
            'ma_quan' => 'Quận huyện',
            'status' => 'Status',
        ];
    }
    
    /**
     * Gets query for [[SysGlobal]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuan()
    {
        return $this->hasOne(DmQuanhuyen::class, ['id' => 'ma_quan']);
    }
}
