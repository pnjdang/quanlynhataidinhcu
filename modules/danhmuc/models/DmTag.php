<?php

namespace app\modules\danhmuc\models;

use Yii;
use app\modules\quanly\models\ChungcuTag;

/**
 * This is the model class for table "dm_tag".
 *
 * @property int $id
 * @property string|null $ten Tên Tag
 * @property string|null $ghi_chu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property ChungcuTag[] $chungcuTags
 */
class DmTag extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dm_tag';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten', 'ghi_chu', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'default', 'value' => null],
            [['ten', 'ghi_chu'], 'string'],
            [['status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten' => 'Tên Tag',
            'ghi_chu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[ChungcuTags]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChungcuTags()
    {
        return $this->hasMany(ChungcuTag::class, ['tag_id' => 'id']);
    }

}
