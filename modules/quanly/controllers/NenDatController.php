<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\NenDatSearch;
use app\modules\quanly\models\ChuHo;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\QdBotriDieuchinh;
use app\modules\quanly\services\NotificationService;
use app\modules\base\BaseController;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use yii\web\UploadedFile;

use app\modules\services\ExportService;

/**
 * NenDatController implements the CRUD actions for NenDat model.
 */
class NenDatController extends BaseController
{
    public $title = "Nền đất";
    public $const = [
        'title' => 'Nền đất',
    ];

    /**
     * Danh sách trường thuộc Card 2 "Quyết định bố trí" do UBND P-X nhập.
     */
    const QD_BOTRI_FIELDS = [
        'ma_qd_botri',
        'da_boithuong_id',
        'da_boithuong',
        'soqd_botri_bandau',
        'ngayqd_botri_bandau',
        'noiqd_botri_bandau',
        'soqd_botri_dieuchinh',
        'ngayqd_botri_dieuchinh',
        'noiqd_botri_dieuchinh',
    ];

    /**
     * Lists all NenDat models (UBND P-X được xem Nền đất trên toàn thành phố).
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new NenDatSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $countNullTiendo = (int) NenDat::find()
            ->where(['status' => 1])
            ->andWhere(['is', 'tiendo_id', null])
            ->count();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'const' => $this->const,
            'countNullTiendo' => $countNullTiendo,
        ]);
    }

    /**
     * Xuất dữ liệu Nền đất ra file Excel (.xlsx) hoặc CSV (.csv)
     */
    public function actionExport()
    {
        $searchModel = new NenDatSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $type = Yii::$app->request->get('type', 'excel');
        if ($type === 'csv') {
            return ExportService::streamExportCsv(
                $dataProvider->query,
                $searchModel->getExportColumns(),
                'Danh_sach_nen_dat'
            );
        }

        return ExportService::streamExportExcel(
            $dataProvider->query,
            $searchModel->getExportColumns(),
            'Danh_sach_nen_dat'
        );
    }

    /**
     * Displays a single NenDat model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $canUpdate = AuthService::canEditNenDatCore($model) || AuthService::canEditNenDatQdBotri($model);
            return [
                'title' => "Nền đất #" . $id,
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
     * Creates a new NenDat model.
     */
    public function actionCreate()
    {
        if (!AuthService::canEditNenDatCore()) {
            throw new ForbiddenHttpException('Bạn không có quyền thêm mới Nền đất (chức năng thuộc UBND Phường/Xã địa bàn hoặc Quản lý nền đất).');
        }

        $request = Yii::$app->request;
        $model = new NenDat();
        $model->tiendo_id = 1; // Mặc định tạo mới là Chưa bố trí

        if ($request->get('khu_tdc_id')) {
            $model->khu_tdc_id = $request->get('khu_tdc_id');
        }
        if ((AuthService::isPhuongxa() || AuthService::isPhuongxaNendat()) && !AuthService::isAdmin() && ($pxId = AuthService::getPhuongxaId())) {
            $model->phuongxa_id = $pxId;
        }

        $canEditCore = true;
        $canEditQd = AuthService::canEditNenDatQdBotri();

        $saved = false;
        if ($request->isPost && $model->load($request->post())) {
            $model->tiendo_id = 1;
            if ((AuthService::isPhuongxa() || AuthService::isPhuongxaNendat()) && !AuthService::isAdmin() && ($pxId = AuthService::getPhuongxaId())) {
                if ($model->khu_tdc_id && ($khu = KhuTdc::findOne($model->khu_tdc_id))) {
                    if ((int) $khu->phuongxa_id !== (int) $pxId) {
                        throw new ForbiddenHttpException('UBND Phường/Xã chỉ được phép thêm mới Nền đất thuộc địa bàn mình.');
                    }
                    $model->phuongxa_id = $khu->phuongxa_id;
                } else {
                    $model->phuongxa_id = $pxId;
                }
            }
            $saved = $model->save();
            if ($saved) {
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForNenDat($model->id, $request->post('ChuHo', []));
                }
                if ($canEditQd && ($request->post('qd_dieuchinh_submitted') !== null || $request->post('QdDieuChinh') !== null)) {
                    QdBotriDieuchinh::saveForObject(QdBotriDieuchinh::TYPE_NEN_DAT, $model->id, $request->post('QdDieuChinh', []));
                }
                $this->uploadFiles($model);
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Thêm mới Nền đất",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'canEditCore' => $canEditCore,
                        'canEditQd' => $canEditQd,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else if ($saved) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Thêm mới Nền đất",
                    'content' => '<span class="text-success">Thêm mới Nền đất thành công</span>',
                    'footer' => Html::a('Tiếp tục thêm mới', ['create'], ['class' => 'btn btn-primary float-start', 'role' => 'modal-remote']) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => "Thêm mới Nền đất",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'canEditCore' => $canEditCore,
                        'canEditQd' => $canEditQd,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            }
        } else {
            if ($saved) {
                return $this->redirect(['index']);
            } else {
                return $this->render('create', [
                    'model' => $model,
                    'canEditCore' => $canEditCore,
                    'canEditQd' => $canEditQd,
                ]);
            }
        }
    }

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
     * Updates an existing NenDat model với phân quyền địa bàn & phân khu (Mục 1) + QĐ điều chỉnh (Mục 5).
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $canEditCore = AuthService::canEditNenDatCore($model);
        $canEditQd = AuthService::canEditNenDatQdBotri($model);

        if (!$canEditCore && !$canEditQd) {
            throw new ForbiddenHttpException('Bạn không có quyền chỉnh sửa Nền đất này.');
        }

        $existingFiles = SysFiles::find()
            ->where(['object_id' => $id])
            ->andWhere(['object_type' => [NenDat::class, 'app\modules\quanly\models\NenDat', 'NenDat']])
            ->andWhere(['or', ['group_code' => 'NEN_DAT_HINHANH'], ['group_code' => null], ['group_code' => '']])
            ->all();

        $existingDocFiles = SysFiles::find()
            ->where(['object_id' => $id])
            ->andWhere(['object_type' => [NenDat::class, 'app\modules\quanly\models\NenDat', 'NenDat']])
            ->andWhere(['group_code' => 'NEN_DAT_TAILIEU'])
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
                    ChuHo::saveForNenDat($model->id, $request->post('ChuHo', []));
                }
                $hasActiveQd = false;
                if ($canEditQd && ($request->post('qd_dieuchinh_submitted') !== null || $request->post('QdDieuChinh') !== null)) {
                    $hasActiveQd = QdBotriDieuchinh::saveForObject(QdBotriDieuchinh::TYPE_NEN_DAT, $model->id, $request->post('QdDieuChinh', []));
                }
                // Nếu Phường/Xã cập nhật lại QĐ ban hành (đính kèm QĐ bổ sung) trên nền đất đã có QĐ/Bàn giao -> trả về "Đã có QĐ bố trí TĐC" & thông báo Phường quản lý vị trí nền đất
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

                    $labelNen = $model->nd_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
                    $khuTen = $model->khuTdc ? (' (' . $model->khuTdc->ten_khu . ')') : '';
                    $wardId = (int) ($model->phuongxa_id ?: ($model->khuTdc ? $model->khuTdc->phuongxa_id : 0));
                    if ($wardId > 0) {
                        NotificationService::notifyWardUsers(
                            $wardId,
                            'hopdong_bangiao',
                            "Cập nhật QĐ bố trí Nền đất {$labelNen}",
                            "UBND Phường/Xã vừa cập nhật/bổ sung Quyết định bố trí cho Nền đất {$labelNen}{$khuTen}. Tiến độ đã chuyển về \"Đã có quyết định bố trí tái định cư\" để phường quản lý rà soát hợp đồng.",
                            Url::to(['/quanlynha/hop-dong/index', 'tab' => 'nendat']),
                            ['module' => 'quanlynha', 'ref_table' => 'nen_dat', 'ref_id' => $model->id, 'exclude_user_id' => $userId]
                        );
                    }
                }
                if ($canEditCore) {
                    $this->uploadFiles($model);
                }
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Cập nhật Nền đất #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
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
                    'title' => "Nền đất #" . $id,
                    'content' => $this->renderAjax('view', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"]) .
                        Html::a('Cập nhật', ['update', 'id' => $id], ['class' => 'btn btn-primary float-start', 'role' => 'modal-remote'])
                ];
            } else {
                return [
                    'title' => "Cập nhật Nền đất #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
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
                Yii::$app->session->setFlash('success', 'Đã lưu thông tin Nền đất.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'existingFiles' => $existingFiles,
                    'existingDocFiles' => $existingDocFiles,
                    'canEditCore' => $canEditCore,
                    'canEditQd' => $canEditQd,
                ]);
            }
        }
    }

    /**
     * Mục 3 — UBND P-X đánh dấu Nền đất "Đã có QĐ bố trí TĐC nhưng không sử dụng nữa".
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
            Yii::$app->session->setFlash('danger', 'Chỉ áp dụng cho Nền đất đang có tiến độ "Đã có quyết định bố trí tái định cư".');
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
        $dir = 'uploads/nen-dat/' . $model->id . '/qd-huy/';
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
                $sysFile->object_type = NenDat::class;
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

        $labelNen = $model->nd_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
        $khuTen = $model->khuTdc ? (' (' . $model->khuTdc->ten_khu . ')') : '';
        $wardId = (int) ($model->phuongxa_id ?: ($model->khuTdc ? $model->khuTdc->phuongxa_id : 0));

        if ($wardId > 0) {
            NotificationService::notifyWardUsers(
                $wardId,
                'huy_qd_botri',
                "QĐ bố trí không sử dụng nữa: Nền đất {$labelNen}",
                "UBND P-X đã đánh dấu Nền đất {$labelNen}{$khuTen} không sử dụng QĐ bố trí nữa (Số VB: {$soQdHuy}). Vui lòng kiểm tra và xác nhận chuyển về Chưa bố trí.",
                Url::to(['/quanly/nen-dat/view', 'id' => $model->id]),
                ['module' => 'nen_dat', 'ref_table' => 'nen_dat', 'ref_id' => $model->id]
            );
        }
        NotificationService::notifyRoleCodes(
            [AuthService::ROLE_QUANLY_NENDAT, AuthService::ROLE_SOXAYDUNG],
            'huy_qd_botri',
            "QĐ bố trí không sử dụng nữa: Nền đất {$labelNen}",
            "UBND P-X đã đánh dấu Nền đất {$labelNen}{$khuTen} không sử dụng QĐ bố trí nữa (Số VB: {$soQdHuy}). Vui lòng kiểm tra và xác nhận chuyển về Chưa bố trí.",
            Url::to(['/quanly/nen-dat/view', 'id' => $model->id]),
            [
                'module' => 'nen_dat',
                'ref_table' => 'nen_dat',
                'ref_id' => $model->id,
                'phuongxa_id' => $wardId,
            ]
        );

        Yii::$app->session->setFlash('success', 'Đã ghi nhận trạng thái "Đã có QĐ bố trí nhưng không sử dụng nữa" và gửi thông báo tới đơn vị quản lý nền đất.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Mục 3 — Đơn vị quản lý nền đất / UBND P-X địa bàn xác nhận chuyển về "Chưa bố trí" & gỡ khỏi đợt cũ.
     */
    public function actionChuyenChuaBotri($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if (!AuthService::canResetChuaBoTri($model)) {
            throw new ForbiddenHttpException('Chỉ UBND Phường/Xã địa bàn quản lý nền đất hoặc Sở Xây dựng mới được phép xác nhận hoàn trả.');
        }
        if (!$request->isPost) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        if (!$model->qd_khong_sudung) {
            Yii::$app->session->setFlash('warning', 'Nền đất này hiện không ở trạng thái chờ hoàn trả.');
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

            Yii::$app->db->createCommand()->delete('dot_nendat', ['nendat_id' => $model->id])->execute();
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->session->setFlash('danger', 'Không thể xử lý hoàn trả: ' . $e->getMessage());
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $labelNen = $model->nd_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
        if ($huyByUserId) {
            NotificationService::notifyUsers(
                [(int) $huyByUserId],
                'huy_qd_botri',
                "Đã hoàn trả quỹ: Nền đất {$labelNen}",
                "Đơn vị quản lý địa bàn đã xác nhận chuyển Nền đất {$labelNen} về trạng thái Chưa bố trí và giải phóng khỏi đợt đăng ký cũ.",
                Url::to(['/quanly/nen-dat/view', 'id' => $model->id]),
                ['module' => 'nen_dat', 'ref_table' => 'nen_dat', 'ref_id' => $model->id]
            );
        }

        Yii::$app->session->setFlash('success', 'Đã chuyển Nền đất về trạng thái "Chưa bố trí" và tự động giải phóng khỏi Đợt đăng ký / Bốc thăm cũ.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Xem lộ trình xử lý hồ sơ Nền đất (Modal AJAX hoặc trang riêng).
     */
    public function actionTimeline($id)
    {
        $model = $this->findModel($id);
        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('/common/_ho_so_timeline', [
                'model' => $model,
                'type' => 'nendat',
                'isModal' => true,
            ]);
        }
        return $this->render('/common/_ho_so_timeline', [
            'model' => $model,
            'type' => 'nendat',
            'isModal' => false,
        ]);
    }

    /**
     * Deletes an existing NenDat model.
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if (!AuthService::canEditNenDatCore($model)) {
            throw new ForbiddenHttpException('Bạn không có quyền xóa Nền đất này.');
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isPost) {
                $model->status = 0;
                $model->save(false);
                return ['forceReload' => '#crud-datatable-pjax'];
            } else {
                return [
                    'title' => "Xoá Nền đất #" . $id,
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

    /**
     * Xử lý tải lên các file hình ảnh
     */
    protected function uploadFiles($model)
    {
        $files = UploadedFile::getInstancesByName('file_attach');
        if (empty($files)) {
            $files = UploadedFile::getInstances($model, 'file_attach');
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        $rejectedFiles = [];

        if (!empty($files)) {
            $path = 'uploads/nen-dat/' . $model->id . '/';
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
                    $sysFile->object_type = NenDat::class;
                    $sysFile->group_code = 'NEN_DAT_HINHANH';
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
            $docPath = 'uploads/nen-dat/' . $model->id . '/docs/';
            if (!is_dir($docPath)) {
                mkdir($docPath, 0777, true);
            }

            foreach ($docFiles as $file) {
                $ext = strtolower($file->extension);
                $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
                if ($file->saveAs($docPath . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = NenDat::class;
                    $sysFile->group_code = 'NEN_DAT_TAILIEU';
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
        if (!AuthService::canEditNenDatCore()) {
            return ['success' => false, 'message' => 'Bạn không có quyền xóa tệp này.'];
        }
        $file = SysFiles::findOne($id);
        if (!$file) {
            return ['success' => false, 'message' => 'File không tồn tại.'];
        }

        $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path;
        if (file_exists($absoluteFilePath)) {
            if (!unlink($absoluteFilePath)) {
                return ['success' => false, 'message' => 'Không thể xóa file vật lý.'];
            }
        }
        return ['success' => $file->delete(), 'message' => 'Lỗi khi xóa file khỏi cơ sở dữ liệu.'];
    }

    /**
     * Finds the NenDat model based on its primary key value (không chặn quyền xem liên phường).
     */
    protected function findModel($id)
    {
        if (($model = NenDat::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
