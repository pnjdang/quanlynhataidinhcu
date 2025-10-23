<?php

namespace app\modules\danhmuc\models;

use Yii;

/**
 * This is the model class for table "kieudulieu_danhsach".
 *
 * @property int $id
 * @property string|null $ten_kieu
 * @property string|null $loai_kieu
 * @property string|null $gia_tri
 * @property string|null $mo_ta
 * @property bool|null $flg_public
 * @property bool|null $flg_select_all
 * @property int|null $status
 * @property string|null $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class KieudulieuDanhsach extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kieudulieu_danhsach';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten_kieu', 'loai_kieu', 'mo_ta'], 'required'],
            [['ten_kieu', 'gia_tri', 'flg_public', 'flg_select_all', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['gia_tri'], 'string'],
            [['flg_public', 'flg_select_all'], 'boolean'],
            [['created_at', 'updated_at'], 'safe'],
            [['created_by', 'updated_by'], 'default', 'value' => null],
            [['created_by', 'updated_by', 'status'], 'integer'],
            [['ten_kieu', 'mo_ta', 'loai_kieu'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten_kieu' => 'Tên kiểu dữ liệu',
            'loai_kieu' => 'Loại kiểu dữ liệu',
            'gia_tri' => 'Giá trị',
            'mo_ta' => 'Mô tả',
            'flg_public' => 'Cho phép dữ liệu công khai',
            'flg_select_all' => 'Cho phép chọn nhiều giá trị',
            'status' => 'Status',
            'created_at' => 'Ngày tạo',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

}
