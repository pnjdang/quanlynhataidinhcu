<?php

namespace app\modules\quanly\controllers;

use app\modules\auth\models\AuthLoaitaikhoan;
use app\modules\auth\models\AuthUser;
use app\modules\commons\models\Phuongxa;
use app\modules\danhmuc\models\DmChudautu;
use app\modules\danhmuc\models\DonviQuanly;
use app\modules\quanly\models\SysUserNotifPref;
use app\modules\quanly\services\PermissionCatalog;
use app\modules\quanly\services\PermissionSyncService;
use app\modules\quanly\services\SysConfigService;
use app\modules\services\AuthService;
use hcmgis\user\models\AuthAction;
use hcmgis\user\models\AuthAssignment;
use hcmgis\user\models\AuthGroup;
use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Trung tâm Quản trị Hệ thống (Quản lý Nhóm quyền theo Ma trận Chức năng & Quản lý Người dùng + Phạm vi dữ liệu + Nhận thông báo).
 * Chỉ tài khoản Quản trị viên (Admin) mới được phép truy cập.
 */
class QuanTriController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        if (Yii::$app->user->isGuest) {
            Yii::$app->user->loginRequired();
            return false;
        }
        if (!SysConfigService::isAdmin()) {
            throw new ForbiddenHttpException('Chỉ tài khoản Quản trị viên (Admin) mới được phép truy cập Quản trị hệ thống.');
        }
        return true;
    }

    /**
     * Danh sách Nhóm quyền (auth_group active) kèm thống kê thành viên & số chức năng đã cấp.
     */
    public function actionNhomQuyen($q = '')
    {
        $syncStat = PermissionSyncService::ensureActionsSynced(false);
        $q = trim((string) $q);

        $query = AuthGroup::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC]);
        if ($q !== '') {
            $query->andWhere(['or', ['ilike', 'name', $q], ['ilike', 'description', $q]]);
        }
        $groups = $query->all();

        $memberCounts = [];
        foreach (Yii::$app->db->createCommand("
            SELECT aa.group_id, COUNT(DISTINCT aa.user_id) AS cnt
            FROM auth_assignment aa
            INNER JOIN auth_user u ON u.id = aa.user_id AND u.status = 1
            GROUP BY aa.group_id
        ")->queryAll() as $row) {
            $memberCounts[(int) $row['group_id']] = (int) $row['cnt'];
        }

        $features = PermissionCatalog::getFeatures();
        $totalFeatures = count($features);
        $groupStats = [];
        foreach ($groups as $g) {
            $acts = PermissionSyncService::getGroupActionNames($g->id);
            $matrix = PermissionCatalog::extractMatrixFromActions($acts);
            $featCnt = 0;
            foreach ($matrix as $caps) {
                if (!empty(array_filter($caps))) {
                    $featCnt++;
                }
            }
            $groupStats[(int) $g->id] = [
                'members' => $memberCounts[(int) $g->id] ?? 0,
                'actions' => count($acts),
                'features' => $featCnt,
                'total_features' => $totalFeatures,
            ];
        }

        return $this->render('nhom-quyen', [
            'groups' => $groups,
            'q' => $q,
            'groupStats' => $groupStats,
            'adminGroupId' => SysConfigService::getAdminGroupId(),
            'presets' => PermissionCatalog::getPresets(),
            'syncStat' => $syncStat,
            'totalActiveActions' => (int) AuthAction::find()->where(['status' => 1])->count(),
        ]);
    }

    /**
     * Tạo mới hoặc chỉnh sửa Nhóm quyền bằng Ma trận Chức năng + Nâng cao.
     */
    public function actionNhomQuyenForm($id = null, $preset = null)
    {
        PermissionSyncService::ensureActionsSynced(false);
        $request = Yii::$app->request;
        $isNew = ($id === null || $id === '');

        if ($isNew) {
            $model = new AuthGroup();
            $model->status = 1;
            $matrix = [];
            $selectedExtra = [];
            $presets = PermissionCatalog::getPresets();
            if ($preset && isset($presets[$preset])) {
                $matrix = $presets[$preset]['matrix'];
                $model->name = $presets[$preset]['name'];
                $model->description = $presets[$preset]['description'];
            }
        } else {
            $model = AuthGroup::findOne(['id' => (int) $id, 'status' => 1]);
            if (!$model) {
                throw new NotFoundHttpException('Không tìm thấy nhóm quyền.');
            }
            $existingActions = PermissionSyncService::getGroupActionNames($model->id);
            $matrix = PermissionCatalog::extractMatrixFromActions($existingActions);
            $catalogedMap = array_flip(PermissionCatalog::getAllCatalogedActions());
            $selectedExtra = array_values(array_filter($existingActions, function ($a) use ($catalogedMap) {
                return !isset($catalogedMap[$a]);
            }));
        }

        if ($request->isPost) {
            $postGroup = $request->post('AuthGroup', []);
            $model->name = trim((string) ($postGroup['name'] ?? ''));
            $model->description = trim((string) ($postGroup['description'] ?? ''));
            if ($model->description === '' && $model->name !== '') {
                $model->description = $model->name;
            }
            $now = date('Y-m-d H:i:s');
            if ($model->isNewRecord) {
                $model->status = 1;
                $model->created_at = $now;
            }
            $model->updated_at = $now;

            $postedMatrix = $request->post('Matrix', []);
            if (!is_array($postedMatrix)) {
                $postedMatrix = [];
            }
            $postedExtra = $request->post('ExtraActions', []);
            if (!is_array($postedExtra)) {
                $postedExtra = [];
            }

            if ($model->name === '') {
                $model->addError('name', 'Vui lòng nhập tên nhóm quyền.');
                $matrix = $postedMatrix;
                $selectedExtra = $postedExtra;
            } else {
                $tx = Yii::$app->db->beginTransaction();
                try {
                    if (!$model->save(false)) {
                        throw new \RuntimeException('Không thể lưu thông tin nhóm quyền.');
                    }
                    $actCnt = PermissionSyncService::saveGroupPermissions($model->id, $postedMatrix, $postedExtra);
                    $tx->commit();
                    Yii::$app->session->setFlash('success', "Đã lưu nhóm quyền \"{$model->name}\" ({$actCnt} quyền thao tác được kích hoạt).");
                    return $this->redirect(['nhom-quyen']);
                } catch (\Throwable $e) {
                    $tx->rollBack();
                    Yii::$app->session->setFlash('error', 'Lỗi khi lưu nhóm quyền: ' . $e->getMessage());
                    $matrix = $postedMatrix;
                    $selectedExtra = $postedExtra;
                }
            }
        }

        $catalogedMap = array_flip(PermissionCatalog::getAllCatalogedActions());
        $allActions = AuthAction::find()->select('name')->where(['status' => 1])->orderBy('name')->column();
        $extraActionsList = array_values(array_filter($allActions, function ($a) use ($catalogedMap) {
            return !isset($catalogedMap[$a]);
        }));

        return $this->render('nhom-quyen-form', [
            'model' => $model,
            'sections' => PermissionCatalog::getSections(),
            'features' => PermissionCatalog::getFeatures(),
            'presets' => PermissionCatalog::getPresets(),
            'matrix' => $matrix,
            'extraActionsList' => $extraActionsList,
            'selectedExtra' => $selectedExtra,
        ]);
    }

    /**
     * Xóa mềm nhóm quyền (chặn xóa nhóm Quản trị hệ thống mặc định).
     */
    public function actionNhomQuyenXoa($id)
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['nhom-quyen']);
        }
        $id = (int) $id;
        $adminGroupId = SysConfigService::getAdminGroupId();
        if ($adminGroupId !== null && $id === $adminGroupId) {
            Yii::$app->session->setFlash('error', 'Không thể xóa nhóm Quản trị hệ thống mặc định.');
            return $this->redirect(['nhom-quyen']);
        }
        $model = AuthGroup::findOne(['id' => $id, 'status' => 1]);
        if ($model) {
            $model->status = 0;
            $model->updated_at = date('Y-m-d H:i:s');
            $model->save(false);
            AuthAssignment::deleteAll(['group_id' => $id]);
            AuthService::invalidatePermissionCache();
            Yii::$app->session->setFlash('success', 'Đã xóa nhóm quyền "' . $model->name . '".');
        }
        return $this->redirect(['nhom-quyen']);
    }

    /**
     * Đồng bộ thủ công ngay toàn bộ controller/action mới vào auth_action.
     */
    public function actionSyncActions()
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['nhom-quyen']);
        }
        $stat = PermissionSyncService::ensureActionsSynced(true);
        Yii::$app->session->setFlash(
            'success',
            "Đã đồng bộ danh sách hành động: tổng {$stat['total']} hành động, thêm mới {$stat['added']}, khôi phục {$stat['reactivated']}."
        );
        return $this->redirect(['nhom-quyen']);
    }

    /**
     * Khởi tạo bộ nhóm quyền chuẩn (7 loại tài khoản + Quản trị hệ thống) & chuyển đổi user chưa có nhóm.
     */
    public function actionSeedDefaults()
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['nhom-quyen']);
        }
        $res = PermissionSyncService::seedDefaultGroupsAndMigrateUsers();
        Yii::$app->session->setFlash(
            'success',
            "Đã đồng bộ bộ nhóm quyền chuẩn: tạo mới {$res['groups_created']} nhóm, chuyển đổi {$res['users_migrated']} tài khoản vào nhóm tương ứng."
        );
        return $this->redirect(['nhom-quyen']);
    }

    /**
     * Danh sách tài khoản người dùng, phạm vi dữ liệu & nhóm quyền đang gán.
     */
    public function actionNguoiDung($q = '', $group_id = '', $active = '')
    {
        $q = trim((string) $q);
        $groupId = trim((string) $group_id);
        $activeFilter = trim((string) $active);

        $query = AuthUser::find()
            ->alias('u')
            ->with(['loaitaikhoan', 'phuongxa', 'chudautu', 'donviQuanly'])
            ->where(['u.status' => 1]);

        if ($q !== '') {
            $query->andWhere(['or', ['ilike', 'u.username', $q], ['ilike', 'u.fullname', $q], ['ilike', 'u.email', $q]]);
        }
        if ($groupId !== '') {
            $query->innerJoin('auth_assignment aa', 'aa.user_id = u.id AND aa.group_id = :gid', [':gid' => (int) $groupId]);
        }
        if ($activeFilter === '1') {
            $query->andWhere(['or', ['u.active' => 1], ['u.active' => null]]);
        } elseif ($activeFilter === '0') {
            $query->andWhere(['u.active' => 0]);
        }

        $users = $query->orderBy(['u.is_admin' => SORT_DESC, 'u.id' => SORT_ASC])->all();
        $groups = AuthGroup::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all();
        $groupById = [];
        foreach ($groups as $g) {
            $groupById[(int) $g->id] = $g;
        }

        $userGroupMap = [];
        foreach (Yii::$app->db->createCommand("
            SELECT aa.user_id, aa.group_id
            FROM auth_assignment aa
            INNER JOIN auth_group g ON g.id = aa.group_id AND g.status = 1
        ")->queryAll() as $row) {
            $userGroupMap[(int) $row['user_id']][] = (int) $row['group_id'];
        }

        return $this->render('nguoi-dung', [
            'users' => $users,
            'groups' => $groups,
            'groupById' => $groupById,
            'userGroupMap' => $userGroupMap,
            'q' => $q,
            'groupId' => $groupId,
            'activeFilter' => $activeFilter,
        ]);
    }

    /**
     * Tạo mới / Chỉnh sửa tài khoản + Phạm vi dữ liệu + Gán Nhóm quyền + Thông báo muốn nhận.
     */
    public function actionNguoiDungForm($id = null)
    {
        PermissionSyncService::ensureActionsSynced(false);
        $request = Yii::$app->request;
        $isNew = ($id === null || $id === '');

        if ($isNew) {
            $model = new AuthUser();
            $model->status = 1;
            $model->active = 1;
            $model->confirmed = 1;
            $model->is_admin = false;
            $selectedGroups = [];
            $savedNotifMap = [];
        } else {
            $model = AuthUser::findOne(['id' => (int) $id, 'status' => 1]);
            if (!$model) {
                throw new NotFoundHttpException('Không tìm thấy tài khoản.');
            }
            $selectedGroups = array_map('intval', AuthAssignment::find()
                ->select('group_id')
                ->where(['user_id' => $model->id])
                ->column());
            $savedNotifMap = SysUserNotifPref::getMapForUser($model->id);
        }

        $groups = AuthGroup::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all();
        $adminGroupId = SysConfigService::getAdminGroupId();
        $notifTypes = PermissionCatalog::getNotificationTypes();

        $groupNotifMap = [];
        $groupActionsMap = [];
        foreach ($groups as $g) {
            $gid = (int) $g->id;
            $acts = PermissionSyncService::getGroupActionNames($gid);
            $groupActionsMap[$gid] = $acts;
            $isAdmGrp = ($adminGroupId !== null && $gid === $adminGroupId);
            $allowed = PermissionCatalog::getAllowedNotifTypesForActions($acts, $isAdmGrp, null);
            $groupNotifMap[$gid] = array_fill_keys($allowed, true);
        }

        if ($request->isPost) {
            $postUser = $request->post('AuthUser', []);
            $postedGroups = array_values(array_unique(array_filter(array_map('intval', (array) $request->post('groupIds', [])))));
            $postedNotifs = array_values(array_unique(array_map('strval', (array) $request->post('notifTypes', []))));

            $username = trim((string) ($postUser['username'] ?? ''));
            $fullname = trim((string) ($postUser['fullname'] ?? ''));
            $email = trim((string) ($postUser['email'] ?? ''));
            $passwordPlain = (string) ($postUser['password_plain'] ?? '');
            $isAdminFlag = !empty($postUser['is_admin']);
            $activeFlag = isset($postUser['active']) ? ((int) $postUser['active'] === 1 ? 1 : 0) : 1;

            $loaitaikhoanId = !empty($postUser['loaitaikhoan_id']) ? (int) $postUser['loaitaikhoan_id'] : null;
            $phuongxaId = !empty($postUser['phuongxa_id']) ? (int) $postUser['phuongxa_id'] : null;
            $chudautuId = !empty($postUser['chudautu_id']) ? (int) $postUser['chudautu_id'] : null;
            $donviQuanlyId = !empty($postUser['donvi_quanly_id']) ? (int) $postUser['donvi_quanly_id'] : null;

            $errors = [];
            if ($isNew) {
                if ($username === '') {
                    $errors[] = 'Vui lòng nhập tên đăng nhập.';
                } elseif (AuthUser::find()->where(['username' => $username])->exists()) {
                    $errors[] = 'Tên đăng nhập "' . $username . '" đã tồn tại trong hệ thống.';
                }
                if (strlen($passwordPlain) < 6) {
                    $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
                }
            } else {
                if ($passwordPlain !== '' && strlen($passwordPlain) < 6) {
                    $errors[] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
                }
                if ((int) $model->id === (int) Yii::$app->user->id) {
                    if ($activeFlag === 0) {
                        $errors[] = 'Không thể tự khóa tài khoản đang đăng nhập.';
                    }
                    $hasAdmGroup = ($adminGroupId !== null && in_array($adminGroupId, $postedGroups, true));
                    if (!$isAdminFlag && !$hasAdmGroup && strtolower((string) $model->username) !== 'admin') {
                        $errors[] = 'Không thể tự gỡ toàn bộ quyền Quản trị viên khỏi tài khoản đang đăng nhập.';
                    }
                }
                if (strtolower((string) $model->username) === 'admin') {
                    $isAdminFlag = true;
                    $activeFlag = 1;
                }
            }

            $selectedGroups = $postedGroups;
            $model->loaitaikhoan_id = $loaitaikhoanId;
            $model->phuongxa_id = $phuongxaId;
            $model->chudautu_id = $chudautuId;
            $model->donvi_quanly_id = $donviQuanlyId;

            if (!empty($errors)) {
                foreach ($errors as $err) {
                    Yii::$app->session->setFlash('error', $err);
                }
            } else {
                $now = date('Y-m-d H:i:s');
                if ($isNew) {
                    $model->username = $username;
                    $model->auth_key = Yii::$app->security->generateRandomString(32);
                    $model->created_at = $now;
                    $model->status = 1;
                    $model->confirmed = 1;
                }
                $model->fullname = $fullname !== '' ? $fullname : $model->username;
                $model->email = $email !== '' ? $email : null;
                $model->is_admin = $isAdminFlag;
                $model->active = $activeFlag;
                $model->updated_at = $now;
                if ($passwordPlain !== '') {
                    $model->password = Yii::$app->getSecurity()->generatePasswordHash($passwordPlain);
                }

                $tx = Yii::$app->db->beginTransaction();
                try {
                    if (!$model->save(false)) {
                        throw new \RuntimeException('Không thể lưu thông tin tài khoản.');
                    }
                    AuthService::assign($model->id, $postedGroups);

                    $unionActions = [];
                    foreach ($postedGroups as $gid) {
                        foreach ($groupActionsMap[$gid] ?? [] as $a) {
                            $unionActions[] = $a;
                        }
                    }
                    $hasAdmGroup = ($adminGroupId !== null && in_array($adminGroupId, $postedGroups, true));
                    $effectiveAdmin = $isAdminFlag || strtolower((string) $model->username) === 'admin' || $hasAdmGroup;
                    $allowedForUser = PermissionCatalog::getAllowedNotifTypesForActions(
                        array_values(array_unique($unionActions)),
                        $effectiveAdmin,
                        $model->id
                    );
                    SysUserNotifPref::saveForUser($model->id, $postedNotifs, $allowedForUser);

                    $tx->commit();
                    Yii::$app->session->setFlash('success', 'Đã lưu tài khoản "' . $model->username . '" cùng nhóm quyền và phạm vi dữ liệu.');
                    return $this->redirect(['nguoi-dung']);
                } catch (\Throwable $e) {
                    $tx->rollBack();
                    Yii::$app->session->setFlash('error', 'Lỗi khi lưu tài khoản: ' . $e->getMessage());
                }
            }
        }

        $loaiTaiKhoans = AuthLoaitaikhoan::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all();
        $phuongXas = Phuongxa::find()->select(['id', 'ten'])->orderBy(['ten' => SORT_ASC])->asArray()->all();
        $chuDauTus = DmChudautu::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all();
        $donviQuanLys = DonviQuanly::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all();

        return $this->render('nguoi-dung-form', [
            'model' => $model,
            'groups' => $groups,
            'adminGroupId' => $adminGroupId,
            'selectedGroups' => $selectedGroups,
            'notifTypes' => $notifTypes,
            'groupNotifMap' => $groupNotifMap,
            'savedNotifMap' => $savedNotifMap,
            'loaiTaiKhoans' => $loaiTaiKhoans,
            'phuongXas' => $phuongXas,
            'chuDauTus' => $chuDauTus,
            'donviQuanLys' => $donviQuanLys,
        ]);
    }

    /**
     * Đổi mật khẩu nhanh cho tài khoản (AJAX JSON).
     */
    public function actionNguoiDungDoiMatKhau($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Phương thức không hợp lệ.'];
        }
        $user = AuthUser::findOne(['id' => (int) $id, 'status' => 1]);
        if (!$user) {
            return ['success' => false, 'message' => 'Không tìm thấy tài khoản.'];
        }
        $newPass = (string) Yii::$app->request->post('password', '');
        if (strlen($newPass) < 6) {
            return ['success' => false, 'message' => 'Mật khẩu mới phải có ít nhất 6 ký tự.'];
        }
        $user->password = Yii::$app->getSecurity()->generatePasswordHash($newPass);
        $user->updated_at = date('Y-m-d H:i:s');
        $user->save(false);

        return ['success' => true, 'message' => 'Đã cập nhật mật khẩu cho tài khoản ' . $user->username . '.'];
    }

    /**
     * Khóa / Mở khóa tài khoản.
     */
    public function actionNguoiDungToggleActive($id)
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['nguoi-dung']);
        }
        $user = AuthUser::findOne(['id' => (int) $id, 'status' => 1]);
        if (!$user) {
            return $this->redirect(['nguoi-dung']);
        }
        if ((int) $user->id === (int) Yii::$app->user->id || strtolower((string) $user->username) === 'admin') {
            Yii::$app->session->setFlash('error', 'Không thể khóa tài khoản quản trị chính hoặc tài khoản đang đăng nhập.');
            return $this->redirect(['nguoi-dung']);
        }
        $isActive = ($user->active === null || (int) $user->active === 1);
        $user->active = $isActive ? 0 : 1;
        $user->updated_at = date('Y-m-d H:i:s');
        $user->save(false);
        Yii::$app->session->setFlash('success', (!$isActive ? 'Đã mở khóa' : 'Đã khóa') . ' tài khoản "' . $user->username . '".');
        return $this->redirect(['nguoi-dung']);
    }

    /**
     * Xóa mềm tài khoản (status = 0, active = 0).
     */
    public function actionNguoiDungXoa($id)
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['nguoi-dung']);
        }
        $user = AuthUser::findOne(['id' => (int) $id, 'status' => 1]);
        if (!$user) {
            return $this->redirect(['nguoi-dung']);
        }
        if ((int) $user->id === (int) Yii::$app->user->id || strtolower((string) $user->username) === 'admin') {
            Yii::$app->session->setFlash('error', 'Không thể xóa tài khoản quản trị chính hoặc tài khoản đang đăng nhập.');
            return $this->redirect(['nguoi-dung']);
        }
        $user->status = 0;
        $user->active = 0;
        $user->updated_at = date('Y-m-d H:i:s');
        $user->save(false);
        AuthAssignment::deleteAll(['user_id' => $user->id]);
        AuthService::invalidatePermissionCache();
        Yii::$app->session->setFlash('success', 'Đã xóa tài khoản "' . $user->username . '".');
        return $this->redirect(['nguoi-dung']);
    }
}
