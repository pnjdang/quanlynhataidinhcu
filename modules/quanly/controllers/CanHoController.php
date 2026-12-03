<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\CanHoSearch;
use app\modules\quanly\models\ChuHo;
use app\modules\quanly\models\QdBotriDieuchinh;
use app\modules\quanly\services\NotificationService;
use app\modules\base\BaseController;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\base\ExcelTemp;
use yii\web\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use app\modules\services\DanhmucServices;
use app\modules\services\ExportService;

/**
 * CanHoController implements the CRUD actions for CanHo model.
 */
class CanHoController extends BaseController
{

    public $title = "Căn hộ";
    public $url = 'index';

    /**
     * Danh sách trường thuộc Mục 3 (Quyết định bố trí) do UBND P-X nhập.
     */
    const QD_BOTRI_FIELDS = [
        'ma_qd_botri',
        'da_boithuong_id',
        'da_boithuong',
        'quyetdinh',
        'soqd_botri_bandau',
        'ngayqd_botri_bandau',
        'noiqd_botri_bandau',
        'soqd_botri_dieuchinh',
        'ngayqd_botri_dieuchinh',
        'noiqd_botri_dieuchinh',
    ];

    /**
     * Lists all CanHo models (UBND P-X được xem Căn hộ trên toàn thành phố).
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CanHoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Xuất dữ liệu Căn hộ ra file Excel (.xlsx) hoặc CSV (.csv)
     */
    public function actionExport()
    {
        $searchModel = new CanHoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $type = Yii::$app->request->get('type', 'excel');
        if ($type === 'csv') {
            return ExportService::streamExportCsv(
                $dataProvider->query,
                $searchModel->getExportColumns(),
                'Danh_sach_can_ho'
            );
        }

        return ExportService::streamExportExcel(
            $dataProvider->query,
            $searchModel->getExportColumns(),
            'Danh_sach_can_ho'
        );
    }

    /**
     * Displays a single CanHo model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $canUpdate = AuthService::canEditCanHoCore($model) || AuthService::canEditCanHoQdBotri($model);
            return [
                'title' => "Căn hộ #" . $id,
                'content' => $this->renderAjax('view', [
                    'model' => $model,
                ]),
                'footer' => ($canUpdate ? Html::a('Cập nhật', ['update', 'id' => $id], ['class' => 'btn btn-primary float-start', 'role' => 'modal-remote']) : '') .
                    Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
            ];
        } else {
            return $this->render('view', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Creates a new CanHo model (Chỉ Sở XD / TT QLN&GĐXD / Admin).
     */
    public function actionCreate()
    {
        if (!AuthService::canEditCanHoCore()) {
            throw new ForbiddenHttpException('Chỉ Trung tâm Quản lý nhà và Giám định xây dựng / Sở Xây dựng mới được phép thêm mới Căn hộ.');
        }

        $request = Yii::$app->request;
        $model = new CanHo();
        $model->tiendo_id = 1; // Mặc định tạo mới là Chưa bố trí
        if ($request->get('chungcu_id')) {
            $model->chungcu_id = $request->get('chungcu_id');
        }
        $danhmuc = DanhmucServices::getDanhmuc();
        $canEditCore = AuthService::canEditCanHoCore();
        $canEditQd = AuthService::canEditCanHoQdBotri();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Thêm mới Căn hộ",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => [],
                        'canEditCore' => $canEditCore,
                        'canEditQd' => $canEditQd,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else if ($model->load($request->post())) {
                $model->tiendo_id = 1;
                if ($model->save()) {
                    if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                        ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                    }
                    if ($canEditQd && ($request->post('qd_dieuchinh_submitted') !== null || $request->post('QdDieuChinh') !== null)) {
                        QdBotriDieuchinh::saveForObject(QdBotriDieuchinh::TYPE_CAN_HO, $model->id, $request->post('QdDieuChinh', []));
                    }
                    $this->handleUpload($model);
                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => "Thêm mới Căn hộ",
                        'content' => '<span class="text-success">Thêm mới Căn hộ thành công</span>',
                        'footer' => Html::a('Tiếp tục thêm mới', ['create'], ['class' => 'btn btn-primary float-start', 'role' => 'modal-remote']) .
                            Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                    ];
                }
                return [
                    'title' => "Thêm mới Căn hộ",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => [],
                        'canEditCore' => $canEditCore,
                        'canEditQd' => $canEditQd,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => "Thêm mới Căn hộ",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => [],
                        'canEditCore' => $canEditCore,
                        'canEditQd' => $canEditQd,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            }
        } else {
            if ($model->load($request->post())) {
                $model->tiendo_id = 1;
                if ($model->save()) {
                    if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                        ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                    }
                    if ($canEditQd && ($request->post('qd_dieuchinh_submitted') !== null || $request->post('QdDieuChinh') !== null)) {
                        QdBotriDieuchinh::saveForObject(QdBotriDieuchinh::TYPE_CAN_HO, $model->id, $request->post('QdDieuChinh', []));
                    }
                    $this->handleUpload($model);
                    return $this->redirect(['index']);
                }
            }
            return $this->render('create', [
                'model' => $model,
                'danhmuc' => $danhmuc,
                'existingFiles' => [],
                'canEditCore' => $canEditCore,
                'canEditQd' => $canEditQd,
            ]);
        }
    }

    /**
     * Bảo vệ trường dữ liệu theo phân quyền Mục 1 trước khi lưu.
     */
    protected function applySectionUpdate($model, array $oldAttrs, $canEditCore, $canEditQd)
    {
        if (!$canEditCore) {
            foreach ($oldAttrs as $attr => $val) {
                if (!in_array($attr, self::QD_BOTRI_FIELDS, true)) {
                    $model->setAttribute($attr, $val);
                }
            }
        }
        if (!$canEditQd) {
            foreach (self::QD_BOTRI_FIELDS as $attr) {
                if (array_key_exists($attr, $oldAttrs)) {
                    $model->setAttribute($attr, $oldAttrs[$attr]);
                }
            }
        }
    }

    /**
     * Updates an existing CanHo model với phân quyền theo phân khu (Mục 1) & bảng QĐ điều chỉnh (Mục 5).
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $canEditCore = AuthService::canEditCanHoCore($model);
        $canEditQd = AuthService::canEditCanHoQdBotri($model);

        if (!$canEditCore && !$canEditQd) {
            throw new ForbiddenHttpException('Bạn không có quyền chỉnh sửa Căn hộ này.');
        }

        $danhmuc = DanhmucServices::getDanhmuc();

        $existingFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [CanHo::class, 'app\modules\quanly\models\CanHo', 'CanHo']])
            ->andWhere(['or', ['group_code' => 'CAN_HO_HINHANH'], ['group_code' => null], ['group_code' => '']])
            ->all();

        $existingDocFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [CanHo::class, 'app\modules\quanly\models\CanHo', 'CanHo']])
            ->andWhere(['group_code' => 'CAN_HO_TAILIEU'])
            ->all();

        $oldAttrs = $model->getAttributes();
        $saved = false;
        if ($request->isPost && $model->load($request->post())) {
            $this->applySectionUpdate($model, $oldAttrs, $canEditCore, $canEditQd);
            // Tiến độ bố trí tự động điều khiển theo quy trình, không cho phép sửa tay qua form
            $model->tiendo_id = $oldAttrs['tiendo_id'] ?? 1;
            $saved = $model->save();
            if ($saved) {
                if ($canEditCore && ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null)) {
                    ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                }
                $hasActiveQd = false;
                if ($canEditQd && ($request->post('qd_dieuchinh_submitted') !== null || $request->post('QdDieuChinh') !== null)) {
                    $hasActiveQd = QdBotriDieuchinh::saveForObject(QdBotriDieuchinh::TYPE_CAN_HO, $model->id, $request->post('QdDieuChinh', []));
                }
                // Nếu Phường/Xã cập nhật lại QĐ ban hành (đính kèm QĐ bổ sung) trên căn hộ đã có QĐ/Bàn giao -> trả về "Đã có QĐ bố trí TĐC" & thông báo ĐV QLN&GĐXD
                if ($canEditQd && $hasActiveQd && ($model->da_chuyen_hd || in_array((int) ($oldAttrs['tiendo_id'] ?? 0), [2, 3], true))) {
                    $userId = Yii::$app->user->id ?? null;
                    $pxId = AuthService::getPhuongxaId();
                    $model->tiendo_id = 3;
                    $model->da_chuyen_hd = true;
                    $model->chuyen_hd_at = date('Y-m-d H:i:s');
                    $model->chuyen_hd_by = $userId;
                    if (!$model->qd_banhanh_px_id && $pxId) {
                        $model->qd_banhanh_px_id = $pxId;
                    }
                    $model->qd_banhanh_by = $userId;
                    $model->qd_banhanh_at = date('Y-m-d H:i:s');
                    $model->save(false);

                    $labelCan = $model->ch_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
                    $ccTen = $model->chungcu ? (' (' . $model->chungcu->ten_chungcu . ')') : '';
                    NotificationService::notifyRoleCodes(
                        [AuthService::ROLE_DONVIQUANLY, AuthService::ROLE_QUANLY_CANHO, AuthService::ROLE_SOXAYDUNG],
                        'hopdong_bangiao',
                        "Cập nhật QĐ bố trí Căn hộ {$labelCan}",
                        "UBND Phường/Xã vừa cập nhật/bổ sung Quyết định bố trí cho Căn hộ {$labelCan}{$ccTen}. Tiến độ đã chuyển về \"Đã có quyết định bố trí tái định cư\" để đơn vị quản lý rà soát hợp đồng.",
                        Url::to(['/quanlynha/hop-dong/index']),
                        [
                            'module' => 'quanlynha',
                            'ref_table' => 'can_ho',
                            'ref_id' => $model->id,
                            'exclude_user_id' => $userId,
                        ]
                    );
                }
                if ($canEditCore) {
                    $this->handleUpload($model);
                }
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Cập nhật Căn hộ #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => $existingFiles,
                        'existingDocFiles' => $existingDocFiles,
                        'canEditCore' => $canEditCore,
                        'canEditQd' => $canEditQd,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else if ($saved) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Căn hộ #" . $id,
                    'content' => $this->renderAjax('view', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"]) .
                        Html::a('Cập nhật', ['update', 'id' => $id], ['class' => 'btn btn-primary float-start', 'role' => 'modal-remote'])
                ];
            } else {
                return [
                    'title' => "Cập nhật Căn hộ #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => $existingFiles,
                        'existingDocFiles' => $existingDocFiles,
                        'canEditCore' => $canEditCore,
                        'canEditQd' => $canEditQd,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            }
        } else {
            if ($saved) {
                Yii::$app->session->setFlash('success', 'Đã lưu thông tin Căn hộ.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'danhmuc' => $danhmuc,
                    'existingFiles' => $existingFiles,
                    'existingDocFiles' => $existingDocFiles,
                    'canEditCore' => $canEditCore,
                    'canEditQd' => $canEditQd,
                ]);
            }
        }
    }

    /**
     * Mục 3 — UBND P-X đánh dấu "Đã có Quyết định bố trí TĐC nhưng không sử dụng nữa" (bắt buộc đính kèm văn bản/QĐ).
     */
    public function actionHuyQdBotri($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if (!AuthService::canMarkQdKhongSuDung($model)) {
            throw new ForbiddenHttpException('Bạn không có quyền thực hiện thao tác này.');
        }
        if (!$request->isPost) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        if ((int) $model->tiendo_id !== 3) {
            Yii::$app->session->setFlash('danger', 'Chỉ áp dụng cho Căn hộ đang có tiến độ "Đã có quyết định bố trí tái định cư".');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $soQdHuy = trim((string) $request->post('so_qd_huy_botri', ''));
        $ngayQdHuy = QdBotriDieuchinh::normalizeDate($request->post('ngay_qd_huy_botri', ''));
        $lydoHuy = trim((string) $request->post('lydo_huy_botri', ''));
        $files = UploadedFile::getInstancesByName('file_qd_huy');

        if ($soQdHuy === '') {
            Yii::$app->session->setFlash('danger', 'Vui lòng nhập Số Quyết định / Văn bản hủy bố trí.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        if (empty($files)) {
            Yii::$app->session->setFlash('danger', 'Bắt buộc đính kèm tệp văn bản / Quyết định hủy bố trí để làm cơ sở xác nhận.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $allowedExt = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp', 'zip', 'rar'];
        $dir = 'uploads/can-ho/' . $model->id . '/qd-huy/';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $savedFileCount = 0;
        foreach ($files as $file) {
            $ext = strtolower($file->extension);
            if (!in_array($ext, $allowedExt, true)) {
                continue;
            }
            $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
            if ($file->saveAs($dir . $fileName)) {
                $sysFile = new SysFiles();
                $sysFile->object_id = $model->id;
                $sysFile->object_type = CanHo::class;
                $sysFile->group_code = 'QD_HUY_BOTRI';
                $sysFile->file_name = $file->name;
                $sysFile->file_path = $dir . $fileName;
                $sysFile->file_ext = $ext;
                $sysFile->file_mime = $file->type;
                $sysFile->file_size = $file->size;
                $sysFile->created_at = date('Y-m-d H:i:s');
                $sysFile->created_by = Yii::$app->user->id ?? null;
                if ($sysFile->save()) {
                    $savedFileCount++;
                }
            }
        }

        if ($savedFileCount === 0) {
            Yii::$app->session->setFlash('danger', 'Tệp đính kèm không đúng định dạng cho phép (PDF, DOC, DOCX, JPG, PNG...).');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $model->qd_khong_sudung = true;
        $model->so_qd_huy_botri = $soQdHuy;
        $model->ngay_qd_huy_botri = $ngayQdHuy;
        $model->lydo_huy_botri = $lydoHuy !== '' ? $lydoHuy : null;
        $model->huy_qd_by = Yii::$app->user->id ?? null;
        $model->huy_qd_at = date('Y-m-d H:i:s');
        $model->save(false);

        $labelCan = $model->ch_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
        $ccTen = $model->chungcu ? (' (' . $model->chungcu->ten_chungcu . ')') : '';
        NotificationService::notifyRoleCodes(
            [AuthService::ROLE_DONVIQUANLY, AuthService::ROLE_QUANLY_CANHO, AuthService::ROLE_SOXAYDUNG],
            'huy_qd_botri',
            "QĐ bố trí không sử dụng nữa: Căn hộ {$labelCan}",
            "UBND P-X đã đánh dấu Căn hộ {$labelCan}{$ccTen} không sử dụng QĐ bố trí nữa (Số VB: {$soQdHuy}). Vui lòng kiểm tra và xác nhận chuyển về Chưa bố trí.",
            Url::to(['/quanly/can-ho/view', 'id' => $model->id]),
            [
                'module' => 'can_ho',
                'ref_table' => 'can_ho',
                'ref_id' => $model->id,
            ]
        );

        Yii::$app->session->setFlash('success', 'Đã ghi nhận trạng thái "Đã có QĐ bố trí nhưng không sử dụng nữa" và gửi thông báo tới TT QLN&GĐXD.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Mục 3 — TT QLN&GĐXD xác nhận chuyển Căn hộ về "Chưa bố trí" & tự động gỡ liên kết đợt đăng ký / bốc thăm cũ.
     */
    public function actionChuyenChuaBotri($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if (!AuthService::canResetChuaBoTri($model)) {
            throw new ForbiddenHttpException('Chỉ TT QLN&GĐXD / Sở Xây dựng mới được phép xác nhận chuyển căn hộ về Chưa bố trí.');
        }
        if (!$request->isPost) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        if (!$model->qd_khong_sudung) {
            Yii::$app->session->setFlash('warning', 'Căn hộ này hiện không ở trạng thái chờ hoàn trả.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $huyByUserId = $model->huy_qd_by;
        $tx = Yii::$app->db->beginTransaction();
        try {
            $model->tiendo_id = 1;
            $model->qd_khong_sudung = false;
            $model->trangthai_boctham = false;
            $model->ngay_boctham = null;
            $model->da_chuyen_hd = false;
            $model->chuyen_hd_at = null;
            $model->chuyen_hd_by = null;
            $model->qd_banhanh_px_id = null;
            $model->qd_banhanh_by = null;
            $model->qd_banhanh_at = null;
            $model->ban_giao_at = null;
            $model->ban_giao_by = null;
            $model->save(false);

            Yii::$app->db->createCommand()->delete('dot_canho', ['canho_id' => $model->id])->execute();
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->session->setFlash('danger', 'Không thể xử lý hoàn trả: ' . $e->getMessage());
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $labelCan = $model->ch_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
        if ($huyByUserId) {
            NotificationService::notifyUsers(
                [(int) $huyByUserId],
                'huy_qd_botri',
                "Đã hoàn trả quỹ: Căn hộ {$labelCan}",
                "TT QLN&GĐXD đã xác nhận chuyển Căn hộ {$labelCan} về trạng thái Chưa bố trí và giải phóng khỏi đợt đăng ký cũ.",
                Url::to(['/quanly/can-ho/view', 'id' => $model->id]),
                ['module' => 'can_ho', 'ref_table' => 'can_ho', 'ref_id' => $model->id]
            );
        }

        Yii::$app->session->setFlash('success', 'Đã chuyển Căn hộ về trạng thái "Chưa bố trí" và tự động giải phóng khỏi Đợt đăng ký / Bốc thăm cũ.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Delete an existing CanHo model (Chỉ Sở XD / TT QLN&GĐXD / Admin).
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if (!AuthService::canEditCanHoCore($model)) {
            throw new ForbiddenHttpException('Bạn không có quyền xóa Căn hộ.');
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isPost) {
                $model->status = 0;
                $model->save(false);
                return [
                    'forcedClose' => true,
                    'redirect' => Url::to(['index'])
                ];
            } else {
                return [
                    'title' => "Xoá Căn hộ #" . $id,
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Xóa', ['class' => 'btn btn-danger float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    public function actionImport()
    {
        if (!AuthService::canEditCanHoCore()) {
            throw new ForbiddenHttpException('Bạn không có quyền Import dữ liệu Căn hộ.');
        }
        $excelTemp = new ExcelTemp();
        $request = Yii::$app->request;
        $results = [];
        $summary = [
            'new' => 0,
            'updated' => 0,
            'error' => 0,
        ];

        if ($request->isPost) {
            $excelTemp->fileupload = UploadedFile::getInstance($excelTemp, 'fileupload');
            if ($excelTemp->validate()) {
                $path = 'uploads/temp/';
                if (!is_dir($path)) {
                    mkdir($path, 0777, true);
                }
                $fileName = time() . '.' . $excelTemp->fileupload->extension;
                $filePath = $path . $fileName;

                if ($excelTemp->fileupload->saveAs($filePath)) {
                    $rows = [];
                    try {
                        $spreadsheet = IOFactory::load($filePath);
                        $sheet = $spreadsheet->getActiveSheet();
                        $rows = $sheet->toArray();
                        array_shift($rows);
                    } catch (\Exception $e) {
                        Yii::$app->session->setFlash('uploadError', 'Lỗi đọc file: ' . $e->getMessage());
                    }

                    if (!empty($rows)) {
                        foreach ($rows as $index => $row) {
                            if (empty($row[0])) continue;

                            $sohieu_can = (string)$row[0];
                            $model = CanHo::findOne(['sohieu_can' => $sohieu_can]);
                            $isNew = false;

                            if (!$model) {
                                $model = new CanHo();
                                $model->sohieu_can = $sohieu_can;
                                $isNew = true;
                            }

                            try {
                                $model->tang = (string)$row[1];
                                $model->khoi = (string)$row[2];
                                $model->dientich = (float)$row[3];
                                $model->dai = (float)$row[4];
                                $model->rong = (float)$row[5];

                                if (!empty($row[6])) {
                                    $dateStr = (string)$row[6];
                                    $timestamp = strtotime(str_replace('/', '-', $dateStr));
                                    if ($timestamp) {
                                        $model->ngay_tiepnhan = date('Y-m-d', $timestamp);
                                    } else {
                                        $model->ngay_tiepnhan = $dateStr;
                                    }
                                } else {
                                    $model->ngay_tiepnhan = null;
                                }

                                if (!empty($row[7])) {
                                    $model->bienban_bangiao = (string)$row[7];
                                }

                                $model->dvci = (string)$row[8];
                                $model->quyetdinh = (string)$row[9];

                                if (isset($row[10])) {
                                    $status = mb_strtolower(trim($row[10]), 'UTF-8');
                                    if (strpos($status, 'Đã phân bổ') !== false) {
                                        $model->trangthaisudung_id = 2;
                                    } elseif (strpos($status, 'Còn trống') !== false) {
                                        $model->trangthaisudung_id = 1;
                                    }
                                }

                                $ghichu = [];
                                if (!empty($row[2])) $ghichu[] = "Block: " . $row[2];
                                if (!empty($row[6])) $ghichu[] = "Ngày tiếp nhận: " . $row[6];
                                if (!empty($row[8])) $ghichu[] = "Đơn vị BG: " . $row[8];
                                if (!empty($row[9])) $ghichu[] = "Pháp lý: " . $row[9];

                                if (!empty($ghichu)) {
                                    $model->ghichu = implode(', ', $ghichu);
                                }

                                if ($model->save()) {
                                    if ($isNew) {
                                        $summary['new']++;
                                        $actionStatus = 'Thêm mới';
                                    } else {
                                        $summary['updated']++;
                                        $actionStatus = 'Cập nhật';
                                    }
                                    $results[] = [
                                        'data' => $model,
                                        'action' => $actionStatus,
                                        'status' => true,
                                        'message' => ''
                                    ];
                                } else {
                                    $summary['error']++;
                                    $results[] = [
                                        'data' => $model,
                                        'action' => $isNew ? 'Thêm mới' : 'Cập nhật',
                                        'status' => false,
                                        'message' => implode(', ', $model->getFirstErrors())
                                    ];
                                }
                            } catch (\Exception $e) {
                                $summary['error']++;
                                $results[] = [
                                    'data' => $model,
                                    'action' => $isNew ? 'Thêm mới' : 'Cập nhật',
                                    'status' => false,
                                    'message' => 'Lỗi dữ liệu: ' . $e->getMessage()
                                ];
                            }
                        }
                    }
                    if (file_exists($filePath)) unlink($filePath);
                }
            } else {
                Yii::$app->session->setFlash('uploadError', 'Lỗi tải file: ' . implode(', ', $excelTemp->getFirstErrors()));
            }
        }

        return $this->render('import', [
            'excelTemp' => $excelTemp,
            'results' => $results,
            'summary' => $summary,
        ]);
    }

    private function handleUpload($model)
    {
        $files = UploadedFile::getInstances($model, 'file_attach');
        if (empty($files)) {
            $files = UploadedFile::getInstancesByName('file_attach');
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        $rejectedFiles = [];

        if (!empty($files)) {
            $path = 'uploads/can-ho/' . $model->id . '/';
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }

            foreach ($files as $file) {
                $ext = strtolower($file->extension);
                $isImageMime = empty($file->type) || strpos(strtolower($file->type), 'image/') === 0;

                if (!in_array($ext, $allowedExtensions) || !$isImageMime) {
                    $rejectedFiles[] = $file->name;
                    continue;
                }

                $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
                if ($file->saveAs($path . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = CanHo::class;
                    $sysFile->group_code = 'CAN_HO_HINHANH';
                    $sysFile->file_name = $file->name;
                    $sysFile->file_path = $path . $fileName;
                    $sysFile->file_ext = $ext;
                    $sysFile->file_mime = $file->type;
                    $sysFile->file_size = $file->size;
                    $sysFile->created_at = date('Y-m-d H:i:s');
                    $sysFile->created_by = Yii::$app->user->id ?? null;
                    $sysFile->save();
                }
            }

            if (!empty($rejectedFiles)) {
                Yii::$app->session->setFlash('warning', 'Các file không đúng định dạng hình ảnh đã bị từ chối: ' . implode(', ', $rejectedFiles));
            }
        }

        $docFiles = UploadedFile::getInstances($model, 'doc_file_attach');
        if (empty($docFiles)) {
            $docFiles = UploadedFile::getInstancesByName('doc_file_attach');
        }

        if (!empty($docFiles)) {
            $docPath = 'uploads/can-ho/' . $model->id . '/docs/';
            if (!is_dir($docPath)) {
                mkdir($docPath, 0777, true);
            }

            foreach ($docFiles as $file) {
                $ext = strtolower($file->extension);
                $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
                if ($file->saveAs($docPath . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = CanHo::class;
                    $sysFile->group_code = 'CAN_HO_TAILIEU';
                    $sysFile->file_name = $file->name;
                    $sysFile->file_path = $docPath . $fileName;
                    $sysFile->file_ext = $ext;
                    $sysFile->file_mime = $file->type;
                    $sysFile->file_size = $file->size;
                    $sysFile->created_at = date('Y-m-d H:i:s');
                    $sysFile->created_by = Yii::$app->user->id ?? null;
                    $sysFile->save();
                }
            }
        }
    }

    public function actionDownloadFile($id)
    {
        $file = SysFiles::findOne($id);
        if ($file) {
            $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path;
            if (file_exists($absoluteFilePath)) {
                return Yii::$app->response->sendFile($absoluteFilePath, $file->file_name);
            }
            if (file_exists($file->file_path)) {
                return Yii::$app->response->sendFile($file->file_path, $file->file_name);
            }
        }
        throw new NotFoundHttpException('File không tồn tại hoặc đã bị xóa.');
    }

    public function actionDeleteFile($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (!AuthService::canEditCanHoCore()) {
            return ['success' => false, 'message' => 'Bạn không có quyền xóa tài liệu này.'];
        }
        $file = SysFiles::findOne($id);
        if ($file && $file->delete()) {
            if (file_exists($file->file_path)) unlink($file->file_path);
            return ['success' => true];
        }
        return ['success' => false, 'message' => 'Lỗi khi xóa file.'];
    }

    /**
     * Xem lộ trình xử lý hồ sơ Căn hộ (Modal AJAX hoặc trang riêng).
     */
    public function actionTimeline($id)
    {
        $model = $this->findModel($id);
        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('/common/_ho_so_timeline', [
                'model' => $model,
                'type' => 'canho',
                'isModal' => true,
            ]);
        }
        return $this->render('/common/_ho_so_timeline', [
            'model' => $model,
            'type' => 'canho',
            'isModal' => false,
        ]);
    }

    /**
     * Finds the CanHo model based on its primary key value (không chặn quyền xem liên phường).
     */
    protected function findModel($id)
    {
        if (($model = CanHo::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
