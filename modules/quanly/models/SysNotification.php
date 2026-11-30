<?php

namespace app\modules\quanly\models;

use yii\db\ActiveRecord;

/**
 * Model lưu thông báo của người dùng trên hệ thống (sys_notification).
 *
 * @property int $id
 * @property int $user_id
 * @property string $notif_type
 * @property string|null $module
 * @property string $title
 * @property string|null $message
 * @property string|null $link_url
 * @property string|null $icon
 * @property string|null $ref_table
 * @property int|null $ref_id
 * @property string|null $dedupe_key
 * @property bool $is_read
 * @property string|null $read_at
 * @property string $created_at
 */
class SysNotification extends ActiveRecord
{
    public static function tableName()
    {
        return 'sys_notification';
    }

    public function rules()
    {
        return [
            [['user_id', 'notif_type', 'title'], 'required'],
            [['user_id', 'ref_id'], 'integer'],
            [['message'], 'string'],
            [['is_read'], 'boolean'],
            [['read_at', 'created_at'], 'safe'],
            [['notif_type'], 'string', 'max' => 80],
            [['module', 'icon'], 'string', 'max' => 60],
            [['ref_table'], 'string', 'max' => 80],
            [['dedupe_key'], 'string', 'max' => 120],
            [['title'], 'string', 'max' => 255],
            [['link_url'], 'string', 'max' => 500],
        ];
    }

    /**
     * Hiển thị thời gian tương đối tiếng Việt (Vừa xong, X phút trước...).
     */
    public function getTimeAgo()
    {
        if (empty($this->created_at)) {
            return '';
        }
        $ts = strtotime($this->created_at);
        if (!$ts) {
            return $this->created_at;
        }
        $diff = time() - $ts;
        if ($diff < 60) {
            return 'Vừa xong';
        }
        if ($diff < 3600) {
            return floor($diff / 60) . ' phút trước';
        }
        if ($diff < 86400) {
            return floor($diff / 3600) . ' giờ trước';
        }
        if ($diff < 86400 * 7) {
            return floor($diff / 86400) . ' ngày trước';
        }
        return date('d/m/Y H:i', $ts);
    }
}
