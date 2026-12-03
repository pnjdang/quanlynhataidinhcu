<?php

namespace app\modules\quanlynha\controllers;

use Yii;
use app\modules\base\BaseController;
use app\modules\commons\models\SysFiles;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\services\NotificationService;
use app\modules\quanlynha\models\HopDongSearch;
use app\modules\services\AuthService;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\helpers\Url;

/**
 * HopDongController — Quy trình Bước 3 (Hợp đồng & Bàn giao cho người dân).
 * - Bảng Căn hộ: chỉ hiển thị & cho thao tác bởi Trung tâm QLN&GĐXD / Sở XD / Admin.
 * - Bảng Nền đất: chuyển về đúng UBND Phường/Xã quản lý vị trí nền đất phê duyệt hợp đồng & bàn giao.
 */
class HopDongController extends BaseController
{
    public $title = 'Quản lý Hợp đồng & Bàn giao';

    public function actionIndex()
    {
        $canViewCanHo = AuthService::canViewHopDongCanHo();
        $canViewNenDat = AuthService::canViewHopDongNenDat();
        if (!$canViewCanHo && !$canViewNenDat) {
            throw new ForbiddenHttpException('Bạn không có quyền truy cập chức năng Hợp đồng & Bàn giao.');
        }

        $canEditCanHo = AuthService::canEditHopDongCanHo();
        $canEditNenDat = AuthService::canEditHopDongNenDat();

        $searchModelCanho = new HopDongSearch();
        $searchModelNendat = new HopDongSearch();

        $dataProviderCanho = $canViewCanHo ? $searchModelCanho->searchCanho(Yii::$app->request->queryParams) : null;
        $dataProviderNendat = $canViewNenDat ? $searchModelNendat->searchNendat(Yii::$app->request->queryParams) : null;

        $tab = Yii::$app->request->get('tab');
        if ($tab === 'nendat' && $canViewNenDat) {
            $activeTab = 'nendat';
        } elseif ($tab === 'canho' && $canViewCanHo) {
            $activeTab = 'canho';
        } else {
            $activeTab = $canViewCanHo ? 'canho' : 'nendat';
        }

        return $this->render('index', [
            'activeTab' => $activeTab,
            'canViewCanHo' => $canViewCanHo,
            'canEditCanHo' => $canEditCanHo,
            'canViewNenDat' => $canViewNenDat,
            'canEditNenDat' => $canEditNenDat,
            'searchModelCanho' => $searchModelCanho,
            'dataProviderCanho' => $dataProviderCanho,
            'searchModelNendat' => $searchModelNendat,
            'dataProviderNendat' => $dataProviderNendat,
        ]);
    }

    public function actionUpdateCanho($id)
    {
        $model = CanHo::findOne($id);
        if (!$model || (int) $model->status !== 1) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ Căn hộ.');
        }
        if (!AuthService::canEditHopDongCanHo()) {
            throw new ForbiddenHttpException('Chỉ Trung tâm Quản lý nhà & Giám định XD hoặc Sở Xây dựng mới được cập nhật Hợp đồng Căn hộ.');
        }
        return $this->handleContractModal($model, 'canho');
    }

    public function actionUpdateNendat($id)
    {
        $model = NenDat::findOne($id);
        if (!$model || (int) $model->status !== 1) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ Nền đất.');
        }
        if (!AuthService::canEditHopDongNenDat($model)) {
            throw new ForbiddenHttpException('Chỉ UBND Phường/Xã quản lý vị trí nền đất này (hoặc Sở Xây dựng) mới được phê duyệt Hợp đồng & Bàn giao.');
        }
        return $this->handleContractModal($model, 'nendat');
    }

    /**
     * Xử lý hiển thị & lưu cụm "Hợp đồng & Bàn giao" + nhiều file hợp đồng đính kèm.
     * - Bấm "Bàn giao": chuyển tiến độ thành Đã bàn giao cho người dân (2).
     * - Bấm "Chưa bàn giao": trả/giữ tiến độ thành Đã có quyết định bố trí tái định cư (3).
     * @param CanHo|NenDat $model
     */
    protected function handleContractModal($model, string $type)
    {
        $request = Yii::$app->request;
        $isNenDat = ($type === 'nendat');

        if ($request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $allowedFields = $isNenDat ? [
                'hinhthuc_botri', 'thoihan_sudung', 'ngay_hethan_botri',
                'so_hd', 'ngay_hd', 'banve_raso', 'hd_tragop',
                'giatri_hd', 'd_sotien_thu', 'd_sotien_conlai',
                'tong_hd_bandau', 'tien_hd_landau', 'tien_hd_conlai',
                'tong_hd_dieuchinh_goc', 'tong_hd_dieuchinh_lai',
                'so_plhd', 'ngay_plhd', 'so_bbbg', 'ngay_bbbg', 'so_bbtl', 'ngay_bbtl',
                'so_hd_huy', 'ngay_hd_huy', 'so_bbtl_huy', 'ngay_bbtl_huy',
                'ngay_bangiao', 'dv_bangiao',
            ] : [
                'hinhthucbotri_id', 'thoi_han_su_dung', 'ngay_hethan_botri',
                'so_hd', 'ngay_hd', 'banve_raso', 'hd_tragop',
                'giatri_hd', 'd_sotien_thu', 'd_sotien_conlai',
                'tong_hd_dieuchinh_goc', 'tong_hd_dieuchinh_lai',
                'so_plhd', 'ngay_plhd', 'so_bbbg', 'ngay_bbbg', 'so_bbtl', 'ngay_bbtl',
                'so_hd_huy', 'ngay_hd_huy', 'so_bbtl_huy', 'ngay_bbtl_huy',
                'ngay_bangiao', 'dv_bangiao',
            ];

            $formName = $model->formName();
            $postData = $request->post($formName, []);
            if (is_array($postData)) {
                foreach ($allowedFields as $attr) {
                    if (array_key_exists($attr, $postData)) {
                        $model->setAttribute($attr, $postData[$attr]);
                    }
                }
            }

            $handoverAction = $request->post('handover_action', 'chuabangiao');
            $userId = Yii::$app->user->id ?? null;
            $now = date('Y-m-d H:i:s');

            if ($handoverAction === 'bangiao') {
                $model->tiendo_id = 2; // Đã bàn giao cho người dân
                $model->ban_giao_at = $now;
                $model->ban_giao_by = $userId;
                if (empty($model->ngay_bangiao)) {
                    $model->ngay_bangiao = date('Y-m-d');
                }
            } else {
                $model->tiendo_id = 3; // Đã có quyết định bố trí tái định cư
            }
            $model->da_chuyen_hd = true;

            if ($model->save()) {
                // Xóa các file hợp đồng người dùng gỡ bỏ
                $delIds = $request->post('delete_hd_file_ids', []);
                if (!empty($delIds) && is_array($delIds)) {
                    foreach ($delIds as $fid) {
                        $sf = SysFiles::findOne([
                            'id' => (int) $fid,
                            'object_id' => $model->id,
                            'group_code' => 'HOP_DONG_FILE',
                        ]);
                        if ($sf) {
                            $absPath = Yii::getAlias('@webroot') . '/' . $sf->file_path;
                            if (is_file($absPath)) @unlink($absPath);
                            elseif (is_file($sf->file_path)) @unlink($sf->file_path);
                            $sf->delete();
                        }
                    }
                }

                // Upload nhiều file hợp đồng mới
                $files = UploadedFile::getInstancesByName('hopdong_files');
                if (!empty($files)) {
                    $allowedExt = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar', '7z', 'png', 'jpg', 'jpeg', 'webp'];
                    $folder = $isNenDat ? 'nen-dat' : 'can-ho';
                    $relDir = 'uploads/' . $folder . '/' . $model->id . '/hopdong/';
                    $absDir = Yii::getAlias('@webroot') . '/' . $relDir;
                    if (!is_dir($absDir)) {
                        @mkdir($absDir, 0777, true);
                    }
                    foreach ($files as $file) {
                        $ext = strtolower((string) $file->extension);
                        if (!in_array($ext, $allowedExt, true)) {
                            continue;
                        }
                        $safeBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', (string) $file->baseName);
                        $fileName = time() . '_' . rand(100, 999) . '_' . mb_substr($safeBase, 0, 80) . '.' . $ext;
                        if ($file->saveAs($absDir . $fileName)) {
                            $sysFile = new SysFiles();
                            $sysFile->object_id = $model->id;
                            $sysFile->object_type = get_class($model);
                            $sysFile->group_code = 'HOP_DONG_FILE';
                            $sysFile->file_name = $file->name;
                            $sysFile->file_path = $relDir . $fileName;
                            $sysFile->file_ext = $ext;
                            $sysFile->file_mime = $file->type;
                            $sysFile->file_size = $file->size;
                            $sysFile->created_at = $now;
                            $sysFile->created_by = $userId;
                            $sysFile->save(false);
                        }
                    }
                }

                // Thông báo về Phường/Xã ban hành QĐ khi bàn giao
                $unitCode = $isNenDat
                    ? ($model->nd_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id)))
                    : ($model->ch_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id)));
                $actionLabel = ($handoverAction === 'bangiao')
                    ? 'đã xác nhận BÀN GIAO cho người dân'
                    : 'đã cập nhật thông tin Hợp đồng (trạng thái Chưa bàn giao)';

                if (!empty($model->qd_banhanh_px_id)) {
                    NotificationService::notifyWardUsers(
                        (int) $model->qd_banhanh_px_id,
                        'hopdong_bangiao',
                        ($handoverAction === 'bangiao' ? 'Đã bàn giao: ' : 'Cập nhật HĐ: ') . ($isNenDat ? 'Nền đất ' : 'Căn hộ ') . $unitCode,
                        "Đơn vị quản lý {$actionLabel} đối với " . ($isNenDat ? 'Nền đất ' : 'Căn hộ ') . "{$unitCode}.",
                        Url::to([$isNenDat ? '/quanly/nen-dat/view' : '/quanly/can-ho/view', 'id' => $model->id]),
                        ['module' => 'quanlynha', 'ref_table' => $isNenDat ? 'nen_dat' : 'can_ho', 'ref_id' => $model->id, 'exclude_user_id' => $userId]
                    );
                }

                return [
                    'success' => true,
                    'message' => ($handoverAction === 'bangiao')
                        ? 'Đã lưu thông tin Hợp đồng và chuyển tiến độ sang "Đã bàn giao cho người dân".'
                        : 'Đã cập nhật thông tin Hợp đồng (Tiến độ: Đã có quyết định bố trí TĐC).',
                ];
            }

            return [
                'success' => false,
                'message' => implode("\n", $model->getFirstErrors()) ?: 'Không thể lưu thông tin Hợp đồng.',
            ];
        }

        $this->disableLayoutAssets();
        return $this->renderAjax('_modal_hopdong', [
            'model' => $model,
            'type' => $type,
            'existingFiles' => $model->getHopDongFiles(),
        ]);
    }

    public function actionTimeline($type, $id)
    {
        $model = ($type === 'nendat') ? NenDat::findOne($id) : CanHo::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ.');
        }
        $this->disableLayoutAssets();
        return $this->renderAjax('@app/modules/quanly/views/common/_ho_so_timeline', [
            'model' => $model,
            'type' => $type,
            'isModal' => true,
        ]);
    }

    public function actionDownloadFile($id)
    {
        $file = SysFiles::findOne($id);
        if ($file) {
            $abs = Yii::getAlias('@webroot') . '/' . $file->file_path;
            if (file_exists($abs)) {
                return Yii::$app->response->sendFile($abs, $file->file_name);
            }
            if (file_exists($file->file_path)) {
                return Yii::$app->response->sendFile($file->file_path, $file->file_name);
            }
        }
        throw new NotFoundHttpException('File không tồn tại hoặc đã bị xóa.');
    }

    private function disableLayoutAssets()
    {
        $am = Yii::$app->assetManager;
        foreach ([
            'yii\web\JqueryAsset',
            'yii\web\YiiAsset',
            'yii\bootstrap5\BootstrapAsset',
            'yii\bootstrap5\BootstrapPluginAsset',
        ] as $bundle) {
            $am->bundles[$bundle] = false;
        }
    }
}
