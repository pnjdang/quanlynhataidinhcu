<?php

namespace app\modules\quanly\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Cấu hình nhận thông báo theo từng tài khoản (sys_user_notif_pref).
 *
 * @property int $id
 * @property int $user_id
 * @property string $notif_type
 * @property bool $enabled
 * @property string|null $updated_at
 */
class SysUserNotifPref extends ActiveRecord
{
    public static function tableName()
    {
        return 'sys_user_notif_pref';
    }

    public function rules()
    {
        return [
            [['user_id', 'notif_type'], 'required'],
            [['user_id'], 'integer'],
            [['enabled'], 'boolean'],
            [['updated_at'], 'safe'],
            [['notif_type'], 'string', 'max' => 80],
            [['user_id', 'notif_type'], 'unique', 'targetAttribute' => ['user_id', 'notif_type']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Tài khoản',
            'notif_type' => 'Loại thông báo',
            'enabled' => 'Bật thông báo',
            'updated_at' => 'Cập nhật lúc',
        ];
    }

    /**
     * Lấy map [notif_type => bool] đã lưu của user.
     */
    public static function getMapForUser($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0 || Yii::$app->db->getTableSchema(self::tableName()) === null) {
            return [];
        }
        $rows = self::find()
            ->select(['notif_type', 'enabled'])
            ->where(['user_id' => $userId])
            ->asArray()
            ->all();

        $map = [];
        foreach ($rows as $r) {
            $map[$r['notif_type']] = (bool) $r['enabled'];
        }
        return $map;
    }

    /**
     * Kiểm tra user có bật nhận loại thông báo này hay không.
     * Mặc định true nếu user chưa từng cấu hình dòng riêng.
     */
    public static function isEnabled($userId, $notifType, $default = true)
    {
        $map = self::getMapForUser($userId);
        return array_key_exists($notifType, $map) ? (bool) $map[$notifType] : (bool) $default;
    }

    /**
     * Lưu danh sách lựa chọn bật/tắt thông báo cho 1 tài khoản trong transaction.
     * Lưu tường minh true/false cho các loại thuộc quyền user; các loại ngoài quyền không được bật.
     */
    public static function saveForUser($userId, array $selectedTypes, array $allowedTypes)
    {
        $userId = (int) $userId;
        if ($userId <= 0 || Yii::$app->db->getTableSchema(self::tableName()) === null) {
            return;
        }

        $selectedLookup = array_flip(array_map('strval', $selectedTypes));
        $allowedUnique = array_values(array_unique(array_map('strval', $allowedTypes)));
        $now = date('Y-m-d H:i:s');

        $tx = Yii::$app->db->beginTransaction();
        try {
            self::deleteAll(['user_id' => $userId]);
            foreach ($allowedUnique as $type) {
                $model = new self();
                $model->user_id = $userId;
                $model->notif_type = $type;
                $model->enabled = isset($selectedLookup[$type]);
                $model->updated_at = $now;
                if (!$model->save(false)) {
                    throw new \RuntimeException('Không thể lưu cấu hình thông báo: ' . $type);
                }
            }
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }
    }
}
