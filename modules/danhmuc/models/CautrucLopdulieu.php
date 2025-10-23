<?php

namespace app\modules\danhmuc\models;

use Yii;

/**
 * This is the model class for table "cautruc_lopdulieu".
 *
 * @property int $id
 * @property string|null $name
 * @property int|null $type_id
 * @property string|null $description
 * @property int|null $status
 * @property string|null $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class CautrucLopdulieu extends \app\modules\base\BaseModel
{

    public $return_column;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cautruc_lopdulieu';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'type_id', 'description', 'status', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['type_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['type_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at', 'return_column'], 'safe'],
            [['name', 'description', 'lop_du_lieu'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Tên thuộc tính',
            'type_id' => 'Hiển thị',
            'lop_du_lieu' => 'Lớp dữ liệu',
            'description' => 'Mô tả',
            'status' => 'Status',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    public function getType()
    {
        return $this->hasOne(Type::class, ['id' => 'type_id']);
    }
}
