<?php

namespace app\modules\commons\models;

use Yii;

/**
 * This is the model class for table "sys_files".
 *
 * @property int $id
 * @property int $object_id
 * @property string $object_type
 * @property string $group_code
 * @property string $file_name
 * @property string $file_path
 * @property string|null $file_ext
 * @property string|null $file_mime
 * @property int|null $file_size
 * @property string|null $created_at
 * @property int|null $created_by
 * @property bool|null $is_deleted
 */
class SysFiles extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sys_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file_ext', 'file_mime', 'file_size', 'created_by'], 'default', 'value' => null],
            [['is_deleted'], 'default', 'value' => 0],
            [['object_id', 'object_type', 'group_code', 'file_name', 'file_path'], 'required'],
            [['object_id', 'file_size', 'created_by'], 'default', 'value' => null],
            [['object_id', 'file_size', 'created_by'], 'integer'],
            [['created_at'], 'safe'],
            [['is_deleted'], 'boolean'],
            [['object_type', 'group_code'], 'string', 'max' => 50],
            [['file_name'], 'string', 'max' => 255],
            [['file_path'], 'string', 'max' => 500],
            [['file_ext'], 'string', 'max' => 20],
            [['file_mime'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'object_id' => 'Object ID',
            'object_type' => 'Object Type',
            'group_code' => 'Group Code',
            'file_name' => 'File Name',
            'file_path' => 'File Path',
            'file_ext' => 'File Ext',
            'file_mime' => 'File Mime',
            'file_size' => 'File Size',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'is_deleted' => 'Is Deleted',
        ];
    }

}
