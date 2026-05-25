<?php

namespace app\modules\quanly\models;

use Yii;
use app\modules\danhmuc\models\DmTag;

/**
 * This is the model class for table "chungcu_tag".
 *
 * @property int $id
 * @property int|null $chungcu_id Chung cư
 * @property int|null $tag_id Tag
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 *
 * @property ChungCu $chungcu
 * @property DmTag $tag
 */
class ChungcuTag extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'chungcu_tag';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['chungcu_id', 'tag_id', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['chungcu_id', 'tag_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['chungcu_id', 'tag_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['chungcu_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChungCu::class, 'targetAttribute' => ['chungcu_id' => 'id']],
            [['tag_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTag::class, 'targetAttribute' => ['tag_id' => 'id']],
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
            'tag_id' => 'Tag',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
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
     * Gets query for [[Tag]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTag()
    {
        return $this->hasOne(DmTag::class, ['id' => 'tag_id']);
    }

}
