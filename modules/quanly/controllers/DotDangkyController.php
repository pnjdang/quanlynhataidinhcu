<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\DotDangky;
use app\modules\quanly\models\DotDangkySearch;
use app\modules\quanly\models\CanHoSearch;
use app\modules\quanly\models\NenDatSearch;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\ChuHo;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\HoDan;
use app\modules\quanly\models\DuAn;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\KhuTdc;
use app\modules\base\ExcelTemp;
use app\modules\base\BaseController;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\UploadedFile;
use app\modules\commons\models\SysFiles;
use app\modules\services\AuthService;
use app\modules\services\QuytrinhService;
use app\modules\quanly\models\QdBotriDieuchinh;
use app\modules\quanly\services\NotificationService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use yii\data\ActiveDataProvider;

/**
 * DotDangkyController implements the CRUD actions for DotDangky model.
 */
class DotDangkyController extends BaseController
{

    public $title = "Đợt đăng ký";

    /**
     * Xác định người dùng đang thao tác từ phân hệ Phường/Xã hay Quản trị đợt đăng ký,
     * lưu giữ ngữ cảnh để nút Quay lại / Breadcrumb không bị lạc khỏi /phuongxa/duan-dtc/index.
     */
    public function isFromPhuongXa()
    {
        $req = Yii::$app->request;
        $fromParam = $req->get('from', $req->post('from'));
        if ($fromParam === 'phuongxa') {
            Yii::$app->session->set('dot_dangky_from_ctx', 'phuongxa');
            return true;
        }
        if ($fromParam === 'quanly') {
            Yii::$app->session->set('dot_dangky_from_ctx', 'quanly');
            return false;
        }
        if (!AuthService::isAdmin() && AuthService::getPhuongxaId() > 0) {
            return true;
        }
        $ref = (string) ($req->referrer ?? '');
        if ($ref !== '' && strpos($ref, '/phuongxa/duan-dtc') !== false) {
            Yii::$app->session->set('dot_dangky_from_ctx', 'phuongxa');
            return true;
        }
        if ($ref !== '' && strpos($ref, '/quanly/dot-dangky/index') !== false) {
            Yii::$app->session->set('dot_dangky_from_ctx', 'quanly');
            return false;
        }
        return Yii::$app->session->get('dot_dangky_from_ctx') === 'phuongxa';
    }

    public function getBackListUrl()
    {
        return $this->isFromPhuongXa() ? ['/phuongxa/duan-dtc/index'] : ['index'];
    }

    public function getBackListLabel()
    {
        return $this->isFromPhuongXa() ? 'Dự án & Đợt đăng ký TĐC' : 'Danh sách đợt đăng ký';
    }

    public function withContextParams(array $params = [])
    {
        if ($this->isFromPhuongXa()) {
            $params['from'] = 'phuongxa';
        }
        return $params;
    }

    /**
     * Lists all DotDangky models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DotDangkySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Lọc dữ liệu nếu là tài khoản Phường/Xã (và không phải Admin)
        if (!AuthService::isAdmin() && ($phuongxaId = AuthService::getPhuongxaId())) {
            $dataProvider->query->innerJoin('duantdc_px', 'duantdc_px.duan_id = dot_dangky.duan_id')
                ->andWhere([
                    'duantdc_px.phuongxa_id' => $phuongxaId,
                    'duantdc_px.status' => 1
                ]);
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    /**
     * Displays a single DotDangky model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->isFromPhuongXa();

        $canHos = CanHo::find()
            ->alias('ch')
            ->innerJoin('dot_canho dc', 'dc.canho_id = ch.id')
            ->with(['chungcu', 'tiendo', 'qdDieuChinhs'])
            ->where(['dc.dot_id' => $id])
            ->orderBy(['ch.chungcu_id' => SORT_ASC, 'ch.khoi' => SORT_ASC, 'ch.tang' => SORT_ASC, 'ch.sohieu_can' => SORT_ASC])
            ->all();

        $nenDats = NenDat::find()
            ->alias('nd')
            ->innerJoin('dot_nendat dn', 'dn.nendat_id = nd.id')
            ->with(['khuTdc', 'tiendo', 'qdDieuChinhs'])
            ->where(['dn.dot_id' => $id])
            ->orderBy(['nd.khu_tdc_id' => SORT_ASC, 'nd.sohieu_can' => SORT_ASC])
            ->all();

        $units = [];
        foreach ($canHos as $ch) {
            $qds = $ch->qdDieuChinhs ?? [];
            $soQd = !empty($qds) ? $qds[0]->so_qd : ($ch->quyetdinh ?: $ch->soqd_botri_bandau);
            $units[] = [
                'type' => 'canho',
                'id' => $ch->id,
                'code' => $ch->sohieu_can ?: ('Căn #' . $ch->id),
                'building' => $ch->chungcu ? $ch->chungcu->ten_chungcu : '-',
                'sub_info' => 'Khối ' . ($ch->khoi ?: '-') . ' / Tầng ' . ($ch->tang ?: '-'),
                'dientich' => $ch->dientich,
                'giatri_hd' => $ch->giatri_hd,
                'chuho' => $ch->chuho_1,
                'is_boctham' => self::toBool($ch->trangthai_boctham),
                'tiendo_id' => (int) ($ch->tiendo_id ?: 1),
                'tiendo_name' => $ch->tiendo ? $ch->tiendo->ten : 'Chưa bố trí',
                'so_qd' => $soQd,
                'view_url' => \yii\helpers\Url::to(['/quanly/can-ho/view', 'id' => $ch->id]),
            ];
        }
        foreach ($nenDats as $nd) {
            $subInfo = [];
            if (!empty($nd->khoi)) $subInfo[] = 'Khối ' . $nd->khoi;
            if (!empty($nd->soto_bando) || !empty($nd->sothua)) {
                $subInfo[] = 'Thửa ' . ($nd->sothua ?: '-') . '/Tờ ' . ($nd->soto_bando ?: '-');
            }
            $qds = $nd->qdDieuChinhs ?? [];
            $soQd = !empty($qds) ? $qds[0]->so_qd : ($nd->soqd_botri_bandau ?: $nd->quyetdinh);
            $units[] = [
                'type' => 'nendat',
                'id' => $nd->id,
                'code' => $nd->sohieu_can ?: ('Nền #' . $nd->id),
                'building' => $nd->khuTdc ? $nd->khuTdc->ten_khu : '-',
                'sub_info' => !empty($subInfo) ? implode(' - ', $subInfo) : '-',
                'dientich' => $nd->dientich,
                'giatri_hd' => $nd->giatri_hd,
                'chuho' => $nd->chuho_1,
                'is_boctham' => self::toBool($nd->trangthai_boctham),
                'tiendo_id' => (int) ($nd->tiendo_id ?: 1),
                'tiendo_name' => $nd->tiendo ? $nd->tiendo->ten : 'Chưa bố trí',
                'so_qd' => $soQd,
                'view_url' => \yii\helpers\Url::to(['/quanly/nen-dat/view', 'id' => $nd->id]),
            ];
        }

        return $this->render('view', [
            'model' => $model,
            'units' => $units,
        ]);
    }

    /**
     * Creates a new DotDangky model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($duan_id = null)
    {
        $request = Yii::$app->request;
        $model = new DotDangky();
        $duan = null;
        $existingFiles = [];

        if ($duan_id) {
            $duan = DuanDtc::findOne($duan_id);
            if (!$duan) {
                throw new NotFoundHttpException('Dự án không tồn tại.');
            }
            $model->duan_id = $duan->id;

            // Kiểm tra ràng buộc ngay nếu truy cập qua link có truyền sẵn dự án
            $model->validateDuanHopLe('duan_id', []);
            if ($model->hasErrors('duan_id')) {
                Yii::$app->session->setFlash('danger', $model->getFirstError('duan_id'));
                if (!Yii::$app->request->isAjax) {
                    return $this->redirect(Yii::$app->request->referrer ?: ['/quanly/dot-dangky/index']);
                } else {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                    return [
                        'forceReload' => false,
                        'title' => 'Lỗi',
                        'content' => '<div class="alert alert-danger">' . $model->getFirstError('duan_id') . '</div>',
                        'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                    ];
                }
            }
        }

        if ($request->isPost && $model->load($request->post()) && $model->save()) {
            $files = UploadedFile::getInstancesByName('file_attach');
            if (!empty($files)) {
                $path = 'uploads/dot-dang-ky/' . $model->id . '/';
                if (!is_dir($path)) mkdir($path, 0777, true);

                foreach ($files as $file) {
                    $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                    if ($file->saveAs($path . $fileName)) {
                        $sysFile = new SysFiles();
                        $sysFile->object_id = $model->id;
                        $sysFile->object_type = DotDangky::class;
                        $sysFile->group_code = 'DOT_DANG_KY_TAILIEU';
                        $sysFile->file_name = $file->name;
                        $sysFile->file_path = $path . $fileName;
                        $sysFile->file_ext = $file->extension;
                        $sysFile->file_mime = $file->type;
                        $sysFile->file_size = $file->size;
                        $sysFile->created_at = date('Y-m-d H:i:s');
                        $sysFile->created_by = Yii::$app->user->id ?? null;
                        $sysFile->save();
                    }
                }
            }
            try {
                \app\modules\quanly\services\NotificationService::notifyByType(
                    'dot_dangky_moi',
                    'Đợt đăng ký mới: ' . ($model->ten ?: ('#' . $model->id)),
                    'Vừa khởi tạo đợt đăng ký tái định cư mới.',
                    Url::to(['/quanly/dot-dangky/view', 'id' => $model->id]),
                    [
                        'module' => 'dot_dangky',
                        'ref_table' => 'dot_dangky',
                        'ref_id' => $model->id,
                        'exclude_user_id' => Yii::$app->user->id ?? null,
                    ]
                );
            } catch (\Throwable $e) {
            }
            Yii::$app->session->setFlash('success', 'Tạo đợt đăng ký thành công.');
            if ($request->post('save-and-exit')) {
                return $this->redirect($this->getBackListUrl());
            }
            return $this->redirect($this->withContextParams(['/quanly/dot-dangky/select-ccktdc', 'id' => $model->id]));
        }

        return $this->render('@app/modules/quanly/views/dot-dangky/create', [
            'model' => $model,
            'duan' => $duan,
            'existingFiles' => $existingFiles,
            'fromPhuongXa' => $this->isFromPhuongXa(),
        ]);
    }

    public function actionSelectHodan($id)
    {
        $model = $this->findModel($id);
        $excelTemp = new ExcelTemp();

        // Lấy danh sách hộ dân đã có trong đợt này
        $existingData = [];
        $hoDans = HoDan::find()
            ->innerJoin('dot_hodan', 'dot_hodan.hodan_id = ho_dan.id')
            ->where(['dot_hodan.dot_id' => $id])
            ->all();

        foreach ($hoDans as $hd) {
            // Tái tạo mảng raw_data để tương thích với logic lưu (nếu người dùng nhấn Lưu lại)
            $row = [
                0 => $hd->ma_hs,
                1 => $hd->ten,
                2 => $hd->cccd,
                3 => $hd->diachi_thuongtru,
                4 => $hd->diachi_giaitoa,
                5 => $hd->giaitoa_id,
                6 => $hd->vitridat_id,
                7 => $hd->mota_vitri,
                8 => $hd->tong_dt_thuhoi,
                9 => $hd->dt_dat_o,
                10 => $hd->dt_dat_nn,
                11 => $hd->dt_dat_khac,
                12 => $hd->giatri_bt_dat_o,
                13 => $hd->tong_giatri_bt_dat,
                14 => $hd->tong_dt_xaydung,
                15 => $hd->dt_nha,
                16 => $hd->dt_congtrinh_khac,
                17 => $hd->dt_san,
                18 => $hd->tong_giatri_bt_ht,
                19 => $hd->hoso_id,
                20 => $hd->tieuchuan_tdc,
            ];

            $dataItem = $hd->attributes;
            $dataItem['raw_data'] = json_encode($row);
            $existingData[] = $dataItem;
        }

        return $this->render('select_hodan', [
            'model' => $model,
            'excelTemp' => $excelTemp,
            'existingData' => $existingData,
        ]);
    }

    public function actionPreviewImport()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $excelTemp = new ExcelTemp();
        $excelTemp->fileupload = UploadedFile::getInstance($excelTemp, 'fileupload');

        if ($excelTemp->validate()) {
            $path = 'uploads/temp/';
            if (!is_dir($path)) mkdir($path, 0777, true);
            $fileName = time() . '.' . $excelTemp->fileupload->extension;
            $filePath = $path . $fileName;

            if ($excelTemp->fileupload->saveAs($filePath)) {
                try {
                    $spreadsheet = IOFactory::load($filePath);
                    $sheet = $spreadsheet->getActiveSheet();
                    $rows = $sheet->toArray();
                    // Remove headers (2 rows)
                    array_shift($rows);
                    array_shift($rows);

                    $data = [];
                    foreach ($rows as $index => $row) {
                        if (empty($row[0])) continue;
                        $data[] = [
                            'index' => $index,
                            'ma_hs' => (string)$row[0],
                            'ten' => $row[1] ?? null,
                            'cccd' => $row[2] ?? null,
                            'diachi_thuongtru' => $row[3] ?? null,
                            'diachi_giaitoa' => $row[4] ?? null,
                            'giaitoa_id' => $row[5] ?? null,
                            'vitridat_id' => $row[6] ?? null,
                            'mota_vitri' => $row[7] ?? null,
                            'tong_dt_thuhoi' => $row[8] ?? null,
                            'dt_dat_o' => $row[9] ?? null,
                            'dt_dat_nn' => $row[10] ?? null,
                            'dt_dat_khac' => $row[11] ?? null,
                            'giatri_bt_dat_o' => $row[12] ?? null,
                            'tong_giatri_bt_dat' => $row[13] ?? null,
                            'tong_dt_xaydung' => $row[14] ?? null,
                            'dt_nha' => $row[15] ?? null,
                            'dt_congtrinh_khac' => $row[16] ?? null,
                            'dt_san' => $row[17] ?? null,
                            'tong_giatri_bt_ht' => $row[18] ?? null,
                            'hoso_id' => $row[19] ?? null,
                            'tieuchuan_tdc' => $row[20] ?? null,

                            'raw_data' => json_encode($row) // Lưu dữ liệu gốc để xử lý sau
                        ];
                    }
                    if (file_exists($filePath)) unlink($filePath);

                    return ['success' => true, 'data' => $data];
                } catch (\Exception $e) {
                    return ['success' => false, 'error' => $e->getMessage()];
                }
            }
        }
        return ['success' => false, 'error' => implode(', ', $excelTemp->getFirstErrors())];
    }

    public function actionSaveSelectHodan($id)
    {
        $dotDangky = $this->findModel($id);
        $request = Yii::$app->request;
        if ($request->isPost) {
            $selection = $request->post('selection', []);
            $hoDans = $request->post('HoDan', []);
            $count = 0;
            $errors = [];
            $processedIds = [];

            foreach ($selection as $index) {
                if (isset($hoDans[$index])) {
                    $data = $hoDans[$index];
                    $row = json_decode($data['raw_data'], true);

                    if (!$row) continue;

                    $ma_hs = (string)$row[0];
                    $model = HoDan::findOne(['ma_hs' => $ma_hs]);
                    if (!$model) {
                        $model = new HoDan();
                        $model->ma_hs = $ma_hs;
                    }

                    // if ($dotDangky->duan_id) {
                    //     $model->duan_id = $dotDangky->duan_id;
                    // }

                    // Map dữ liệu từ row excel vào model
                    $model->ten = $row[1] ?? null;
                    $model->cccd = $row[2] ?? null;
                    $model->diachi_thuongtru = $row[3] ?? null;
                    $model->diachi_giaitoa = $row[4] ?? null;
                    $model->giaitoa_id = $row[5] ?? null;
                    $model->vitridat_id = $row[6] ?? null;
                    $model->mota_vitri = $row[7] ?? null;
                    $model->tong_dt_thuhoi = $this->parseNumber($row[8] ?? null);
                    $model->dt_dat_o = $this->parseNumber($row[9] ?? null);
                    $model->dt_dat_nn = $this->parseNumber($row[10] ?? null);
                    $model->dt_dat_khac = $this->parseNumber($row[11] ?? null);
                    $model->giatri_bt_dat_o = $this->parseNumber($row[12] ?? null);
                    $model->tong_giatri_bt_dat = $this->parseNumber($row[13] ?? null);
                    $model->tong_dt_xaydung = $this->parseNumber($row[14] ?? null);
                    $model->dt_nha = $this->parseNumber($row[15] ?? null);
                    $model->dt_congtrinh_khac = $this->parseNumber($row[16] ?? null);
                    $model->dt_san = $this->parseNumber($row[17] ?? null);
                    $model->tong_giatri_bt_ht = $this->parseNumber($row[18] ?? null);
                    $model->hoso_id = $row[19] ?? null;
                    $model->tieuchuan_tdc = $row[20] ?? null;

                    if ($model->save()) {
                        $count++;
                        $processedIds[] = $model->id;
                        // Lưu vào bảng trung gian dot_hodan
                        $exists = (new \yii\db\Query())
                            ->from('dot_hodan')
                            ->where([
                                'dot_id' => $dotDangky->id,
                                'hodan_id' => $model->id
                            ])
                            ->exists();
                        if (!$exists) {
                            Yii::$app->db->createCommand()->insert('dot_hodan', [
                                'dot_id' => $dotDangky->id,
                                'hodan_id' => $model->id,
                            ])->execute();
                        }
                    } else {
                        $errors[] = "MHS $ma_hs: " . implode(', ', $model->getFirstErrors());
                    }
                }
            }

            // Xóa các hộ dân không được chọn (hoặc đã bỏ chọn) khỏi đợt này
            if (!empty($processedIds)) {
                Yii::$app->db->createCommand()
                    ->delete('dot_hodan', [
                        'AND',
                        ['dot_id' => $id],
                        ['NOT IN', 'hodan_id', $processedIds]
                    ])
                    ->execute();
            } else {
                Yii::$app->db->createCommand()->delete('dot_hodan', ['dot_id' => $id])->execute();
            }

            Yii::$app->session->setFlash('success', "Đã lưu thành công $count hộ dân.");
            return $this->redirect(['select-ccktdc', 'id' => $id]);
        }
        return $this->redirect(['select-hodan', 'id' => $id]);
    }

    public function actionSelectCcktdc($id)
    {
        $model = $this->findModel($id);
        $this->isFromPhuongXa();
        $duan = $model->duanDtc;
        $isDuanDacBiet = $duan && ($duan->truonghop_dacbiet === true || $duan->truonghop_dacbiet === 't' || $duan->truonghop_dacbiet == 1 || $duan->truonghop_dacbiet === '1');

        $currentDotCanhoSubQuery = (new \yii\db\Query())
            ->select('canho_id')
            ->from('dot_canho')
            ->where(['dot_id' => $id]);

        $currentDotNendatSubQuery = (new \yii\db\Query())
            ->select('nendat_id')
            ->from('dot_nendat')
            ->where(['dot_id' => $id]);

        // Lấy danh sách Chung cư có căn hộ trống (tối ưu hóa INNER JOIN Group By)
        $subQueryCanHo = (new \yii\db\Query())
            ->select(['chungcu_id', 'COUNT(*) as count_trong'])
            ->from('can_ho')
            ->where(['tiendo_id' => 1, 'status' => 1])
            ->andWhere('trangthai_boctham IS NOT TRUE');

        $subQueryCanHo->andWhere([
            'OR',
            new \yii\db\Expression('trangthai_dacbiet IS NOT TRUE'),
            ['id' => $currentDotCanhoSubQuery]
        ]);
        $subQueryCanHo->groupBy('chungcu_id');

        $chungCus = ChungCu::find()
            ->select([
                'id' => 'chung_cu.id',
                'ten' => 'chung_cu.ten_chungcu',
                'diachi' => 'chung_cu.diachi',
                'lat' => 'chung_cu.lat',
                'long' => 'chung_cu.long',
                'type' => new \yii\db\Expression("'Chung cư'"),
                'prefix' => new \yii\db\Expression("'cc_'"),
                'count_trong' => 'sq_count.count_trong'
            ])
            ->innerJoin(['sq_count' => $subQueryCanHo], 'sq_count.chungcu_id = chung_cu.id')
            ->where(['chung_cu.status' => 1])
            ->asArray()
            ->all();

        // Lấy danh sách Khu TĐC có nền đất trống (tối ưu hóa INNER JOIN Group By)
        $subQueryNenDat = (new \yii\db\Query())
            ->select(['khu_tdc_id', 'COUNT(*) as count_trong'])
            ->from('nen_dat')
            ->where(['tiendo_id' => 1, 'status' => 1])
            ->andWhere('trangthai_boctham IS NOT TRUE');

        $subQueryNenDat->andWhere([
            'OR',
            new \yii\db\Expression('trangthai_dacbiet IS NOT TRUE'),
            ['id' => $currentDotNendatSubQuery]
        ]);
        $subQueryNenDat->groupBy('khu_tdc_id');

        $khuTdcs = KhuTdc::find()
            ->select([
                'id' => 'khu_tdc.id',
                'ten' => 'khu_tdc.ten_khu',
                'diachi' => 'khu_tdc.diachi',
                'lat' => 'khu_tdc.lat',
                'long' => 'khu_tdc.long',
                'type' => new \yii\db\Expression("'Khu TĐC'"),
                'prefix' => new \yii\db\Expression("'kt_'"),
                'count_trong' => 'sq_count.count_trong'
            ])
            ->innerJoin(['sq_count' => $subQueryNenDat], 'sq_count.khu_tdc_id = khu_tdc.id')
            ->where(['khu_tdc.status' => 1])
            ->asArray()
            ->all();

        $allData = array_merge($chungCus, $khuTdcs);

        // Lấy số lượng căn hộ / nền đất đã chọn của đợt này theo từng chung cư / khu TĐC
        $selectedCanhoCounts = (new \yii\db\Query())
            ->select(['ch.chungcu_id', 'COUNT(*) as cnt'])
            ->from('dot_canho dc')
            ->innerJoin('can_ho ch', 'dc.canho_id = ch.id')
            ->where(['dc.dot_id' => $id])
            ->groupBy('ch.chungcu_id')
            ->indexBy('chungcu_id')
            ->column();

        $selectedNendatCounts = (new \yii\db\Query())
            ->select(['nd.khu_tdc_id', 'COUNT(*) as cnt'])
            ->from('dot_nendat dn')
            ->innerJoin('nen_dat nd', 'dn.nendat_id = nd.id')
            ->where(['dn.dot_id' => $id])
            ->groupBy('nd.khu_tdc_id')
            ->indexBy('khu_tdc_id')
            ->column();

        // Gán prefix vào ID cho GridView selection và tính toán trạng thái
        $selectedIds = [];
        foreach ($allData as &$item) {
            $item['grid_id'] = $item['prefix'] . $item['id'];
            if ($item['type'] === 'Chung cư') {
                $item['count_selected'] = (int)($selectedCanhoCounts[$item['id']] ?? 0);
            } else {
                $item['count_selected'] = (int)($selectedNendatCounts[$item['id']] ?? 0);
            }

            if ($item['count_selected'] > 0 && $item['count_selected'] >= (int)$item['count_trong']) {
                $item['selection_mode'] = 'all';
                $selectedIds[] = $item['grid_id'];
            } elseif ($item['count_selected'] > 0) {
                $item['selection_mode'] = 'custom';
                $selectedIds[] = $item['grid_id'];
            } else {
                $item['selection_mode'] = 'none';
            }
        }
        unset($item);

        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $allData,
            'pagination' => false,
            'sort' => [
                'attributes' => ['ten', 'type', 'count_trong'],
            ],
        ]);

        $theotuyen = $duan ? (bool)$duan->theotuyen : false;
        $duanLat = $duan ? $duan->lat : null;
        $duanLng = $duan ? $duan->long : null;

        if ($duan && (!$duanLat || !$duanLng)) {
            $centroid = (new \yii\db\Query())
                ->select(['ST_Y(ST_Centroid(geom)) as lat', 'ST_X(ST_Centroid(geom)) as lng'])
                ->from('duan_dtc')
                ->where(['id' => $duan->id])
                ->one();
            if ($centroid && $centroid['lat'] && $centroid['lng']) {
                $duanLat = $centroid['lat'];
                $duanLng = $centroid['lng'];
            }
        }

        return $this->render('select_ccktdc', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'selectedIds' => $selectedIds,
            'allData' => $allData,
            'theotuyen' => $theotuyen,
            'duanLat' => $duanLat,
            'duanLng' => $duanLng,
            'isDuanDacBiet' => $isDuanDacBiet,
        ]);
    }

    /**
     * AJAX lấy danh sách căn hộ / nền đất của một Chung cư hoặc Khu TĐC
     */
    public function actionGetUnits($grid_id, $dot_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = $this->findModel($dot_id);
        $duan = $model->duanDtc;
        $isDuanDacBiet = $duan && ($duan->truonghop_dacbiet === true || $duan->truonghop_dacbiet === 't' || $duan->truonghop_dacbiet == 1 || $duan->truonghop_dacbiet === '1');

        $prefix = substr($grid_id, 0, 3);
        $buildingId = (int)substr($grid_id, 3);

        if ($prefix === 'cc_') {
            $selectedCanhoIds = (new \yii\db\Query())
                ->select('canho_id')
                ->from('dot_canho')
                ->where(['dot_id' => $dot_id])
                ->column();
            $selectedMap = array_flip($selectedCanhoIds);

            $query = CanHo::find()
                ->select([
                    'id', 'sohieu_can', 'khoi', 'tang', 'dientich', 
                    'giatri_hd', 'tinhtrangvatly_id'
                ])
                ->with(['tinhtrangvatly'])
                ->where(['chungcu_id' => $buildingId, 'status' => 1])
                ->andWhere([
                    'OR',
                    ['tiendo_id' => 1],
                    ['id' => $selectedCanhoIds]
                ])
                ->andWhere('trangthai_boctham IS NOT TRUE');

            $query->andWhere([
                'OR',
                new \yii\db\Expression('trangthai_dacbiet IS NOT TRUE'),
                ['id' => $selectedCanhoIds]
            ]);

            $units = $query
                ->orderBy(['khoi' => SORT_ASC, 'tang' => SORT_ASC, 'sohieu_can' => SORT_ASC])
                ->asArray()
                ->all();

            $unitIds = array_map(function ($x) { return (int) $x['id']; }, $units);
            $otherDotsMap = $this->fetchOtherDotSelections($unitIds, 'canho', (int) $dot_id);

            $data = [];
            foreach ($units as $u) {
                $uid = (int) $u['id'];
                $otherDots = $otherDotsMap[$uid] ?? [];
                $data[] = [
                    'id' => $uid,
                    'code' => $u['sohieu_can'] ?: ('Căn #' . $uid),
                    'sub_info' => 'Khối ' . ($u['khoi'] ?: '-') . ' / Tầng ' . ($u['tang'] ?: '-'),
                    'dientich' => $u['dientich'] ? number_format($u['dientich'], 1) . ' m²' : '-',
                    'tinhtrang' => isset($u['tinhtrangvatly']['ten']) ? $u['tinhtrangvatly']['ten'] : '-',
                    'gia' => $u['giatri_hd'] ? number_format($u['giatri_hd'], 0, ',', '.') . ' đ' : '-',
                    'is_selected' => isset($selectedMap[$uid]),
                    'other_dots_count' => count($otherDots),
                    'other_dots' => $otherDots,
                ];
            }

            return [
                'success' => true,
                'type' => 'cc',
                'type_label' => 'căn hộ',
                'grid_id' => $grid_id,
                'units' => $data,
            ];
        } elseif ($prefix === 'kt_') {
            $selectedNendatIds = (new \yii\db\Query())
                ->select('nendat_id')
                ->from('dot_nendat')
                ->where(['dot_id' => $dot_id])
                ->column();
            $selectedMap = array_flip($selectedNendatIds);

            $query = NenDat::find()
                ->select([
                    'id', 'sohieu_can', 'soto_bando', 'sothua', 'khoi',
                    'dientich', 'giatri_hd', 'trangthaiphaply_id'
                ])
                ->with(['trangthaiphaply'])
                ->where(['khu_tdc_id' => $buildingId, 'status' => 1])
                ->andWhere([
                    'OR',
                    ['tiendo_id' => 1],
                    ['id' => $selectedNendatIds]
                ])
                ->andWhere('trangthai_boctham IS NOT TRUE');

            $query->andWhere([
                'OR',
                new \yii\db\Expression('trangthai_dacbiet IS NOT TRUE'),
                ['id' => $selectedNendatIds]
            ]);

            $units = $query
                ->orderBy(['sohieu_can' => SORT_ASC])
                ->asArray()
                ->all();

            $unitIds = array_map(function ($x) { return (int) $x['id']; }, $units);
            $otherDotsMap = $this->fetchOtherDotSelections($unitIds, 'nendat', (int) $dot_id);

            $data = [];
            foreach ($units as $u) {
                $uid = (int) $u['id'];
                $otherDots = $otherDotsMap[$uid] ?? [];
                $code = $u['sohieu_can'] ?: ('Nền #' . $uid);
                $subInfo = [];
                if (!empty($u['khoi'])) $subInfo[] = 'Khối ' . $u['khoi'];
                if (!empty($u['soto_bando']) || !empty($u['sothua'])) {
                    $subInfo[] = 'Thửa ' . ($u['sothua'] ?: '-') . '/Tờ ' . ($u['soto_bando'] ?: '-');
                }
                $data[] = [
                    'id' => $uid,
                    'code' => $code,
                    'sub_info' => !empty($subInfo) ? implode(' - ', $subInfo) : '-',
                    'dientich' => $u['dientich'] ? number_format($u['dientich'], 1) . ' m²' : '-',
                    'tinhtrang' => isset($u['trangthaiphaply']['ten']) ? $u['trangthaiphaply']['ten'] : '-',
                    'gia' => $u['giatri_hd'] ? number_format($u['giatri_hd'], 0, ',', '.') . ' đ' : '-',
                    'is_selected' => isset($selectedMap[$uid]),
                    'other_dots_count' => count($otherDots),
                    'other_dots' => $otherDots,
                ];
            }

            return [
                'success' => true,
                'type' => 'kt',
                'type_label' => 'nền đất',
                'grid_id' => $grid_id,
                'units' => $data,
            ];
        }

        return ['success' => false, 'message' => 'Loại không hợp lệ'];
    }

    /**
     * Lấy danh sách các Đợt đăng ký / Dự án ĐTC khác (đang hoạt động) đã chọn trùng từng căn hộ/nền đất.
     * Thực hiện 1 truy vấn gộp duy nhất cho toàn bộ danh sách ID trong tòa nhà / khu TĐC.
     */
    private function fetchOtherDotSelections(array $unitIds, string $type, int $currentDotId): array
    {
        if (empty($unitIds)) {
            return [];
        }
        $joinTable = ($type === 'nendat') ? 'dot_nendat' : 'dot_canho';
        $fkCol = ($type === 'nendat') ? 'nendat_id' : 'canho_id';

        $rows = (new \yii\db\Query())
            ->select([
                'unit_id' => 'j.' . $fkCol,
                'dot_id' => 'd.id',
                'dot_ten' => 'd.ten',
                'dot_thoihan' => 'd.thoihan',
                'duan_id' => 'da.id',
                'duan_ma' => 'da.ma',
                'duan_ten' => 'da.ten',
                'duan_dacbiet' => 'da.truonghop_dacbiet',
                'phuongxa_ten' => new \yii\db\Expression('COALESCE(px_da.ten, px_u.ten)'),
                'selected_at' => 'j.created_at',
            ])
            ->from($joinTable . ' j')
            ->innerJoin('dot_dangky d', 'd.id = j.dot_id AND d.status = 1 AND d.id <> :curDot', [':curDot' => $currentDotId])
            ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
            ->leftJoin('phuongxa px_da', 'px_da.id = da.phuongxa_id')
            ->leftJoin('auth_user u', 'u.id = d.created_by')
            ->leftJoin('phuongxa px_u', 'px_u.id = u.phuongxa_id')
            ->where(['j.' . $fkCol => $unitIds])
            ->andWhere(['or', ['j.status' => 1], ['j.status' => null]])
            ->orderBy(['j.created_at' => SORT_DESC, 'd.id' => SORT_DESC])
            ->all();

        $map = [];
        foreach ($rows as $r) {
            $uid = (int) $r['unit_id'];
            $dotId = (int) $r['dot_id'];
            if (!isset($map[$uid])) {
                $map[$uid] = [];
            }
            if (isset($map[$uid][$dotId])) {
                continue;
            }
            $thoihanFmt = !empty($r['dot_thoihan']) ? date('d/m/Y', strtotime($r['dot_thoihan'])) : '-';
            $selectedAtFmt = !empty($r['selected_at']) ? date('d/m/Y', strtotime($r['selected_at'])) : '-';
            $map[$uid][$dotId] = [
                'dot_id' => $dotId,
                'dot_ten' => $r['dot_ten'] ?: ('Đợt #' . $dotId),
                'dot_thoihan' => $thoihanFmt,
                'duan_id' => (int) $r['duan_id'],
                'duan_ma' => $r['duan_ma'] ?: '',
                'duan_ten' => $r['duan_ten'] ?: ('Dự án #' . $r['duan_id']),
                'duan_dacbiet' => in_array($r['duan_dacbiet'], [true, 't', 1, '1'], true),
                'phuongxa_ten' => $r['phuongxa_ten'] ?: 'Chưa xác định',
                'selected_at' => $selectedAtFmt,
                'duan_url' => Url::to(['/quanly/duan-dtc/view', 'id' => (int) $r['duan_id']]),
                'dot_url' => Url::to(['/quanly/dot-dangky/view', 'id' => $dotId]),
            ];
        }

        foreach ($map as $uid => $byDot) {
            $map[$uid] = array_values($byDot);
        }
        return $map;
    }

    public function actionFilterAlgorithm()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $request = Yii::$app->request;
        $lat = $request->post('lat');
        $lng = $request->post('lng');
        $dotId = $request->post('dot_id');

        if (!$lat || !$lng || !$dotId) {
            return ['success' => false, 'message' => 'Thiếu dữ liệu: lat, lng hoặc dot_id'];
        }

        $dot = \app\modules\quanly\models\DotDangky::findOne($dotId);
        if (!$dot) {
            return ['success' => false, 'message' => 'Đợt đăng ký không tồn tại'];
        }
        $duan = $dot->duanDtc;
        $isDuanDacBiet = $duan && ($duan->truonghop_dacbiet === true || $duan->truonghop_dacbiet === 't' || $duan->truonghop_dacbiet == 1 || $duan->truonghop_dacbiet === '1');

        $nhucauCanHo = (int)$dot->nhucau_canho;
        $nhucauNenDat = (int)$dot->nhucau_nendat;

        if ($nhucauCanHo <= 0 && $nhucauNenDat <= 0) {
            return ['success' => true, 'ids' => [], 'message' => 'Không có nhu cầu căn hộ và nền đất'];
        }

        // Hệ số nhân: tìm gấp N lần nhu cầu để đảm bảo đủ lựa chọn
        $supplyMultiplier = (int)(Yii::$app->params['filter_supply_multiplier'] ?? 2);
        $supplyMultiplier = max(1, $supplyMultiplier); // Tối thiểu 1 lần

        // Mục tiêu quỹ cần tìm = nhu cầu × hệ số nhân
        $targetCanHo = $nhucauCanHo * $supplyMultiplier;
        $targetNenDat = $nhucauNenDat * $supplyMultiplier;

        try {
            // Lấy Chung cư có quỹ trống (cần count_trong và distance)
            $dacBietFilterCanHo = "AND (trangthai_dacbiet IS NOT TRUE OR id IN (SELECT canho_id FROM dot_canho WHERE dot_id = " . (int)$dotId . "))";
            $sqlCanHo = "
                SELECT cc.id, 'Chung cư' as type, 'cc_' as prefix,
                       sq.count_trong,
                       ST_DistanceSphere(cc.geom, ST_SetSRID(ST_MakePoint(:lng, :lat), 4326)) as distance
                FROM chung_cu cc
                INNER JOIN (
                    SELECT chungcu_id, COUNT(*) as count_trong 
                    FROM can_ho 
                    WHERE tiendo_id = 1 AND status = 1 
                      {$dacBietFilterCanHo}
                      AND trangthai_boctham IS NOT TRUE 
                    GROUP BY chungcu_id
                ) sq ON sq.chungcu_id = cc.id
                WHERE cc.status = 1
                ORDER BY distance
            ";

            $chungCus = Yii::$app->db->createCommand($sqlCanHo, [
                ':lng' => (float)$lng,
                ':lat' => (float)$lat,
            ])->queryAll();

            // Lấy Khu TĐC có quỹ trống
            $dacBietFilterNenDat = "AND (trangthai_dacbiet IS NOT TRUE OR id IN (SELECT nendat_id FROM dot_nendat WHERE dot_id = " . (int)$dotId . "))";
            $sqlNenDat = "
                SELECT kt.id, 'Khu TĐC' as type, 'kt_' as prefix,
                       sq.count_trong,
                       ST_DistanceSphere(kt.geom, ST_SetSRID(ST_MakePoint(:lng, :lat), 4326)) as distance
                FROM khu_tdc kt
                INNER JOIN (
                    SELECT khu_tdc_id, COUNT(*) as count_trong 
                    FROM nen_dat 
                    WHERE tiendo_id = 1 AND status = 1 
                      {$dacBietFilterNenDat}
                      AND trangthai_boctham IS NOT TRUE 
                    GROUP BY khu_tdc_id
                ) sq ON sq.khu_tdc_id = kt.id
                WHERE kt.status = 1
                ORDER BY distance
            ";

            $khuTdcs = Yii::$app->db->createCommand($sqlNenDat, [
                ':lng' => (float)$lng,
                ':lat' => (float)$lat,
            ])->queryAll();

            $resultIds = [];
            $fulfilledCanHo = 0;
            $fulfilledNenDat = 0;
            $distanceLimit = Yii::$app->params['filter_distance_step3'] ?? 15000;

            // Phân loại theo khoảng cách
            $itemsWithin = [];
            $itemsBeyond = [];

            foreach ($chungCus as $cc) {
                if ($cc['distance'] <= $distanceLimit) {
                    $itemsWithin[] = $cc;
                } else {
                    $itemsBeyond[] = $cc;
                }
            }
            foreach ($khuTdcs as $kt) {
                if ($kt['distance'] <= $distanceLimit) {
                    $itemsWithin[] = $kt;
                } else {
                    $itemsBeyond[] = $kt;
                }
            }

            $alreadySelected = [];

            // Giai đoạn 1: Trong vòng giới hạn km - Ưu tiên đúng loại hình (tìm đến mục tiêu gấp N lần)
            foreach ($itemsWithin as $item) {
                if ($item['type'] === 'Chung cư' && $fulfilledCanHo < $targetCanHo) {
                    $resultIds[] = $item['prefix'] . $item['id'];
                    $alreadySelected[$item['prefix'] . $item['id']] = true;
                    $fulfilledCanHo += (int)$item['count_trong'];
                } elseif ($item['type'] === 'Khu TĐC' && $fulfilledNenDat < $targetNenDat) {
                    $resultIds[] = $item['prefix'] . $item['id'];
                    $alreadySelected[$item['prefix'] . $item['id']] = true;
                    $fulfilledNenDat += (int)$item['count_trong'];
                }
            }

            $totalTarget = $targetCanHo + $targetNenDat;
            $totalFulfilled = $fulfilledCanHo + $fulfilledNenDat;

            // Giai đoạn 1.2: Nếu chưa đủ mục tiêu, lấy bù 2 chiều trong khoảng cách (sắp xếp theo khoảng cách)
            if ($totalFulfilled < $totalTarget) {
                $remainingWithin = array_filter($itemsWithin, fn($item) => !isset($alreadySelected[$item['prefix'] . $item['id']]));
                usort($remainingWithin, fn($a, $b) => $a['distance'] <=> $b['distance']);

                foreach ($remainingWithin as $item) {
                    if ($totalFulfilled < $totalTarget) {
                        $resultIds[] = $item['prefix'] . $item['id'];
                        $alreadySelected[$item['prefix'] . $item['id']] = true;
                        $totalFulfilled += (int)$item['count_trong'];
                    } else {
                        break;
                    }
                }
            }

            // Giai đoạn 2: Ngoài khoảng cách giới hạn - Lấy bất kỳ loại nào (sắp xếp theo khoảng cách)
            if ($totalFulfilled < $totalTarget) {
                usort($itemsBeyond, fn($a, $b) => $a['distance'] <=> $b['distance']);

                foreach ($itemsBeyond as $item) {
                    if ($totalFulfilled < $totalTarget) {
                        $resultIds[] = $item['prefix'] . $item['id'];
                        $alreadySelected[$item['prefix'] . $item['id']] = true;
                        $totalFulfilled += (int)$item['count_trong'];
                    } else {
                        break;
                    }
                }
            }

            return ['success' => true, 'ids' => array_unique($resultIds)];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSaveSelectCcktdc($id)
    {
        $request = Yii::$app->request;
        if ($request->isPost) {
            $selection = $request->post('selection', []);
            $buildingModes = $request->post('building_mode', []);
            $canhoIdsByBuilding = $request->post('canho_ids', []);
            $nendatIdsByBuilding = $request->post('nendat_ids', []);
            $lat = $request->post('lat');
            $lng = $request->post('lng');

            $model = $this->findModel($id);
            $model->filter_lat = $lat !== '' ? (float)$lat : null;
            $model->filter_lng = $lng !== '' ? (float)$lng : null;
            $model->filter_radius = null; // Bán kính động nên không còn cần lưu nữa
            $model->save(false);

            if (empty($selection)) {
                Yii::$app->session->setFlash('warning', 'Vui lòng chọn ít nhất một khu vực.');
                return $this->redirect(['select-ccktdc', 'id' => $id]);
            }

            $duan = $model->duanDtc;
            $isDuanDacBiet = $duan && ($duan->truonghop_dacbiet === true || $duan->truonghop_dacbiet === 't' || $duan->truonghop_dacbiet == 1 || $duan->truonghop_dacbiet === '1');

            // Lấy danh sách căn hộ / nền đất đã chọn TRƯỚC ĐÓ trong đợt này
            $oldCanhoIds = (new \yii\db\Query())
                ->select('canho_id')
                ->from('dot_canho')
                ->where(['dot_id' => $id])
                ->column();
            $oldNendatIds = (new \yii\db\Query())
                ->select('nendat_id')
                ->from('dot_nendat')
                ->where(['dot_id' => $id])
                ->column();

            $allCcIds = [];
            $allKtIds = [];
            $finalCanhoIds = [];
            $finalNendatIds = [];

            foreach ($selection as $gridId) {
                $prefix = substr($gridId, 0, 3);
                $bId = (int)substr($gridId, 3);
                $mode = $buildingModes[$gridId] ?? 'all';

                if ($prefix === 'cc_') {
                    if ($mode === 'custom') {
                        if (isset($canhoIdsByBuilding[$gridId])) {
                            $cIds = $canhoIdsByBuilding[$gridId];
                            foreach ($cIds as $cid) {
                                $finalCanhoIds[] = (int)$cid;
                            }
                        } else {
                            // Người dùng không mở rộng chi tiết, giữ nguyên các căn hộ đã chọn trước đó của chung cư này
                            $existingCanho = (new \yii\db\Query())
                                ->select('dc.canho_id')
                                ->from('dot_canho dc')
                                ->innerJoin('can_ho ch', 'dc.canho_id = ch.id')
                                ->where(['dc.dot_id' => $id, 'ch.chungcu_id' => $bId])
                                ->column();
                            foreach ($existingCanho as $cid) {
                                $finalCanhoIds[] = (int)$cid;
                            }
                        }
                    } else {
                        $allCcIds[] = $bId;
                    }
                } elseif ($prefix === 'kt_') {
                    if ($mode === 'custom') {
                        if (isset($nendatIdsByBuilding[$gridId])) {
                            $nIds = $nendatIdsByBuilding[$gridId];
                            foreach ($nIds as $nid) {
                                $finalNendatIds[] = (int)$nid;
                            }
                        } else {
                            // Người dùng không mở rộng chi tiết, giữ nguyên các nền đất đã chọn trước đó của khu TĐC này
                            $existingNendat = (new \yii\db\Query())
                                ->select('dn.nendat_id')
                                ->from('dot_nendat dn')
                                ->innerJoin('nen_dat nd', 'dn.nendat_id = nd.id')
                                ->where(['dn.dot_id' => $id, 'nd.khu_tdc_id' => $bId])
                                ->column();
                            foreach ($existingNendat as $nid) {
                                $finalNendatIds[] = (int)$nid;
                            }
                        }
                    } else {
                        $allKtIds[] = $bId;
                    }
                }
            }

            // Lấy danh sách ID căn hộ khi chọn cả chung cư (mode = all)
            $canhoFromAllCc = [];
            if (!empty($allCcIds)) {
                $qCanHo = (new \yii\db\Query())
                    ->select('id')
                    ->from('can_ho')
                    ->where(['chungcu_id' => $allCcIds, 'tiendo_id' => 1, 'status' => 1])
                    ->andWhere('trangthai_boctham IS NOT TRUE');
                $qCanHo->andWhere([
                    'OR',
                    new \yii\db\Expression('trangthai_dacbiet IS NOT TRUE'),
                    ['id' => $oldCanhoIds]
                ]);
                $canhoFromAllCc = $qCanHo->column();
            }
            $newCanhoIds = array_values(array_unique(array_merge($canhoFromAllCc, $finalCanhoIds)));

            // Lấy danh sách ID nền đất khi chọn cả khu TĐC (mode = all)
            $nendatFromAllKt = [];
            if (!empty($allKtIds)) {
                $qNenDat = (new \yii\db\Query())
                    ->select('id')
                    ->from('nen_dat')
                    ->where(['khu_tdc_id' => $allKtIds, 'tiendo_id' => 1, 'status' => 1])
                    ->andWhere('trangthai_boctham IS NOT TRUE');
                $qNenDat->andWhere([
                    'OR',
                    new \yii\db\Expression('trangthai_dacbiet IS NOT TRUE'),
                    ['id' => $oldNendatIds]
                ]);
                $nendatFromAllKt = $qNenDat->column();
            }
            $newNendatIds = array_values(array_unique(array_merge($nendatFromAllKt, $finalNendatIds)));

            if (!$isDuanDacBiet) {
                if (!empty($newCanhoIds)) {
                    $newCanhoIds = (new \yii\db\Query())
                        ->select('id')
                        ->from('can_ho')
                        ->where(['id' => $newCanhoIds])
                        ->andWhere('trangthai_dacbiet IS NOT TRUE')
                        ->column();
                }
                if (!empty($newNendatIds)) {
                    $newNendatIds = (new \yii\db\Query())
                        ->select('id')
                        ->from('nen_dat')
                        ->where(['id' => $newNendatIds])
                        ->andWhere('trangthai_dacbiet IS NOT TRUE')
                        ->column();
                }
            }

            if (empty($newCanhoIds) && empty($newNendatIds)) {
                Yii::$app->session->setFlash('warning', 'Vui lòng chọn ít nhất một căn hộ hoặc nền đất.');
                return $this->redirect(['select-ccktdc', 'id' => $id]);
            }

            // Tìm những căn hộ / nền đất bị BỎ CHỌN (đã có trước đó nhưng đợt này không còn được chọn)
            $deselectedCanhoIds = array_diff($oldCanhoIds, $newCanhoIds);
            $deselectedNendatIds = array_diff($oldNendatIds, $newNendatIds);

            $transaction = Yii::$app->db->beginTransaction();
            try {
                // 1. Cập nhật các căn hộ / nền đất bị BỎ CHỌN: đổi trangthai_dacbiet = false
                if (!empty($deselectedCanhoIds)) {
                    Yii::$app->db->createCommand()
                        ->update('can_ho', ['trangthai_dacbiet' => false], ['id' => array_values($deselectedCanhoIds)])
                        ->execute();
                }
                if (!empty($deselectedNendatIds)) {
                    Yii::$app->db->createCommand()
                        ->update('nen_dat', ['trangthai_dacbiet' => false], ['id' => array_values($deselectedNendatIds)])
                        ->execute();
                }

                // 2. Nếu dự án là "đặc biệt":
                // - Cập nhật trangthai_dacbiet = true cho tất cả căn hộ / nền đất được chọn
                // - Kiểm tra và loại bỏ các vị trí này khỏi tất cả các đợt đăng ký khác (dot_id != $id)
                //   để ưu tiên duy nhất cho dự án đặc biệt
                $removedFromOtherDotsCount = 0;
                if ($isDuanDacBiet) {
                    if (!empty($newCanhoIds)) {
                        Yii::$app->db->createCommand()
                            ->update('can_ho', ['trangthai_dacbiet' => true], ['id' => $newCanhoIds])
                            ->execute();

                        $deletedOtherCanho = Yii::$app->db->createCommand()
                            ->delete('dot_canho', [
                                'and',
                                ['!=', 'dot_id', $id],
                                ['in', 'canho_id', $newCanhoIds]
                            ])
                            ->execute();
                        $removedFromOtherDotsCount += $deletedOtherCanho;
                    }
                    if (!empty($newNendatIds)) {
                        Yii::$app->db->createCommand()
                            ->update('nen_dat', ['trangthai_dacbiet' => true], ['id' => $newNendatIds])
                            ->execute();

                        $deletedOtherNendat = Yii::$app->db->createCommand()
                            ->delete('dot_nendat', [
                                'and',
                                ['!=', 'dot_id', $id],
                                ['in', 'nendat_id', $newNendatIds]
                            ])
                            ->execute();
                        $removedFromOtherDotsCount += $deletedOtherNendat;
                    }
                }

                // 3. Xóa dữ liệu cũ của đợt này và lưu lại danh sách mới
                Yii::$app->db->createCommand()->delete('dot_canho', ['dot_id' => $id])->execute();
                Yii::$app->db->createCommand()->delete('dot_nendat', ['dot_id' => $id])->execute();

                if (!empty($newCanhoIds)) {
                    $rowsCanHo = [];
                    foreach ($newCanhoIds as $uid) {
                        $rowsCanHo[] = [$id, (int)$uid, 1, new \yii\db\Expression('NOW()')];
                    }
                    Yii::$app->db->createCommand()->batchInsert('dot_canho', ['dot_id', 'canho_id', 'status', 'created_at'], $rowsCanHo)->execute();
                }

                if (!empty($newNendatIds)) {
                    $rowsNenDat = [];
                    foreach ($newNendatIds as $uid) {
                        $rowsNenDat[] = [$id, (int)$uid, 1, new \yii\db\Expression('NOW()')];
                    }
                    Yii::$app->db->createCommand()->batchInsert('dot_nendat', ['dot_id', 'nendat_id', 'status', 'created_at'], $rowsNenDat)->execute();
                }

                $transaction->commit();
                $submitType = Yii::$app->request->post('submit_type', 'continue');
                $extraMsg = $removedFromOtherDotsCount > 0 
                    ? " (Đã tự động loại bỏ $removedFromOtherDotsCount vị trí khỏi các đợt khác để ưu tiên duy nhất cho dự án đặc biệt)" 
                    : "";
                if ($submitType === 'exit') {
                    Yii::$app->session->setFlash('success', 'Đã lưu danh mục căn hộ/nền đất được chọn.' . $extraMsg);
                    return $this->redirect($this->getBackListUrl());
                } elseif ($submitType === 'complete') {
                    Yii::$app->session->setFlash('success', 'Đã lưu danh mục căn hộ/nền đất được chọn và hoàn tất đợt đăng ký.' . $extraMsg);
                    return $this->redirect($this->withContextParams(['view', 'id' => $id]));
                } else {
                    Yii::$app->session->setFlash('success', 'Đã lưu danh mục căn hộ/nền đất được chọn.' . $extraMsg);
                    return $this->redirect($this->withContextParams(['select-boctham', 'id' => $id]));
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Lỗi khi lưu dữ liệu: ' . $e->getMessage());
                return $this->redirect($this->withContextParams(['select-ccktdc', 'id' => $id]));
            }
        }
        return $this->redirect($this->withContextParams(['select-ccktdc', 'id' => $id]));
    }

    /**
     * Bước 3: Danh sách căn hộ / nền đất đã chọn ở Bước 2 để tiến hành bốc thăm và ban hành QĐ bố trí.
     */
    public function actionSelectBoctham($id)
    {
        $model = $this->findModel($id);
        $this->isFromPhuongXa();

        $canHos = CanHo::find()
            ->alias('ch')
            ->innerJoin('dot_canho dc', 'dc.canho_id = ch.id')
            ->with(['chungcu', 'chuHos', 'tiendo', 'qdDieuChinhs'])
            ->where(['dc.dot_id' => $id])
            ->orderBy(['ch.chungcu_id' => SORT_ASC, 'ch.khoi' => SORT_ASC, 'ch.tang' => SORT_ASC, 'ch.sohieu_can' => SORT_ASC])
            ->all();

        $nenDats = NenDat::find()
            ->alias('nd')
            ->innerJoin('dot_nendat dn', 'dn.nendat_id = nd.id')
            ->with(['khuTdc', 'chuHos', 'tiendo', 'qdDieuChinhs'])
            ->where(['dn.dot_id' => $id])
            ->orderBy(['nd.khu_tdc_id' => SORT_ASC, 'nd.sohieu_can' => SORT_ASC])
            ->all();

        // Đếm nhanh file minh chứng bốc thăm (BOCTHAM_FILE) theo từng đối tượng
        $canhoIds = array_map(function ($x) { return (int) $x->id; }, $canHos);
        $nendatIds = array_map(function ($x) { return (int) $x->id; }, $nenDats);
        $btCountsCanho = empty($canhoIds) ? [] : (new \yii\db\Query())
            ->select(['COUNT(*) AS cnt', 'object_id'])
            ->from('sys_files')
            ->where(['object_id' => $canhoIds, 'group_code' => 'BOCTHAM_FILE', 'object_type' => [CanHo::class, 'CanHo']])
            ->groupBy('object_id')
            ->indexBy('object_id')
            ->column();
        $btCountsNendat = empty($nendatIds) ? [] : (new \yii\db\Query())
            ->select(['COUNT(*) AS cnt', 'object_id'])
            ->from('sys_files')
            ->where(['object_id' => $nendatIds, 'group_code' => 'BOCTHAM_FILE', 'object_type' => [NenDat::class, 'NenDat']])
            ->groupBy('object_id')
            ->indexBy('object_id')
            ->column();

        $units = [];
        foreach ($canHos as $ch) {
            $chuhoList = !empty($ch->chuHos)
                ? array_values(array_filter(\yii\helpers\ArrayHelper::getColumn($ch->chuHos, 'hoten')))
                : (!empty($ch->chuho_1) ? [$ch->chuho_1] : []);
            $qds = $ch->qdDieuChinhs ?? [];
            $soQd = !empty($qds) ? $qds[0]->so_qd : ($ch->quyetdinh ?: $ch->soqd_botri_bandau);

            $units[] = [
                'type' => 'canho',
                'id' => $ch->id,
                'code' => $ch->sohieu_can ?: ('Căn #' . $ch->id),
                'madinhdanh' => $ch->ch_madinhdanh,
                'building' => $ch->chungcu ? $ch->chungcu->ten_chungcu : '-',
                'sub_info' => 'Khối ' . ($ch->khoi ?: '-') . ' / Tầng ' . ($ch->tang ?: '-'),
                'dientich' => $ch->dientich,
                'giatri_hd' => $ch->giatri_hd,
                'chuho' => implode(' ', $chuhoList),
                'chuho_list' => $chuhoList,
                'is_boctham' => self::toBool($ch->trangthai_boctham),
                'trangthai_dacbiet' => self::toBool($ch->trangthai_dacbiet),
                'tiendo_id' => (int) ($ch->tiendo_id ?: 1),
                'tiendo_name' => $ch->tiendo ? $ch->tiendo->ten : 'Chưa bố trí',
                'da_chuyen_hd' => self::toBool($ch->da_chuyen_hd),
                'qd_khong_sudung' => self::toBool($ch->qd_khong_sudung),
                'so_qd' => $soQd,
                'qd_count' => count($qds),
                'boctham_files_count' => (int) ($btCountsCanho[$ch->id] ?? 0),
                'view_url' => Url::to(['/quanly/can-ho/view', 'id' => $ch->id]),
            ];
        }
        foreach ($nenDats as $nd) {
            $subInfo = [];
            if (!empty($nd->khoi)) $subInfo[] = 'Khối ' . $nd->khoi;
            if (!empty($nd->soto_bando) || !empty($nd->sothua)) {
                $subInfo[] = 'Thửa ' . ($nd->sothua ?: '-') . '/Tờ ' . ($nd->soto_bando ?: '-');
            }
            $chuhoList = !empty($nd->chuHos)
                ? array_values(array_filter(\yii\helpers\ArrayHelper::getColumn($nd->chuHos, 'hoten')))
                : (!empty($nd->chuho_1) ? [$nd->chuho_1] : []);
            $qds = $nd->qdDieuChinhs ?? [];
            $soQd = !empty($qds) ? $qds[0]->so_qd : ($nd->soqd_botri_bandau ?: $nd->quyetdinh);

            $units[] = [
                'type' => 'nendat',
                'id' => $nd->id,
                'code' => $nd->sohieu_can ?: ('Nền #' . $nd->id),
                'madinhdanh' => $nd->nd_madinhdanh,
                'building' => $nd->khuTdc ? $nd->khuTdc->ten_khu : '-',
                'sub_info' => !empty($subInfo) ? implode(' - ', $subInfo) : '-',
                'dientich' => $nd->dientich,
                'giatri_hd' => $nd->giatri_hd,
                'chuho' => implode(' ', $chuhoList),
                'chuho_list' => $chuhoList,
                'is_boctham' => self::toBool($nd->trangthai_boctham),
                'trangthai_dacbiet' => self::toBool($nd->trangthai_dacbiet),
                'tiendo_id' => (int) ($nd->tiendo_id ?: 1),
                'tiendo_name' => $nd->tiendo ? $nd->tiendo->ten : 'Chưa bố trí',
                'da_chuyen_hd' => self::toBool($nd->da_chuyen_hd),
                'qd_khong_sudung' => self::toBool($nd->qd_khong_sudung),
                'so_qd' => $soQd,
                'qd_count' => count($qds),
                'boctham_files_count' => (int) ($btCountsNendat[$nd->id] ?? 0),
                'view_url' => Url::to(['/quanly/nen-dat/view', 'id' => $nd->id]),
            ];
        }

        return $this->render('select_boctham', [
            'model' => $model,
            'units' => $units,
        ]);
    }

    /**
     * Modal "Bốc thăm": Cập nhật Trạng thái pháp lý, Tình trạng vật lý, Chủ hộ & Ủy quyền, và File minh chứng bốc thăm.
     * Tự động đánh dấu Đã bốc thăm khi Lưu (tiến độ bố trí do hệ thống quản lý tự động).
     */
    public function actionBocthamModal($id, $dot_id, $type = 'canho')
    {
        $dot = $this->findModel($dot_id);
        $this->ensureUnitInDot($type, $id, $dot->id);

        if ($type === 'nendat') {
            $model = NenDat::findOne($id);
            if (!$model) throw new NotFoundHttpException('Nền đất không tồn tại.');
            $folder = 'nen-dat';
        } else {
            $model = CanHo::findOne($id);
            if (!$model) throw new NotFoundHttpException('Căn hộ không tồn tại.');
            $folder = 'can-ho';
        }

        $request = Yii::$app->request;
        if ($request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $oldTienDo = $model->tiendo_id ?: 1;
            $model->load($request->post());
            // Không cho chỉnh sửa thủ công tiendo_id tại modal bốc thăm
            $model->tiendo_id = $oldTienDo;
            $model->trangthai_boctham = true;
            if (empty($model->ngay_boctham)) {
                $model->ngay_boctham = date('Y-m-d H:i:s');
            }

            if ($model->save()) {
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    if ($model instanceof CanHo) {
                        ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                    } else {
                        ChuHo::saveForNenDat($model->id, $request->post('ChuHo', []));
                    }
                }

                // Gỡ file minh chứng bốc thăm nếu người dùng bấm xóa
                $delFileIds = $request->post('delete_bt_file_ids', []);
                if (!empty($delFileIds) && is_array($delFileIds)) {
                    foreach ($delFileIds as $fid) {
                        $sf = SysFiles::findOne([
                            'id' => (int) $fid,
                            'object_id' => $model->id,
                            'group_code' => 'BOCTHAM_FILE',
                        ]);
                        if ($sf) {
                            $absPath = Yii::getAlias('@webroot') . '/' . $sf->file_path;
                            if (is_file($absPath)) @unlink($absPath);
                            elseif (is_file($sf->file_path)) @unlink($sf->file_path);
                            $sf->delete();
                        }
                    }
                }

                // Upload nhiều file minh chứng bốc thăm
                $btFiles = UploadedFile::getInstancesByName('boctham_files');
                if (!empty($btFiles)) {
                    $allowedExt = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar', '7z', 'png', 'jpg', 'jpeg', 'webp'];
                    $relDir = 'uploads/' . $folder . '/' . $model->id . '/boctham/';
                    $absDir = Yii::getAlias('@webroot') . '/' . $relDir;
                    if (!is_dir($absDir)) {
                        @mkdir($absDir, 0777, true);
                    }
                    foreach ($btFiles as $file) {
                        $ext = strtolower((string) $file->extension);
                        if (!in_array($ext, $allowedExt, true)) {
                            continue;
                        }
                        $safeBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', (string) $file->baseName);
                        $fileName = time() . '_' . rand(100, 999) . '_' . mb_substr($safeBase, 0, 80) . '.' . $ext;
                        if ($file->saveAs($absDir . $fileName)) {
                            $this->createSysFile($model->id, get_class($model), 'BOCTHAM_FILE', $file, $relDir . $fileName, $ext);
                        }
                    }
                }

                return ['success' => true, 'message' => 'Đã cập nhật thông tin bốc thăm và minh chứng thành công.'];
            }

            return [
                'success' => false,
                'message' => implode("\n", $model->getFirstErrors()) ?: 'Không thể lưu thông tin bốc thăm.',
            ];
        }

        $existingBtFiles = $model->getBocThamFiles();
        $this->disableLayoutAssets();
        return $this->renderAjax('_modal_boctham', [
            'model' => $model,
            'dot' => $dot,
            'type' => $type,
            'existingBtFiles' => $existingBtFiles,
        ]);
    }

    /**
     * Modal "Ban hành QĐ": Nhập cụm Quyết định bố trí + nhiều file đính kèm trên từng QĐ.
     * - "Lưu nháp": Chỉ lưu thông tin QĐ, chưa đổi Tiến độ & chưa chuyển sang Hợp đồng.
     * - "Lưu và chuyển HS": Cập nhật Tiến độ = "Đã có quyết định bố trí TĐC" (3), đánh dấu chuyển sang quanlynha/hop-dong & gửi thông báo.
     */
    public function actionBanhanhQdModal($id, $dot_id, $type = 'canho')
    {
        $dot = $this->findModel($dot_id);
        $this->ensureUnitInDot($type, $id, $dot->id);

        if ($type === 'nendat') {
            $model = NenDat::findOne($id);
            if (!$model) throw new NotFoundHttpException('Nền đất không tồn tại.');
            $qdObjType = QdBotriDieuchinh::TYPE_NEN_DAT;
        } else {
            $model = CanHo::findOne($id);
            if (!$model) throw new NotFoundHttpException('Căn hộ không tồn tại.');
            $qdObjType = QdBotriDieuchinh::TYPE_CAN_HO;
        }

        $request = Yii::$app->request;
        if ($request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $submitAction = $request->post('submit_action', 'draft');
            $qdRows = $request->post('QdDieuChinh', []);

            // Nếu bấm Lưu và chuyển HS thì bắt buộc phải có ít nhất 1 Số Quyết định
            $hasInputSoQd = false;
            if (is_array($qdRows)) {
                foreach ($qdRows as $r) {
                    if (is_array($r) && trim((string) ($r['so_qd'] ?? '')) !== '') {
                        $hasInputSoQd = true;
                        break;
                    }
                }
            }
            if ($submitAction === 'forward' && !$hasInputSoQd) {
                return [
                    'success' => false,
                    'message' => 'Vui lòng nhập ít nhất 1 Số Quyết định bố trí trước khi bấm "Lưu và chuyển HS".',
                ];
            }

            $oldTienDo = $model->tiendo_id ?: 1;
            $model->load($request->post());
            $model->tiendo_id = $oldTienDo;

            if ($model->save()) {
                $hasActiveQd = false;
                if ($request->post('qd_dieuchinh_submitted') !== null || !empty($qdRows)) {
                    $hasActiveQd = QdBotriDieuchinh::saveForObject($qdObjType, $model->id, $qdRows);
                } else {
                    $hasActiveQd = QdBotriDieuchinh::hasActiveForObject($qdObjType, $model->id);
                }

                $userId = Yii::$app->user->id ?? null;
                $pxId = AuthService::getPhuongxaId();
                $now = date('Y-m-d H:i:s');

                if ($submitAction === 'forward' && $hasActiveQd) {
                    $model->tiendo_id = 3; // Đã có quyết định bố trí tái định cư
                    $model->da_chuyen_hd = true;
                    $model->chuyen_hd_at = $now;
                    $model->chuyen_hd_by = $userId;
                    if ($pxId) {
                        $model->qd_banhanh_px_id = $pxId;
                    }
                    $model->qd_banhanh_by = $userId;
                    $model->qd_banhanh_at = $now;
                    $model->qd_khong_sudung = false;
                    $model->save(false);

                    // Phân luồng gửi thông báo theo loại tài sản
                    if ($model instanceof CanHo) {
                        $labelCan = $model->ch_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
                        $ccTen = $model->chungcu ? (' (' . $model->chungcu->ten_chungcu . ')') : '';
                        NotificationService::notifyRoleCodes(
                            [AuthService::ROLE_DONVIQUANLY, AuthService::ROLE_QUANLY_CANHO, AuthService::ROLE_SOXAYDUNG],
                            'hopdong_bangiao',
                            "Hồ sơ mới chờ ký HĐ: Căn hộ {$labelCan}",
                            "UBND Phường/Xã đã ban hành QĐ bố trí và chuyển hồ sơ Căn hộ {$labelCan}{$ccTen} sang Trung tâm QLN&GĐXD để lập Hợp đồng & Bàn giao.",
                            Url::to(['/quanlynha/hop-dong/index']),
                            ['module' => 'quanlynha', 'ref_table' => 'can_ho', 'ref_id' => $model->id, 'exclude_user_id' => $userId]
                        );
                    } else {
                        $labelNen = $model->nd_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
                        $khuTen = $model->khuTdc ? (' (' . $model->khuTdc->ten_khu . ')') : '';
                        $wardId = (int) ($model->phuongxa_id ?: ($model->khuTdc ? $model->khuTdc->phuongxa_id : 0));
                        if ($wardId > 0) {
                            NotificationService::notifyWardUsers(
                                $wardId,
                                'hopdong_bangiao',
                                "Hồ sơ mới chờ phê duyệt HĐ: Nền đất {$labelNen}",
                                "Đã ban hành QĐ bố trí và chuyển hồ sơ Nền đất {$labelNen}{$khuTen} sang danh sách Hợp đồng & Bàn giao của Phường/Xã quản lý vị trí nền đất.",
                                Url::to(['/quanlynha/hop-dong/index', 'tab' => 'nendat']),
                                ['module' => 'quanlynha', 'ref_table' => 'nen_dat', 'ref_id' => $model->id, 'exclude_user_id' => $userId]
                            );
                        }
                    }

                    return ['success' => true, 'message' => 'Đã ban hành Quyết định bố trí, cập nhật tiến độ sang "Đã có quyết định bố trí TĐC" và chuyển hồ sơ sang Hợp đồng & Bàn giao!'];
                }

                // Nếu lưu nháp nhưng hồ sơ trước đó đã chuyển HĐ / bàn giao và P-X vừa sửa lại QĐ -> trả về Đã có QĐ bố trí & báo lại ĐVQL
                if ($submitAction === 'draft' && $hasActiveQd && ($model->da_chuyen_hd || in_array((int) $oldTienDo, [2, 3], true))) {
                    $model->tiendo_id = 3;
                    $model->da_chuyen_hd = true;
                    $model->chuyen_hd_at = $now;
                    $model->chuyen_hd_by = $userId;
                    if (!$model->qd_banhanh_px_id && $pxId) {
                        $model->qd_banhanh_px_id = $pxId;
                    }
                    $model->qd_banhanh_by = $userId;
                    $model->qd_banhanh_at = $now;
                    $model->save(false);

                    if ($model instanceof CanHo) {
                        $labelCan = $model->ch_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
                        NotificationService::notifyRoleCodes(
                            [AuthService::ROLE_DONVIQUANLY, AuthService::ROLE_QUANLY_CANHO, AuthService::ROLE_SOXAYDUNG],
                            'hopdong_bangiao',
                            "Cập nhật QĐ bố trí: Căn hộ {$labelCan}",
                            "UBND Phường/Xã vừa cập nhật/bổ sung QĐ bố trí Căn hộ {$labelCan}. Hồ sơ được chuyển về trạng thái \"Đã có QĐ bố trí TĐC\" để đơn vị quản lý kiểm tra lại.",
                            Url::to(['/quanlynha/hop-dong/index']),
                            ['module' => 'quanlynha', 'ref_table' => 'can_ho', 'ref_id' => $model->id, 'exclude_user_id' => $userId]
                        );
                    } else {
                        $labelNen = $model->nd_madinhdanh ?: ($model->sohieu_can ?: ('#' . $model->id));
                        $wardId = (int) ($model->phuongxa_id ?: ($model->khuTdc ? $model->khuTdc->phuongxa_id : 0));
                        if ($wardId > 0) {
                            NotificationService::notifyWardUsers(
                                $wardId,
                                'hopdong_bangiao',
                                "Cập nhật QĐ bố trí: Nền đất {$labelNen}",
                                "UBND Phường/Xã vừa cập nhật/bổ sung QĐ bố trí Nền đất {$labelNen}. Hồ sơ được chuyển về trạng thái \"Đã có QĐ bố trí TĐC\" để phường quản lý vị trí kiểm tra lại.",
                                Url::to(['/quanlynha/hop-dong/index', 'tab' => 'nendat']),
                                ['module' => 'quanlynha', 'ref_table' => 'nen_dat', 'ref_id' => $model->id, 'exclude_user_id' => $userId]
                            );
                        }
                    }
                }

                return ['success' => true, 'message' => 'Đã lưu nháp thông tin Quyết định bố trí thành công.'];
            }

            return [
                'success' => false,
                'message' => implode("\n", $model->getFirstErrors()) ?: 'Không thể lưu thông tin Quyết định.',
            ];
        }

        $this->disableLayoutAssets();
        return $this->renderAjax('_modal_banhanh_qd', [
            'model' => $model,
            'dot' => $dot,
            'type' => $type,
        ]);
    }

    /**
     * Xem lộ trình xử lý hồ sơ từ trong màn hình Đợt đăng ký.
     */
    public function actionTimeline($id, $type = 'canho')
    {
        $model = ($type === 'nendat') ? NenDat::findOne($id) : CanHo::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ.');
        }
        $this->disableLayoutAssets();
        return $this->renderAjax('/common/_ho_so_timeline', [
            'model' => $model,
            'type' => $type,
            'isModal' => true,
        ]);
    }

    /**
     * Modal bốc thăm: GET trả về form (update_canho), POST lưu và đánh dấu trangthai_boctham = 1.
     */
    public function actionUpdateCanho($id, $dot_id = null, $type = 'canho')
    {
        if ($dot_id) {
            $dot = $this->findModel($dot_id);
            $this->ensureUnitInDot($type, $id, $dot->id);
        } else {
            $dotRecord = (new \yii\db\Query())
                ->select('dot_id')
                ->from($type === 'nendat' ? 'dot_nendat' : 'dot_canho')
                ->where([($type === 'nendat' ? 'nendat_id' : 'canho_id') => $id])
                ->one();
            $dot = $dotRecord ? $this->findModel($dotRecord['dot_id']) : null;
        }

        if ($type === 'nendat') {
            $model = NenDat::findOne($id);
            if (!$model) throw new NotFoundHttpException('Nền đất không tồn tại.');
            $folder = 'nen-dat';
            $imageGroup = 'NEN_DAT_HINHANH';
            $docGroup = 'NEN_DAT_TAILIEU';
        } else {
            $model = CanHo::findOne($id);
            if (!$model) throw new NotFoundHttpException('Căn hộ không tồn tại.');
            $folder = 'can-ho';
            $imageGroup = 'CAN_HO_HINHANH';
            $docGroup = 'CAN_HO_TAILIEU';
        }

        $request = Yii::$app->request;
        if ($request->isPost) {
            return $this->saveBoctham($model, $folder, $imageGroup, $docGroup);
        }

        $existingFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [get_class($model), $type === 'nendat' ? 'NenDat' : 'CanHo']])
            ->andWhere(['or', ['group_code' => $imageGroup], ['group_code' => null], ['group_code' => '']])
            ->all();
        $existingDocFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [get_class($model), $type === 'nendat' ? 'NenDat' : 'CanHo']])
            ->andWhere(['group_code' => $docGroup])
            ->all();

        $this->disableLayoutAssets();
        return $this->renderAjax('update_canho', [
            'model' => $model,
            'dot' => $dot,
            'existingFiles' => $existingFiles,
            'existingDocFiles' => $existingDocFiles,
        ]);
    }

    /**
     * Modal bốc thăm căn hộ: GET trả về form (update_canho), POST lưu và đánh dấu đã bốc thăm.
     */
    public function actionBocthamCanho($id, $dot_id)
    {
        $dot = $this->findModel($dot_id);
        $this->ensureUnitInDot('canho', $id, $dot->id);

        $model = CanHo::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Căn hộ không tồn tại.');
        }

        $request = Yii::$app->request;
        if ($request->isPost) {
            return $this->saveBoctham($model, 'can-ho', 'CAN_HO_HINHANH', 'CAN_HO_TAILIEU');
        }

        $existingFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [CanHo::class, 'CanHo']])
            ->andWhere(['or', ['group_code' => 'CAN_HO_HINHANH'], ['group_code' => null], ['group_code' => '']])
            ->all();
        $existingDocFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [CanHo::class, 'CanHo']])
            ->andWhere(['group_code' => 'CAN_HO_TAILIEU'])
            ->all();

        $this->disableLayoutAssets();
        return $this->renderAjax('update_canho', [
            'model' => $model,
            'dot' => $dot,
            'existingFiles' => $existingFiles,
            'existingDocFiles' => $existingDocFiles,
        ]);
    }

    /**
     * Modal bốc thăm nền đất: GET trả về form (update_nendat), POST lưu và đánh dấu đã bốc thăm.
     */
    public function actionBocthamNendat($id, $dot_id)
    {
        $dot = $this->findModel($dot_id);
        $this->ensureUnitInDot('nendat', $id, $dot->id);

        $model = NenDat::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Nền đất không tồn tại.');
        }

        $request = Yii::$app->request;
        if ($request->isPost) {
            return $this->saveBoctham($model, 'nen-dat', 'NEN_DAT_HINHANH', 'NEN_DAT_TAILIEU');
        }

        $existingFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [NenDat::class, 'NenDat']])
            ->andWhere(['or', ['group_code' => 'NEN_DAT_HINHANH'], ['group_code' => null], ['group_code' => '']])
            ->all();
        $existingDocFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [NenDat::class, 'NenDat']])
            ->andWhere(['group_code' => 'NEN_DAT_TAILIEU'])
            ->all();

        $this->disableLayoutAssets();
        return $this->renderAjax('update_nendat', [
            'model' => $model,
            'dot' => $dot,
            'existingFiles' => $existingFiles,
            'existingDocFiles' => $existingDocFiles,
        ]);
    }

    /**
     * Xóa một căn hộ / nền đất khỏi đợt đăng ký.
     */
    public function actionDeleteUnitFromDot()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $request = Yii::$app->request;
        if (!$request->isPost) {
            return ['success' => false, 'message' => 'Yêu cầu không hợp lệ.'];
        }

        $dotId = (int)$request->post('dot_id');
        $type = $request->post('type');
        $unitId = (int)$request->post('unit_id');
        if (!$dotId || !$unitId || !in_array($type, ['canho', 'nendat'], true)) {
            return ['success' => false, 'message' => 'Thiếu dữ liệu.'];
        }

        $dot = $this->findModel($dotId);
        $duan = $dot->duanDtc;
        $isDuanDacBiet = $duan && ($duan->truonghop_dacbiet === true || $duan->truonghop_dacbiet === 't' || $duan->truonghop_dacbiet == 1 || $duan->truonghop_dacbiet === '1');

        try {
            if ($type === 'canho') {
                $deleted = Yii::$app->db->createCommand()
                    ->delete('dot_canho', ['dot_id' => $dotId, 'canho_id' => $unitId])
                    ->execute();
                if ($deleted > 0) {
                    $updateFields = ['trangthai_boctham' => false, 'ngay_boctham' => null];
                    if ($isDuanDacBiet) {
                        $updateFields['trangthai_dacbiet'] = false;
                    }
                    Yii::$app->db->createCommand()
                        ->update('can_ho', $updateFields, ['id' => $unitId])
                        ->execute();
                }
            } else {
                $deleted = Yii::$app->db->createCommand()
                    ->delete('dot_nendat', ['dot_id' => $dotId, 'nendat_id' => $unitId])
                    ->execute();
                if ($deleted > 0) {
                    $updateFields = ['trangthai_boctham' => false, 'ngay_boctham' => null];
                    if ($isDuanDacBiet) {
                        $updateFields['trangthai_dacbiet'] = false;
                    }
                    Yii::$app->db->createCommand()
                        ->update('nen_dat', $updateFields, ['id' => $unitId])
                        ->execute();
                }
            }
            return ['success' => $deleted > 0, 'message' => $deleted > 0 ? 'Đã xóa khỏi đợt đăng ký và chuyển về Chưa bốc thăm.' : 'Không tìm thấy dữ liệu cần xóa.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Bấm nút thay đổi trạng thái bốc thăm (Chưa bốc thăm <-> Đã bốc thăm).
     */
    public function actionToggleBoctham()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $request = Yii::$app->request;
        if (!$request->isPost) {
            return ['success' => false, 'message' => 'Yêu cầu không hợp lệ.'];
        }

        $type = $request->post('type');
        $unitId = (int)$request->post('unit_id');

        if (!$unitId || !in_array($type, ['canho', 'nendat'], true)) {
            return ['success' => false, 'message' => 'Thiếu thông tin căn hộ / nền đất.'];
        }

        try {
            $tableName = ($type === 'canho') ? 'can_ho' : 'nen_dat';
            $record = (new \yii\db\Query())
                ->select(['trangthai_boctham'])
                ->from($tableName)
                ->where(['id' => $unitId])
                ->one();

            if (!$record) {
                return ['success' => false, 'message' => 'Không tìm thấy thông tin căn hộ/nền đất.'];
            }

            $currentStatus = self::toBool($record['trangthai_boctham']);
            $newStatus = !$currentStatus;

            Yii::$app->db->createCommand()
                ->update($tableName, [
                    'trangthai_boctham' => $newStatus,
                    'ngay_boctham' => $newStatus ? date('Y-m-d H:i:s') : null,
                ], ['id' => $unitId])
                ->execute();

            return [
                'success' => true,
                'is_boctham' => $newStatus,
                'message' => 'Đã chuyển sang trạng thái: ' . ($newStatus ? 'Đã bốc thăm' : 'Chưa bốc thăm'),
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Lưu form cập nhật (căn hộ / nền đất) mà KHÔNG thay đổi trangthai_boctham.
     * @param CanHo|NenDat $model
     */
    private function saveBoctham($model, $folder, $imageGroup, $docGroup)
    {
        $request = Yii::$app->request;
        $originalBoctham = $model->trangthai_boctham;
        $model->load($request->post());
        // Giữ nguyên trạng thái bốc thăm hiện tại, không tự ý thay đổi
        $model->trangthai_boctham = $originalBoctham;

        if ($model->save()) {
            if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                if ($model instanceof CanHo) {
                    ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                } elseif ($model instanceof NenDat) {
                    ChuHo::saveForNenDat($model->id, $request->post('ChuHo', []));
                }
            }

            $this->handleUnitUpload($model, $folder, $imageGroup, $docGroup);
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Lưu thông tin thành công.'];
            }
            Yii::$app->session->setFlash('success', 'Lưu thông tin thành công.');
            return $this->redirect(['select-boctham', 'id' => $request->get('dot_id')]);
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $errors = [];
            foreach ($model->getErrors() as $attribute => $messages) {
                $errors[Html::getInputId($model, $attribute)] = $messages;
            }
            return [
                'success' => false,
                'message' => implode("\n", $model->getFirstErrors()) ?: 'Không thể lưu dữ liệu.',
                'errors' => $errors,
            ];
        }

        Yii::$app->session->setFlash('error', implode("\n", $model->getFirstErrors()) ?: 'Không thể lưu dữ liệu.');
        return $this->redirect(['select-boctham', 'id' => $request->get('dot_id')]);
    }

    /**
     * Upload hình ảnh / tài liệu đính kèm cho căn hộ / nền đất.
     * @param CanHo|NenDat $model
     */
    private function handleUnitUpload($model, $folder, $imageGroup, $docGroup)
    {
        $objectType = get_class($model);

        $files = UploadedFile::getInstances($model, 'file_attach');
        if (empty($files)) {
            $files = UploadedFile::getInstancesByName('file_attach');
        }
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        if (!empty($files)) {
            $path = 'uploads/' . $folder . '/' . $model->id . '/';
            if (!is_dir($path)) mkdir($path, 0777, true);
            foreach ($files as $file) {
                $ext = strtolower($file->extension);
                $isImageMime = empty($file->type) || strpos(strtolower($file->type), 'image/') === 0;
                if (!in_array($ext, $allowedExtensions) || !$isImageMime) continue;
                $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
                if ($file->saveAs($path . $fileName)) {
                    $this->createSysFile($model->id, $objectType, $imageGroup, $file, $path . $fileName, $ext);
                }
            }
        }

        $docFiles = UploadedFile::getInstances($model, 'doc_file_attach');
        if (empty($docFiles)) {
            $docFiles = UploadedFile::getInstancesByName('doc_file_attach');
        }
        if (!empty($docFiles)) {
            $docPath = 'uploads/' . $folder . '/' . $model->id . '/docs/';
            if (!is_dir($docPath)) mkdir($docPath, 0777, true);
            foreach ($docFiles as $file) {
                $ext = strtolower($file->extension);
                $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
                if ($file->saveAs($docPath . $fileName)) {
                    $this->createSysFile($model->id, $objectType, $docGroup, $file, $docPath . $fileName, $ext);
                }
            }
        }
    }

    private function createSysFile($objectId, $objectType, $groupCode, $file, $filePath, $ext)
    {
        $sysFile = new SysFiles();
        $sysFile->object_id = $objectId;
        $sysFile->object_type = $objectType;
        $sysFile->group_code = $groupCode;
        $sysFile->file_name = $file->name;
        $sysFile->file_path = $filePath;
        $sysFile->file_ext = $ext;
        $sysFile->file_mime = $file->type;
        $sysFile->file_size = $file->size;
        $sysFile->created_at = date('Y-m-d H:i:s');
        $sysFile->created_by = Yii::$app->user->id ?? null;
        $sysFile->save();
    }

    /**
     * Đảm bảo căn hộ / nền đất thuộc đợt đăng ký.
     */
    private function ensureUnitInDot($type, $unitId, $dotId)
    {
        $exists = (new \yii\db\Query())
            ->from($type === 'canho' ? 'dot_canho' : 'dot_nendat')
            ->where([
                'dot_id' => $dotId,
                ($type === 'canho' ? 'canho_id' : 'nendat_id') => $unitId,
            ])
            ->exists();
        if (!$exists) {
            throw new NotFoundHttpException('Căn hộ/nền đất không thuộc đợt đăng ký này.');
        }
    }

    /**
     * Khi render form vào modal (renderAjax), không nạp lại các asset đã có sẵn trên trang chính
     * (jQuery, yii.js, Bootstrap) để tránh ghi đè các plugin đang chạy.
     */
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

    private static function toBool($value)
    {
        return in_array($value, [true, 1, '1', 't', 'true'], true);
    }

    public function actionStep4($id)
    {
        $model = $this->findModel($id);

        // Lấy danh sách hộ dân
        $hoDans = HoDan::find()
            ->innerJoin('dot_hodan', 'dot_hodan.hodan_id = ho_dan.id')
            ->where(['dot_hodan.dot_id' => $id])
            ->all();

        return $this->render('step4', [
            'model' => $model,
            'hoDans' => $hoDans,
        ]);
    }

    /**
     * Calls the service to issue identifiers for a registration round.
     * @param int $id ID of the registration round
     * @return array JSON response
     */
    public function actionCapMaDinhDanh($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $this->findModel($id); // Ensure the model exists and user has access
        try {
            $result = QuytrinhService::capMadinhdanh($id);
            // The service throws an exception on failure, so if we get here, it's a success.
            return ['success' => true, 'message' => 'Cấp mã định danh thành công.'];
        } catch (\Exception $e) {
            Yii::error("Lỗi khi cấp mã định danh cho đợt {$id}: " . $e->getMessage(), 'quytrinh');
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Updates an existing DotDangky model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        $existingFiles = SysFiles::find()->where([
            'object_id' => $model->id,
            'object_type' => DotDangky::class,
            'group_code' => 'DOT_DANG_KY_TAILIEU'
        ])->all();

        if ($model->load($request->post()) && $model->save()) {
            $files = UploadedFile::getInstancesByName('file_attach');
            if (!empty($files)) {
                $path = 'uploads/dot-dang-ky/' . $model->id . '/';
                if (!is_dir($path)) {
                    mkdir($path, 0777, true);
                }

                foreach ($files as $file) {
                    $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                    if ($file->saveAs($path . $fileName)) {
                        $sysFile = new SysFiles();
                        $sysFile->object_id = $model->id;
                        $sysFile->object_type = DotDangky::class;
                        $sysFile->group_code = 'DOT_DANG_KY_TAILIEU';
                        $sysFile->file_name = $file->name;
                        $sysFile->file_path = $path . $fileName;
                        $sysFile->file_ext = $file->extension;
                        $sysFile->file_mime = $file->type;
                        $sysFile->file_size = $file->size;
                        $sysFile->created_at = date('Y-m-d H:i:s');
                        $sysFile->created_by = Yii::$app->user->id ?? null;
                        $sysFile->save();
                    }
                }
            }
            Yii::$app->session->setFlash('success', 'Cập nhật thành công.');
            if ($request->post('save-and-exit')) {
                return $this->redirect($this->getBackListUrl());
            }
            if ($request->post('save-and-continue')) {
                return $this->redirect($this->withContextParams(['select-ccktdc', 'id' => $model->id]));
            }
            return $this->redirect($this->withContextParams(['update', 'id' => $model->id]));
        } else {
            $this->isFromPhuongXa();
            return $this->render('update', [
                'model' => $model,
                'existingFiles' => $existingFiles,
            ]);
        }
    }

    /**
     * Delete an existing DotDangky model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $this->isFromPhuongXa();
        $bocthamSummary = DotDangky::getBocThamSummary($model->id);
        $canhoCount = (int) (new \yii\db\Query())->from('dot_canho')->where(['dot_id' => $model->id])->count();
        $nendatCount = (int) (new \yii\db\Query())->from('dot_nendat')->where(['dot_id' => $model->id])->count();
        $fileCount = (int) SysFiles::find()->where(['object_id' => $model->id, 'object_type' => DotDangky::class])->count();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Chặn xóa nếu đợt đã có căn hộ / nền đất bốc thăm hoặc đã ban hành QĐ ở Bước 3
            if ($bocthamSummary['has_boctham']) {
                $step3Url = Url::to($this->withContextParams(['select-boctham', 'id' => $model->id]));
                return [
                    'title' => '<i class="fa fa-ban text-danger me-1"></i> Không thể xóa Đợt đăng ký #' . $id,
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                        'blocked' => true,
                        'bocthamSummary' => $bocthamSummary,
                        'canhoCount' => $canhoCount,
                        'nendatCount' => $nendatCount,
                        'fileCount' => $fileCount,
                    ]),
                    'footer' => Html::a('<i class="fa fa-dice me-1"></i> Đi tới Bước 3 (Bỏ bốc thăm)', $step3Url, [
                            'class' => 'btn btn-primary float-start',
                            'data-pjax' => 0,
                        ]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            }

            if ($request->isPost) {
                DotDangky::softDeleteWithCascade($model, Yii::$app->user->id ?? null);
                Yii::$app->session->setFlash('success', 'Đã xóa đợt đăng ký "' . $model->ten . '" và làm sạch dữ liệu liên quan.');
                return [
                    'forcedClose' => true,
                    'redirect' => Url::to($this->getBackListUrl()),
                ];
            } else {
                return [
                    'title' => "Xoá Đợt đăng ký #" . $id,
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                        'blocked' => false,
                        'bocthamSummary' => $bocthamSummary,
                        'canhoCount' => $canhoCount,
                        'nendatCount' => $nendatCount,
                        'fileCount' => $fileCount,
                    ]),
                    'footer' => Html::button('<i class="fa fa-trash me-1"></i> Xác nhận xóa', ['class' => 'btn btn-danger float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            }
        } else {
            if ($bocthamSummary['has_boctham']) {
                Yii::$app->session->setFlash('danger', 'Không thể xóa đợt đăng ký "' . $model->ten . '" vì đã có căn hộ/nền đất bốc thăm trong đợt. Vui lòng bỏ hết bốc thăm trước khi xóa.');
            }
            return $this->redirect($this->getBackListUrl());
        }
    }

    public function actionDownloadFile($id)
    {
        $file = SysFiles::findOne($id);
        $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path; // Sử dụng đường dẫn tuyệt đối
        if ($file && file_exists($absoluteFilePath)) {
            return Yii::$app->response->sendFile($absoluteFilePath, $file->file_name);
        }
        throw new NotFoundHttpException('File không tồn tại hoặc đã bị xóa.');
    }

    public function actionDeleteFile($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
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
     * Finds the DotDangky model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return DotDangky the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = DotDangky::findOne($id)) !== null) {
            // Kiểm tra quyền truy cập dữ liệu đối với tài khoản Phường/Xã
            if (!AuthService::isAdmin() && ($phuongxaId = AuthService::getPhuongxaId())) {
                // Kiểm tra xem dự án của đợt đăng ký này có thuộc phường xã của user không
                $hasAccess = (new \yii\db\Query())
                    ->from('duantdc_px')
                    ->where([
                        'duan_id' => $model->duan_id,
                        'phuongxa_id' => $phuongxaId,
                        'status' => 1
                    ])
                    ->exists();

                if (!$hasAccess) {
                    Yii::$app->session->setFlash('danger', 'Bạn không có quyền truy cập dữ liệu đợt đăng ký này (Dự án không thuộc địa bàn).');
                    Yii::$app->response->redirect(Yii::$app->request->referrer ?: ['site/index'])->send();
                    exit;
                }
            }
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionImportHoDan()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $excelTemp = new ExcelTemp();
        $excelTemp->fileupload = UploadedFile::getInstance($excelTemp, 'fileupload');

        $summary = ['new' => 0, 'updated' => 0, 'error' => 0];
        $html = '';

        if ($excelTemp->validate()) {
            $path = 'uploads/temp/';
            if (!is_dir($path)) mkdir($path, 0777, true);
            $fileName = time() . '.' . $excelTemp->fileupload->extension;
            $filePath = $path . $fileName;

            if ($excelTemp->fileupload->saveAs($filePath)) {
                try {
                    $spreadsheet = IOFactory::load($filePath);
                    $sheet = $spreadsheet->getActiveSheet();
                    $rows = $sheet->toArray();
                    // Remove headers (2 rows based on view)
                    array_shift($rows);
                    array_shift($rows);

                    foreach ($rows as $row) {
                        if (empty($row[0])) continue;

                        $ma_hs = (string)$row[0];
                        $model = HoDan::findOne(['ma_hs' => $ma_hs]);
                        $isNew = false;

                        if (!$model) {
                            $model = new HoDan();
                            $model->ma_hs = $ma_hs;
                            $isNew = true;
                        }

                        $model->ten = $row[1] ?? null;
                        $model->cccd = $row[2] ?? null;
                        $model->diachi_thuongtru = $row[3] ?? null;
                        $model->diachi_giaitoa = $row[4] ?? null;
                        $model->giaitoa_id = $row[5] ?? null;
                        $model->vitridat_id = $row[6] ?? null;
                        $model->mota_vitri = $row[7] ?? null;
                        $model->tong_dt_thuhoi = $this->parseNumber($row[8] ?? null);
                        $model->dt_dat_o = $this->parseNumber($row[9] ?? null);
                        $model->dt_dat_nn = $this->parseNumber($row[10] ?? null);
                        $model->dt_dat_khac = $this->parseNumber($row[11] ?? null);
                        $model->giatri_bt_dat_o = $this->parseNumber($row[12] ?? null);
                        $model->tong_giatri_bt_dat = $this->parseNumber($row[13] ?? null);
                        $model->tong_dt_xaydung = $this->parseNumber($row[14] ?? null);
                        $model->dt_nha = $this->parseNumber($row[15] ?? null);
                        $model->dt_congtrinh_khac = $this->parseNumber($row[16] ?? null);
                        $model->dt_san = $this->parseNumber($row[17] ?? null);
                        $model->tong_giatri_bt_ht = $this->parseNumber($row[18] ?? null);
                        $model->hoso_id = $row[19] ?? null;
                        $model->tieuchuan_tdc = $row[20] ?? null;

                        // Map other columns as needed based on HoDan model

                        // if ($duan_id = Yii::$app->request->post('duan_id')) {
                        //     $model->duan_id = $duan_id;
                        // }

                        if ($model->save()) {
                            if ($isNew) $summary['new']++;
                            else $summary['updated']++;
                        } else {
                            $summary['error']++;
                        }

                        $html .= '<tr>';
                        foreach ($row as $cell) {
                            $html .= '<td>' . Html::encode($cell) . '</td>';
                        }
                        $html .= '</tr>';
                    }
                    if (file_exists($filePath)) unlink($filePath);

                    return ['success' => true, 'summary' => $summary, 'html' => $html];
                } catch (\Exception $e) {
                    return ['success' => false, 'error' => $e->getMessage()];
                }
            }
        }
        return ['success' => false, 'error' => implode(', ', $excelTemp->getFirstErrors())];
    }

    private function parseNumber($value)
    {
        if (is_null($value) || trim($value) === '') {
            return null;
        }
        $value = trim($value);
        if (is_numeric($value)) {
            return $value;
        }
        $value = str_replace(' ', '', $value);

        // Try removing commas
        $noComma = str_replace(',', '', $value);
        if (is_numeric($noComma)) {
            return $noComma;
        }

        // Try removing dots
        $noDot = str_replace('.', '', $value);
        if (is_numeric($noDot)) {
            return $noDot;
        }

        // Try VN format
        $vnFormat = str_replace('.', '', $value);
        $vnFormat = str_replace(',', '.', $vnFormat);
        if (is_numeric($vnFormat)) {
            return $vnFormat;
        }

        return 0;
    }

    /**
     * Action to save imported data directly to database
     */
    public function actionSaveImportDirect($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $dotDangky = $this->findModel($id);
        $excelTemp = new ExcelTemp();
        $excelTemp->fileupload = UploadedFile::getInstance($excelTemp, 'fileupload');

        if ($excelTemp->validate()) {
            $path = 'uploads/temp/';
            if (!is_dir($path)) mkdir($path, 0777, true);
            $fileName = time() . '.' . $excelTemp->fileupload->extension;
            $filePath = $path . $fileName;

            if ($excelTemp->fileupload->saveAs($filePath)) {
                try {
                    $spreadsheet = IOFactory::load($filePath);
                    $sheet = $spreadsheet->getActiveSheet();
                    $rows = $sheet->toArray();
                    // Remove headers (2 rows)
                    array_shift($rows);
                    array_shift($rows);

                    $count = 0;
                    $errors = [];

                    foreach ($rows as $index => $row) {
                        if (empty($row[0])) continue;

                        $ma_hs = (string)$row[0];
                        $model = HoDan::findOne(['ma_hs' => $ma_hs]);
                        if (!$model) {
                            $model = new HoDan();
                            $model->ma_hs = $ma_hs;
                        }

                        // Map dữ liệu từ row excel vào model
                        $model->ten = $row[1] ?? null;
                        $model->cccd = $row[2] ?? null;
                        $model->diachi_thuongtru = $row[3] ?? null;
                        $model->diachi_giaitoa = $row[4] ?? null;
                        $model->giaitoa_id = $row[5] ?? null;
                        $model->vitridat_id = $row[6] ?? null;
                        $model->mota_vitri = $row[7] ?? null;
                        $model->tong_dt_thuhoi = $this->parseNumber($row[8] ?? null);
                        $model->dt_dat_o = $this->parseNumber($row[9] ?? null);
                        $model->dt_dat_nn = $this->parseNumber($row[10] ?? null);
                        $model->dt_dat_khac = $this->parseNumber($row[11] ?? null);
                        $model->giatri_bt_dat_o = $this->parseNumber($row[12] ?? null);
                        $model->tong_giatri_bt_dat = $this->parseNumber($row[13] ?? null);
                        $model->tong_dt_xaydung = $this->parseNumber($row[14] ?? null);
                        $model->dt_nha = $this->parseNumber($row[15] ?? null);
                        $model->dt_congtrinh_khac = $this->parseNumber($row[16] ?? null);
                        $model->dt_san = $this->parseNumber($row[17] ?? null);
                        $model->tong_giatri_bt_ht = $this->parseNumber($row[18] ?? null);
                        $model->hoso_id = $row[19] ?? null;
                        $model->soluong = $this->parseNumber($row[20] ?? null);
                        $model->tieuchuan_tdc = $row[21] ?? null;

                        if ($model->save()) {
                            $count++;
                            // Lưu vào bảng trung gian dot_hodan
                            $exists = (new \yii\db\Query())
                                ->from('dot_hodan')
                                ->where([
                                    'dot_id' => $dotDangky->id,
                                    'hodan_id' => $model->id
                                ])
                                ->exists();
                            if (!$exists) {
                                Yii::$app->db->createCommand()->insert('dot_hodan', [
                                    'dot_id' => $dotDangky->id,
                                    'hodan_id' => $model->id,
                                ])->execute();
                            }
                        } else {
                            $errors[] = "MHS $ma_hs: " . implode(', ', $model->getFirstErrors());
                        }
                    }

                    if (file_exists($filePath)) unlink($filePath);

                    if (!empty($errors)) {
                        return [
                            'success' => true,
                            'message' => "Đã lưu $count hộ dân. Có " . count($errors) . " lỗi.",
                            'count' => $count
                        ];
                    }

                    return ['success' => true, 'message' => "Đã lưu thành công $count hộ dân.", 'count' => $count];
                } catch (\Exception $e) {
                    return ['success' => false, 'error' => $e->getMessage()];
                }
            }
        }
        return ['success' => false, 'error' => implode(', ', $excelTemp->getFirstErrors())];
    }

    /**
     * Action to delete ho dan from dot
     */
    public function actionDeleteHodanFromDot()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $request = Yii::$app->request;
        $dot_id = $request->post('dot_id');
        $hodan_id = $request->post('hodan_id');

        if ($dot_id && $hodan_id) {
            try {
                Yii::$app->db->createCommand()
                    ->delete('dot_hodan', ['dot_id' => $dot_id, 'hodan_id' => $hodan_id])
                    ->execute();
                return ['success' => true];
            } catch (\Exception $e) {
                return ['success' => false, 'error' => $e->getMessage()];
            }
        }
        return ['success' => false, 'error' => 'Thiếu dữ liệu'];
    }

    /**
     * Action to get ho dan list for a dot
     */
    public function actionGetHodanList()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $dot_id = Yii::$app->request->get('dot_id');

        if ($dot_id) {
            $hoDans = HoDan::find()
                ->join('INNER JOIN', 'dot_hodan', 'ho_dan.id = dot_hodan.hodan_id')
                ->where(['dot_hodan.dot_id' => $dot_id])
                ->select('ho_dan.*')
                ->asArray()
                ->all();
            return ['success' => true, 'data' => $hoDans];
        }
        return ['success' => false, 'error' => 'Thiếu dữ liệu'];
    }

    /**
     * Renders a modal to select existing HoDan.
     */
    public function actionSelectHodanModal($id)
    {
        $model = $this->findModel($id);
        $searchModel = new \app\modules\quanly\models\HoDanSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Giữ bộ lọc mặc định của HoDanSearch và phân trang nhỏ cho modal
        $dataProvider->pagination->pageSize = 10;

        return $this->renderAjax('select_hodan_modal', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Adds selected HoDan models to a DotDangky round.
     */
    public function actionAddHodanToDot($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $request = Yii::$app->request;
        if ($request->isPost) {
            $hodanIds = $request->post('hodan_ids', []);
            if (!empty($hodanIds)) {
                $count = 0;
                foreach ($hodanIds as $hodanId) {
                    $exists = (new \yii\db\Query())
                        ->from('dot_hodan')
                        ->where(['dot_id' => $id, 'hodan_id' => $hodanId])
                        ->exists();
                    if (!$exists) {
                        Yii::$app->db->createCommand()->insert('dot_hodan', [
                            'dot_id' => $id,
                            'hodan_id' => $hodanId,
                        ])->execute();
                        $count++;
                    }
                }
                return ['success' => true, 'message' => "Đã thêm thành công $count hộ dân vào đợt đăng ký.", 'count' => $count];
            }
            return ['success' => false, 'message' => 'Vui lòng chọn ít nhất một hộ dân.'];
        }
        return ['success' => false, 'message' => 'Yêu cầu không hợp lệ.'];
    }
}
