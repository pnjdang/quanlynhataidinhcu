<?php

namespace app\modules\quanly\models;

use yii\db\ActiveRecord;

/**
 * Model cấu hình hệ thống động (bảng sys_config).
 *
 * @property int $id
 * @property string $config_key
 * @property string $group_code
 * @property string $label
 * @property string|null $description
 * @property string $value_type
 * @property string|null $config_value
 * @property int|null $updated_by
 * @property string|null $updated_at
 */
class SysConfig extends ActiveRecord
{
    public static function tableName()
    {
        return 'sys_config';
    }

    public function rules()
    {
        return [
            [['config_key', 'label'], 'required'],
            [['config_key'], 'string', 'max' => 100],
            [['group_code'], 'string', 'max' => 50],
            [['value_type'], 'string', 'max' => 30],
            [['label'], 'string', 'max' => 255],
            [['description', 'config_value'], 'string'],
            [['updated_by'], 'integer'],
            [['updated_at'], 'safe'],
            [['config_key'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'config_key' => 'Khóa cấu hình',
            'group_code' => 'Nhóm cấu hình',
            'label' => 'Tên cấu hình',
            'description' => 'Mô tả',
            'value_type' => 'Kiểu dữ liệu',
            'config_value' => 'Giá trị',
            'updated_by' => 'Người cập nhật',
            'updated_at' => 'Thời gian cập nhật',
        ];
    }
}
