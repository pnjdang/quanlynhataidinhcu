<?php

namespace app\modules\quanly\controllers;

use app\modules\quanly\models\SysNotification;
use app\modules\quanly\models\SysUserNotifPref;
use app\modules\quanly\services\NotificationService;
use app\modules\quanly\services\PermissionCatalog;
use app\modules\quanly\services\SysConfigService;
use app\modules\services\AuthService;
use Yii;
use yii\web\Controller;
use yii\web\Response;

/**
 * Controller phục vụ Chuông thông báo trên #page-header, trang Hộp thông báo và Cài đặt nhận thông báo của từng tài khoản.
 */
class ThongBaoController extends Controller
{
    public function beforeAction($action)
    {
        if (in_array($action->id, ['mark-read', 'mark-all-read'], true)) {
            $this->enableCsrfValidation = false;
        }
        if (!parent::beforeAction($action)) {
            return false;
        }
        if (Yii::$app->user->isGuest) {
            if (Yii::$app->request->isAjax || in_array($action->id, ['summary', 'mark-read', 'mark-all-read'], true)) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                Yii::$app->response->statusCode = 401;
                Yii::$app->response->data = ['success' => false, 'unread' => 0, 'items' => []];
            } else {
                Yii::$app->user->loginRequired();
            }
            return false;
        }
        return true;
    }

    /**
     * API JSON trả về số thông báo chưa đọc & tối đa 12 thông báo mới nhất cho dropdown #page-header.
     */
    public function actionSummary()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $userId = (int) Yii::$app->user->id;
        NotificationService::syncRemindersForUser($userId);

        $unread = NotificationService::getUnreadCount($userId);
        $items = [];
        foreach (NotificationService::getRecent($userId, 12) as $row) {
            $items[] = [
                'id' => (int) $row->id,
                'title' => $row->title,
                'message' => $row->message,
                'link_url' => $row->link_url,
                'icon' => $row->icon ?: 'fa fa-bell text-primary',
                'is_read' => (bool) $row->is_read,
                'time_ago' => $row->getTimeAgo(),
            ];
        }

        return [
            'success' => true,
            'unread' => $unread,
            'items' => $items,
        ];
    }

    /**
     * Đánh dấu đã đọc 1 thông báo.
     */
    public function actionMarkRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $userId = (int) Yii::$app->user->id;
        $id = (int) Yii::$app->request->post('id', 0);
        if ($id > 0) {
            NotificationService::markRead($userId, $id);
        }
        return [
            'success' => true,
            'unread' => NotificationService::getUnreadCount($userId),
        ];
    }

    /**
     * Đánh dấu đã đọc tất cả thông báo của tài khoản hiện tại.
     */
    public function actionMarkAllRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $userId = (int) Yii::$app->user->id;
        NotificationService::markAllRead($userId);
        return [
            'success' => true,
            'unread' => 0,
        ];
    }

    /**
     * Trang xem toàn bộ lịch sử thông báo & tự bật/tắt nhận thông báo theo phân quyền cá nhân.
     */
    public function actionIndex($tab = 'all', $only_unread = 0)
    {
        $userId = (int) Yii::$app->user->id;
        NotificationService::syncRemindersForUser($userId);

        $isAdmin = SysConfigService::isAdmin($userId);
        $userActions = array_keys(AuthService::getUserActionMap($userId));
        $allowedTypes = PermissionCatalog::getAllowedNotifTypesForActions($userActions, $isAdmin, $userId);
        $allowedLookup = array_flip($allowedTypes);

        $activeTab = $tab === 'prefs' ? 'prefs' : 'all';

        if (Yii::$app->request->isPost && $activeTab === 'prefs') {
            $selected = array_values(array_unique(array_map('strval', (array) Yii::$app->request->post('notifTypes', []))));
            SysUserNotifPref::saveForUser($userId, $selected, $allowedTypes);
            Yii::$app->session->setFlash('success', 'Đã lưu cài đặt nhận thông báo của bạn.');
            return $this->redirect(['index', 'tab' => 'prefs']);
        }

        $notifications = [];
        if (Yii::$app->db->getTableSchema(SysNotification::tableName()) !== null) {
            $query = SysNotification::find()->where(['user_id' => $userId]);
            if ((int) $only_unread === 1) {
                $query->andWhere(['is_read' => false]);
            }
            $notifications = $query->orderBy(['is_read' => SORT_ASC, 'created_at' => SORT_DESC, 'id' => SORT_DESC])->limit(100)->all();
        }

        $allowedMetaList = [];
        foreach (PermissionCatalog::getNotificationTypes() as $nt) {
            if (isset($allowedLookup[$nt['type']])) {
                $allowedMetaList[] = $nt;
            }
        }

        return $this->render('index', [
            'activeTab' => $activeTab,
            'onlyUnread' => (int) $only_unread === 1,
            'notifications' => $notifications,
            'unreadCount' => NotificationService::getUnreadCount($userId),
            'allowedMetaList' => $allowedMetaList,
            'savedPrefMap' => SysUserNotifPref::getMapForUser($userId),
        ]);
    }
}
