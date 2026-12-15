<?php

namespace app\modules\phuongxa\controllers;

use Yii;
use app\modules\base\BaseController;
use app\modules\quanly\models\DotDangky;
use app\modules\quanly\models\DotDangkySearch;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\HoDan;
use app\modules\quanly\models\DuanDtcSearch;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\ChungCuSearch;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\KhuTdcSearch;
use yii\data\ArrayDataProvider;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use app\modules\services\QuytrinhService;
use app\modules\commons\models\ResettlementProcess;
use yii\web\UploadedFile;
use app\modules\quanly\models\DotHodan;
use app\modules\quanly\models\DotCanho;
use yii\web\Response;
use app\modules\commons\models\SysFiles;
use app\modules\services\AuthService;
use hcmgis\user\models\Auth;
use yii\db\Query;

/**
 * DuanDtcController implements the CRUD actions for DuanDtc model.
 */
class DuanDtcController extends BaseController
{

    public $const;

    public function init()
    {
        parent::init();
        $this->const = [
            'title' => 'Phường xã',
            'label' => [
                'index' => 'Tìm kiếm',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
            ],
            'url' => [
                'index' => 'Thêm mới',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
            ],
        ];
    }

    /**
     * Lists all DuanDtc models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DuanDtcSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Nếu là tài khoản Phường/Xã, chỉ hiển thị dữ liệu thuộc phường xã đó. Admin thấy tất cả.
        $phuongId = AuthService::getPhuongxaId();
        if (!$phuongId) {
            $phuongId = Yii::$app->request->get('phuongxa_id');
        }
        if ($phuongId && $phuongId > 0) {
            $dataProvider->query->innerJoin('duantdc_px', 'duantdc_px.duan_id = duan_dtc.id')
                ->andWhere(['duantdc_px.phuongxa_id' => $phuongId])
                ->andWhere(['duantdc_px.status' => 1]);
        }

        // Tab "Dự án chưa tạo đợt": chỉ liệt kê các dự án chưa có đợt đăng ký đang hoạt động (tránh trùng lặp với Tab Đợt đăng ký)
        $dataProvider->query->andWhere(
            new \yii\db\Expression('NOT EXISTS (SELECT 1 FROM dot_dangky d_chk WHERE d_chk.duan_id = duan_dtc.id AND d_chk.status = 1)')
        );

        $searchModelDot = new DotDangkySearch();
        $searchDot = Yii::$app->request->get('search_dot');
        $params = Yii::$app->request->queryParams;
        $searchModelDot->load($params);

        $query2 = DotDangky::find()
            ->innerJoin('duan_dtc da_act', 'da_act.id = dot_dangky.duan_id AND da_act.status = 1')
            ->where(['dot_dangky.status' => 1]);

        if ($phuongId && $phuongId > 0) {
            $query2->innerJoin('duantdc_px', 'duantdc_px.duan_id = dot_dangky.duan_id')
                ->andWhere(['duantdc_px.phuongxa_id' => $phuongId])
                ->andWhere(['duantdc_px.status' => 1]);
        }

        if (!empty($searchDot)) {
            $query2->joinWith('duanDtc');
            $query2->andWhere(['or',
                ['ilike', 'dot_dangky.ten', $searchDot],
                ['ilike', 'duan_dtc.ten', $searchDot]
            ]);
        }
        if (!empty($searchModelDot->ten)) {
            $query2->andWhere(['ilike', 'dot_dangky.ten', $searchModelDot->ten]);
        }
        if (!empty($searchModelDot->duan_id)) {
            $query2->andWhere(['dot_dangky.duan_id' => $searchModelDot->duan_id]);
        }

        $models2 = $query2->with('duanDtc')->all();
        $dotIds = \yii\helpers\ArrayHelper::getColumn($models2, 'id');

        // Gộp thống kê căn hộ/nền đất đã chọn vào 1 query
        $statsRaw = empty($dotIds) ? [] : (new Query())
            ->select([
                'dot_id',
                'canho_cnt' => 'COUNT(ho_dan_id) FILTER (WHERE canho_id IS NOT NULL)',
                'nendat_cnt' => 'COUNT(ho_dan_id) FILTER (WHERE nendat_id IS NOT NULL)',
            ])
            ->from('resettlement_process')
            ->where(['dot_id' => $dotIds, 'status' => 'awaitingApproval'])
            ->groupBy('dot_id')
            ->all();
        $statsCanho = \yii\helpers\ArrayHelper::map($statsRaw, 'dot_id', 'canho_cnt');
        $statsNendat = \yii\helpers\ArrayHelper::map($statsRaw, 'dot_id', 'nendat_cnt');

        // Các đợt đã có hồ sơ (dùng cho nút cập nhật/phê duyệt ở _columns2), tránh query exists() từng dòng
        $dotCoHoso = empty($dotIds) ? [] : array_flip((new Query())
            ->select('dot_id')
            ->distinct()
            ->from('resettlement_process')
            ->where(['dot_id' => $dotIds])
            ->column());

        // Các dự án đã có đợt đăng ký: map [duan_id => dot_id mới nhất] (dùng cho _columns1), không phụ thuộc ô tìm kiếm đợt
        $duanIdsTrang = \yii\helpers\ArrayHelper::getColumn($dataProvider->getModels(), 'id');
        $duanCoDot = [];
        if (!empty($duanIdsTrang)) {
            $rowsCoDot = (new Query())
                ->select(['duan_id', 'dot_id' => 'MAX(id)'])
                ->from('dot_dangky')
                ->where(['duan_id' => $duanIdsTrang, 'status' => 1])
                ->groupBy('duan_id')
                ->all();
            foreach ($rowsCoDot as $r) {
                $duanCoDot[(int)$r['duan_id']] = (int)$r['dot_id'];
            }
        }

        $data2 = [];
        foreach ($models2 as $m) {
            $item = $m->attributes; // Convert sang array chứa các db column
            $item['ten_du_an'] = $m->duanDtc ? $m->duanDtc->ten : null;
            $item['co_hoso'] = isset($dotCoHoso[$m->id]);
            $item['canho_dachon'] = (int)($statsCanho[$m->id] ?? 0);
            $item['nendat_dachon'] = (int)($statsNendat[$m->id] ?? 0);
            $item['canho_phucvu'] = $m->canho_phucvu ?? 0;
            $item['nendat_phucvu'] = $m->nendat_phucvu ?? 0;
            $data2[] = $item;
        }

        $dataProvider2 = new ArrayDataProvider([
            'allModels' => $data2,
            'pagination' => [
                'pageSize' => 10,
                'pageParam' => 'page-dot',
            ],
            'sort' => [
                'sortParam' => 'sort-dot',
                'attributes' => ['ten', 'created_at', 'thoihan', 'canho_phucvu', 'canho_dachon', 'nendat_phucvu', 'nendat_dachon'],
            ],
        ]);

        // Lấy danh sách hồ sơ chờ phê duyệt (không lọc theo đợt)
        $queryApproval = ResettlementProcess::find()
            ->innerJoin('dot_dangky', 'dot_dangky.id = resettlement_process.dot_id AND dot_dangky.status = 1')
            ->innerJoin('duan_dtc da_ap', 'da_ap.id = dot_dangky.duan_id AND da_ap.status = 1')
            ->where(['resettlement_process.status' => 'awaitingApproval'])
            ->joinWith(['hoDan', 'canho.chungcu', 'nendat.khuTdc'])
            ->with('dot');

        if ($phuongId && $phuongId > 0) {
            $queryApproval->innerJoin('duantdc_px', 'duantdc_px.duan_id = dot_dangky.duan_id')
                ->andWhere(['duantdc_px.phuongxa_id' => $phuongId])
                ->andWhere(['duantdc_px.status' => 1]);
        }

        $dataProviderApproval = new ActiveDataProvider([
            'query' => $queryApproval,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        // Add DataProviders for Chung Cu and Khu TDC
        $searchModelChungCu = new ChungCuSearch();
        $searchChungCu = Yii::$app->request->get('search_chungcu');
        $searchModelChungCu->load($params);

        $queryChungCuList = ChungCu::find()->with(['phuongxa', 'duan'])->where(['status' => 1]);
        if ($phuongId && $phuongId > 0) {
            $queryChungCuList->andWhere(['phuongxa_id' => $phuongId]);
        }
        if (!empty($searchChungCu)) {
            $queryChungCuList->andWhere(['or',
                ['ilike', 'ten_chungcu', $searchChungCu],
                ['ilike', 'diachi', $searchChungCu],
                ['ilike', 'ma_dinhdanh', $searchChungCu],
                ['ilike', 'donvi_quanly', $searchChungCu],
            ]);
        }
        if (!empty($searchModelChungCu->ma_dinhdanh)) {
            $queryChungCuList->andWhere(['ilike', 'ma_dinhdanh', $searchModelChungCu->ma_dinhdanh]);
        }
        if (!empty($searchModelChungCu->ten_chungcu)) {
            $queryChungCuList->andWhere(['or',
                ['ilike', 'ten_chungcu', $searchModelChungCu->ten_chungcu],
                ['ilike', 'diachi', $searchModelChungCu->ten_chungcu],
            ]);
        }
        if (!empty($searchModelChungCu->diachi)) {
            $queryChungCuList->andWhere(['ilike', 'diachi', $searchModelChungCu->diachi]);
        }
        if (!empty($searchModelChungCu->donvi_quanly)) {
            $queryChungCuList->andWhere(['ilike', 'donvi_quanly', $searchModelChungCu->donvi_quanly]);
        }

        $dataProviderChungCu = new ActiveDataProvider([
            'query' => $queryChungCuList,
            'pagination' => ['pageSize' => 10, 'pageParam' => 'page-cc'],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC], 'sortParam' => 'sort-cc'],
        ]);

        $searchModelKhuTdc = new KhuTdcSearch();
        $searchKhuTdc = Yii::$app->request->get('search_khutdc');
        $searchModelKhuTdc->load($params);

        $queryKhuTdcList = KhuTdc::find()->with(['phuongxa', 'duan'])->where(['status' => 1]);
        if ($phuongId && $phuongId > 0) {
            $queryKhuTdcList->andWhere(['phuongxa_id' => $phuongId]);
        }
        if (!empty($searchKhuTdc)) {
            $queryKhuTdcList->andWhere(['or',
                ['ilike', 'ten_khu', $searchKhuTdc],
                ['ilike', 'diachi', $searchKhuTdc],
                ['ilike', 'ma_dinhdanh', $searchKhuTdc],
                ['ilike', 'donvi_quanly', $searchKhuTdc],
            ]);
        }
        if (!empty($searchModelKhuTdc->ma_dinhdanh)) {
            $queryKhuTdcList->andWhere(['ilike', 'ma_dinhdanh', $searchModelKhuTdc->ma_dinhdanh]);
        }
        if (!empty($searchModelKhuTdc->ten_khu)) {
            $queryKhuTdcList->andWhere(['or',
                ['ilike', 'ten_khu', $searchModelKhuTdc->ten_khu],
                ['ilike', 'diachi', $searchModelKhuTdc->ten_khu],
            ]);
        }
        if (!empty($searchModelKhuTdc->diachi)) {
            $queryKhuTdcList->andWhere(['ilike', 'diachi', $searchModelKhuTdc->diachi]);
        }
        if (!empty($searchModelKhuTdc->donvi_quanly)) {
            $queryKhuTdcList->andWhere(['ilike', 'donvi_quanly', $searchModelKhuTdc->donvi_quanly]);
        }

        $dataProviderKhuTdc = new ActiveDataProvider([
            'query' => $queryKhuTdcList,
            'pagination' => ['pageSize' => 10, 'pageParam' => 'page-ktdc'],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC], 'sortParam' => 'sort-ktdc'],
        ]);

        // Thống kê chi tiết số căn hộ / nền đất theo tiến độ của trang hiện tại (1 query GROUP BY)
        $chungCuIds = $dataProviderChungCu->getKeys();
        $canhoStatsByChungCu = empty($chungCuIds) ? [] : \yii\helpers\ArrayHelper::index((new Query())
            ->select([
                'chungcu_id',
                'tong' => 'COUNT(*)',
                'chua_botri' => 'COUNT(*) FILTER (WHERE tiendo_id = 1)',
                'da_co_qd' => 'COUNT(*) FILTER (WHERE tiendo_id = 3)',
                'da_bangiao' => 'COUNT(*) FILTER (WHERE tiendo_id = 2)',
                'con_trong' => 'COUNT(*) FILTER (WHERE tiendo_id IN (1, 3, 4))',
            ])
            ->from('can_ho')
            ->where(['status' => 1, 'chungcu_id' => $chungCuIds])
            ->groupBy('chungcu_id')
            ->all(), 'chungcu_id');

        $khuTdcIds = $dataProviderKhuTdc->getKeys();
        $nendatStatsByKhuTdc = empty($khuTdcIds) ? [] : \yii\helpers\ArrayHelper::index((new Query())
            ->select([
                'khu_tdc_id',
                'tong' => 'COUNT(*)',
                'chua_botri' => 'COUNT(*) FILTER (WHERE tiendo_id = 1)',
                'da_co_qd' => 'COUNT(*) FILTER (WHERE tiendo_id = 3)',
                'da_bangiao' => 'COUNT(*) FILTER (WHERE tiendo_id = 2)',
                'con_trong' => 'COUNT(*) FILTER (WHERE tiendo_id IN (1, 3, 4))',
            ])
            ->from('nen_dat')
            ->where(['status' => 1, 'khu_tdc_id' => $khuTdcIds])
            ->groupBy('khu_tdc_id')
            ->all(), 'khu_tdc_id');

        // Thống kê tổng cho toàn bộ đợt của phường (không phụ thuộc ô tìm kiếm)
        $allDotQuery = (new Query())
            ->from('dot_dangky')
            ->innerJoin('duan_dtc da_all', 'da_all.id = dot_dangky.duan_id AND da_all.status = 1')
            ->where(['dot_dangky.status' => 1]);
        if ($phuongId && $phuongId > 0) {
            $allDotQuery->innerJoin('duantdc_px', 'duantdc_px.duan_id = dot_dangky.duan_id')
                ->andWhere(['duantdc_px.phuongxa_id' => $phuongId])
                ->andWhere(['duantdc_px.status' => 1]);
        }

        $nhucau = (clone $allDotQuery)
            ->select([
                'nhucau_canho' => 'SUM(dot_dangky.nhucau_canho)',
                'nhucau_nendat' => 'SUM(dot_dangky.nhucau_nendat)',
            ])
            ->one();
        $totalNhucauCanho = (float) ($nhucau['nhucau_canho'] ?? 0);
        $totalNhucauNendat = (float) ($nhucau['nhucau_nendat'] ?? 0);

        $dachon = (new Query())
            ->select([
                'canho' => 'COUNT(*) FILTER (WHERE canho_id IS NOT NULL)',
                'nendat' => 'COUNT(*) FILTER (WHERE nendat_id IS NOT NULL)',
            ])
            ->from('resettlement_process')
            ->where(['status' => 'awaitingApproval', 'dot_id' => (clone $allDotQuery)->select('dot_dangky.id')])
            ->one();
        $totalCanhoDachon = (int) ($dachon['canho'] ?? 0);
        $totalNendatDachon = (int) ($dachon['nendat'] ?? 0);

        $canhoPhucvuQuery = (new Query())
            ->from('dot_canho')
            ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
            ->innerJoin('dot_dangky', 'dot_dangky.id = dot_canho.dot_id')
            ->innerJoin('duan_dtc', 'duan_dtc.id = dot_dangky.duan_id AND duan_dtc.status = 1')
            ->where([
                'can_ho.tiendo_id' => 1,
                'can_ho.status' => 1,
                'dot_canho.status' => 1,
                'dot_dangky.status' => 1,
            ]);
        if ($phuongId && $phuongId > 0) {
            $canhoPhucvuQuery->innerJoin('duantdc_px', 'duantdc_px.duan_id = dot_dangky.duan_id')
                ->andWhere(['duantdc_px.phuongxa_id' => $phuongId])
                ->andWhere(['duantdc_px.status' => 1]);
        }
        $totalCanhoPhucvu = (int) $canhoPhucvuQuery->count('DISTINCT can_ho.id');

        $nendatPhucvuQuery = (new Query())
            ->from('dot_nendat')
            ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
            ->innerJoin('dot_dangky', 'dot_dangky.id = dot_nendat.dot_id')
            ->innerJoin('duan_dtc', 'duan_dtc.id = dot_dangky.duan_id AND duan_dtc.status = 1')
            ->where([
                'nen_dat.tiendo_id' => 1,
                'nen_dat.status' => 1,
                'dot_nendat.status' => 1,
                'dot_dangky.status' => 1,
            ]);
        if ($phuongId && $phuongId > 0) {
            $nendatPhucvuQuery->innerJoin('duantdc_px', 'duantdc_px.duan_id = dot_dangky.duan_id')
                ->andWhere(['duantdc_px.phuongxa_id' => $phuongId])
                ->andWhere(['duantdc_px.status' => 1]);
        }
        $totalNendatPhucvu = (int) $nendatPhucvuQuery->count('DISTINCT nen_dat.id');

        $chartDataByWard = [];
        if (!$phuongId) {
            $nhucauRaw = (new Query())
                ->select(['px.phuongxa_id', 'SUM(dot.nhucau_canho) as nhucau_canho', 'SUM(dot.nhucau_nendat) as nhucau_nendat'])
                ->from(['dot' => 'dot_dangky'])
                ->innerJoin('duan_dtc da', 'da.id = dot.duan_id AND da.status = 1')
                ->innerJoin('duantdc_px px', 'px.duan_id = dot.duan_id')
                ->where(['dot.status' => 1, 'px.status' => 1])
                ->groupBy('px.phuongxa_id')
                ->all();

            $canhoPhucvuRaw = (new Query())
                ->select(['px.phuongxa_id', 'COUNT(DISTINCT can_ho.id) as canho_phucvu'])
                ->from('dot_canho')
                ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
                ->innerJoin('dot_dangky', 'dot_dangky.id = dot_canho.dot_id')
                ->innerJoin('duan_dtc da', 'da.id = dot_dangky.duan_id AND da.status = 1')
                ->innerJoin('duantdc_px px', 'px.duan_id = dot_dangky.duan_id')
                ->where([
                    'can_ho.tiendo_id' => 1,
                    'can_ho.status' => 1,
                    'dot_canho.status' => 1,
                    'dot_dangky.status' => 1,
                    'px.status' => 1,
                ])
                ->groupBy('px.phuongxa_id')
                ->all();

            $nendatPhucvuRaw = (new Query())
                ->select(['px.phuongxa_id', 'COUNT(DISTINCT nen_dat.id) as nendat_phucvu'])
                ->from('dot_nendat')
                ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
                ->innerJoin('dot_dangky', 'dot_dangky.id = dot_nendat.dot_id')
                ->innerJoin('duan_dtc da', 'da.id = dot_dangky.duan_id AND da.status = 1')
                ->innerJoin('duantdc_px px', 'px.duan_id = dot_dangky.duan_id')
                ->where([
                    'nen_dat.tiendo_id' => 1,
                    'nen_dat.status' => 1,
                    'dot_nendat.status' => 1,
                    'dot_dangky.status' => 1,
                    'px.status' => 1,
                ])
                ->groupBy('px.phuongxa_id')
                ->all();

            $dachonRaw = (new Query())
                ->select([
                    'px.phuongxa_id',
                    'canho_dachon' => 'COUNT(rp.ho_dan_id) FILTER (WHERE rp.canho_id IS NOT NULL)',
                    'nendat_dachon' => 'COUNT(rp.ho_dan_id) FILTER (WHERE rp.nendat_id IS NOT NULL)',
                ])
                ->from(['rp' => 'resettlement_process'])
                ->innerJoin('dot_dangky dot', 'dot.id = rp.dot_id')
                ->innerJoin('duan_dtc da', 'da.id = dot.duan_id AND da.status = 1')
                ->innerJoin('duantdc_px px', 'px.duan_id = dot.duan_id')
                ->where(['rp.status' => 'awaitingApproval', 'dot.status' => 1, 'px.status' => 1])
                ->andWhere(['or', ['is not', 'rp.canho_id', null], ['is not', 'rp.nendat_id', null]])
                ->groupBy('px.phuongxa_id')
                ->all();

            $combined = [];
            foreach ($nhucauRaw as $r) { $combined[$r['phuongxa_id']] = ['nhucau_canho' => (int)$r['nhucau_canho'], 'nhucau_nendat' => (int)$r['nhucau_nendat'], 'canho_phucvu' => 0, 'nendat_phucvu' => 0, 'canho_dachon' => 0, 'nendat_dachon' => 0]; }
            foreach ($canhoPhucvuRaw as $r) { if (!isset($combined[$r['phuongxa_id']])) $combined[$r['phuongxa_id']] = ['nhucau_canho'=>0,'nhucau_nendat'=>0,'canho_phucvu'=>0,'nendat_phucvu'=>0,'canho_dachon'=>0,'nendat_dachon'=>0]; $combined[$r['phuongxa_id']]['canho_phucvu'] = (int)$r['canho_phucvu']; }
            foreach ($nendatPhucvuRaw as $r) { if (!isset($combined[$r['phuongxa_id']])) $combined[$r['phuongxa_id']] = ['nhucau_canho'=>0,'nhucau_nendat'=>0,'canho_phucvu'=>0,'nendat_phucvu'=>0,'canho_dachon'=>0,'nendat_dachon'=>0]; $combined[$r['phuongxa_id']]['nendat_phucvu'] = (int)$r['nendat_phucvu']; }
            foreach ($dachonRaw as $r) { if (!isset($combined[$r['phuongxa_id']])) $combined[$r['phuongxa_id']] = ['nhucau_canho'=>0,'nhucau_nendat'=>0,'canho_phucvu'=>0,'nendat_phucvu'=>0,'canho_dachon'=>0,'nendat_dachon'=>0]; $combined[$r['phuongxa_id']]['canho_dachon'] = (int)$r['canho_dachon']; $combined[$r['phuongxa_id']]['nendat_dachon'] = (int)$r['nendat_dachon']; }

            $danhmuc = \app\modules\services\DanhmucServices::getDanhmuc();
            $pxMap = \yii\helpers\ArrayHelper::map($danhmuc['phuongxa'] ?? [], 'id', 'ten');
            foreach ($combined as $pxId => $data) { if (isset($pxMap[$pxId])) { $data['ten_phuong'] = $pxMap[$pxId]; $chartDataByWard[] = $data; } }
            usort($chartDataByWard, function($a, $b) { return strcmp($a['ten_phuong'], $b['ten_phuong']); });
        }

        // Xác định tab đang mở (mặc định là Tab Đợt đăng ký; tự động chuyển sang Tab Chưa tạo đợt khi lọc/phân trang bảng dự án hoặc khi chưa có đợt nào)
        $tabParam = Yii::$app->request->get('tab');
        if (in_array($tabParam, ['dot', 'chua-tao'], true)) {
            $activeTab = $tabParam;
        } elseif (Yii::$app->request->get('DuanDtcSearch') !== null || Yii::$app->request->get('page') !== null) {
            $activeTab = 'chua-tao';
        } elseif ($dataProvider2->getTotalCount() === 0 && $dataProvider->getTotalCount() > 0) {
            $activeTab = 'chua-tao';
        } else {
            $activeTab = 'dot';
        }

        // Xác định tab Quỹ Chung cư / Khu HTKT đang mở
        $fundTabParam = Yii::$app->request->get('fund_tab');
        if (in_array($fundTabParam, ['chungcu', 'khutdc'], true)) {
            $activeFundTab = $fundTabParam;
        } elseif (Yii::$app->request->get('search_khutdc') !== null || Yii::$app->request->get('KhuTdcSearch') !== null || Yii::$app->request->get('page-ktdc') !== null) {
            $activeFundTab = 'khutdc';
        } elseif ($dataProviderChungCu->getTotalCount() === 0 && $dataProviderKhuTdc->getTotalCount() > 0) {
            $activeFundTab = 'khutdc';
        } else {
            $activeFundTab = 'chungcu';
        }

        return $this->render('index', [
            'activeTab' => $activeTab,
            'activeFundTab' => $activeFundTab,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'searchModelDot' => $searchModelDot,
            'searchDot' => $searchDot,
            'dataProvider2' => $dataProvider2,
            'dataProviderApproval' => $dataProviderApproval,
            'searchModelChungCu' => $searchModelChungCu,
            'searchChungCu' => $searchChungCu,
            'dataProviderChungCu' => $dataProviderChungCu,
            'searchModelKhuTdc' => $searchModelKhuTdc,
            'searchKhuTdc' => $searchKhuTdc,
            'dataProviderKhuTdc' => $dataProviderKhuTdc,
            'const' => $this->const,
            'totalNhucauCanho' => $totalNhucauCanho,
            'totalNhucauNendat' => $totalNhucauNendat,
            'totalCanhoPhucvu' => $totalCanhoPhucvu,
            'totalNendatPhucvu' => $totalNendatPhucvu,
            'totalCanhoDachon' => $totalCanhoDachon,
            'totalNendatDachon' => $totalNendatDachon,
            'chartDataByWard' => $chartDataByWard,
            'duanCoDot' => $duanCoDot,
            'canhoStatsByChungCu' => $canhoStatsByChungCu,
            'nendatStatsByKhuTdc' => $nendatStatsByKhuTdc,
        ]);
    }


    /**
     * Hợp nhất chi tiết đợt đăng ký về /quanly/dot-dangky/view với ngữ cảnh from=phuongxa
     * để lùi ra luôn quay về trang /phuongxa/duan-dtc/index, tránh trùng lặp 2 màn hình.
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->redirect(['/quanly/dot-dangky/view', 'id' => $id, 'from' => 'phuongxa']);
    }

    /**
     * Detail HoDan model.
     * @return mixed
     */
    public function actionHodan($id)
    {
        $model = HoDan::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        return $this->render('hodan', [
            'model' => $model,
        ]);
    }

    public function actionTest()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $request = Yii::$app->request;
        $dotdangkyId = $request->post('id');

        if (!$dotdangkyId) {
            return ['success' => false, 'message' => 'Không tìm thấy ID đợt đăng ký.'];
        }
        try {
            $result = QuytrinhService::capMadinhdanh($dotdangkyId);
            //dd($result);
            return ['success' => true];
        } catch (\Throwable $th) {
            return ['success' => false, 'message' => $th->getMessage()];
        }
    }

    public function actionPheduyet($id)
    {
        $model = DotDangky::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Không tìm thấy đợt đăng ký.');
        }

        // the ResettlementProcess table stores dot_id rather than dot_dangky_id
        $query = ResettlementProcess::find()->where(['dot_id' => $id]);
        // load related household and apartment via canho
        $query->joinWith(['hoDan', 'canho.chungcu']);

        $request = Yii::$app->request;
        if ($name = $request->get('search_name')) {
            $query->andFilterWhere(['ilike', 'ho_dan.ten', $name]);
        }
        if ($cccd = $request->get('search_cccd')) {
            $query->andFilterWhere(['ilike', 'ho_dan.cccd', $cccd]);
        }
        if ($apt = $request->get('search_apartment')) {
            // apartment search uses canho relation
            $query->andFilterWhere(['ilike', 'can_ho.sohieu_can', $apt]);
        }
        if ($status = $request->get('search_status')) {
            $query->andFilterWhere(['resettlement_process.status' => $status]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('pheduyet', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionApproveProcess($id)
    {
        $request = Yii::$app->request;
        $process = ResettlementProcess::findOne($id);
        
        if (!$process) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ.');
        }

        // Lấy danh sách file đã tải lên
        $existingFiles = SysFiles::find()->where([
            'object_id' => $id,
            'object_type' => ResettlementProcess::class,
            'group_code' => 'PHE_DUYET'
        ])->all();

        if ($request->isPost) {
            $status = $request->post('status');
            
            // Xử lý file đính kèm
            $files = UploadedFile::getInstancesByName('file_attach');
            if (!empty($files)) {
                $path = 'uploads/approval/' . $process->id . '/';
                if (!is_dir($path)) mkdir($path, 0777, true);
                
                foreach ($files as $file) {
                    $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                    if ($file->saveAs($path . $fileName)) {
                        // Lưu thông tin file vào bảng sys_files
                        $sysFile = new SysFiles();
                        $sysFile->object_id = $process->id;
                        $sysFile->object_type = ResettlementProcess::class; // Hoặc 'ResettlementProcess'
                        $sysFile->group_code = 'PHE_DUYET'; // Mã nhóm để phân loại file
                        $sysFile->file_name = $file->name; // Tên gốc của file
                        $sysFile->file_path = $path . $fileName; // Đường dẫn lưu trữ
                        $sysFile->file_ext = $file->extension;
                        $sysFile->file_mime = $file->type;
                        $sysFile->file_size = $file->size;
                        $sysFile->created_at = date('Y-m-d H:i:s');
                        $sysFile->created_by = Yii::$app->user->id ?? null;
                        $sysFile->save();
                    }
                }
            }

            // Kiểm tra logic bắt buộc file nếu là Phê duyệt
            if ($status == 'contractSigning') {
                $fileCount = SysFiles::find()->where([
                    'object_id' => $id,
                    'object_type' => ResettlementProcess::class,
                    'group_code' => 'PHE_DUYET'
                ])->count();

                if ($fileCount == 0) {
                    Yii::$app->session->setFlash('error', 'Vui lòng đính kèm tài liệu trước khi phê duyệt.');
                    return $this->redirect(['index']);
                }
            }

            $process->status = $status;
            if ($process->save()) {
                try {
                    \app\modules\quanly\services\NotificationService::notifyByType(
                        'pheduyet_quytrinh',
                        'Cập nhật phê duyệt quy trình #' . $process->id,
                        'Hồ sơ quy trình tái định cư vừa chuyển sang trạng thái: ' . $status,
                        \yii\helpers\Url::to(['/phuongxa/duan-dtc/pheduyet']),
                        [
                            'module' => 'phuongxa',
                            'ref_table' => 'resettlement_process',
                            'ref_id' => $process->id,
                            'exclude_user_id' => Yii::$app->user->id ?? null,
                        ]
                    );
                } catch (\Throwable $e) {
                }
                if ($request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'forceClose' => true,
                        'forceReload' => '#pjax-pheduyet'
                    ];
                }
                return $this->redirect(['index']);
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Phê duyệt hồ sơ",
                'content' => $this->renderAjax('approval-form', [
                    'model' => $process,
                    'existingFiles' => $existingFiles,
                ]),
                'footer' => ''
            ];
        }

        return $this->render('approval-form', [
            'model' => $process,
            'existingFiles' => $existingFiles,
        ]);
    }

    public function actionUploadProcess($id)
    {
        $request = Yii::$app->request;
        $process = ResettlementProcess::findOne($id);
        
        if (!$process) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ.');
        }

        // Lấy danh sách file đã tải lên
        $existingFiles = SysFiles::find()->where([
            'object_id' => $id,
            'object_type' => ResettlementProcess::class,
            'group_code' => 'PHE_DUYET'
        ])->all();

        if ($request->isPost) {
            // Xử lý file đính kèm
            $files = UploadedFile::getInstancesByName('file_attach');
            if (!empty($files)) {
                $path = 'uploads/approval/' . $process->id . '/';
                if (!is_dir($path)) mkdir($path, 0777, true);
                
                foreach ($files as $file) {
                    $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                    if ($file->saveAs($path . $fileName)) {
                        // Lưu thông tin file vào bảng sys_files
                        $sysFile = new SysFiles();
                        $sysFile->object_id = $process->id;
                        $sysFile->object_type = ResettlementProcess::class;
                        $sysFile->group_code = 'PHE_DUYET';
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

            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'forceClose' => true,
                    'forceReload' => '#pjax-pheduyet'
                ];
            }
            return $this->redirect(['pheduyet', 'id' => $process->dot_id]);
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Quản lý tài liệu",
                'content' => $this->renderAjax('upload-form', [
                    'model' => $process,
                    'existingFiles' => $existingFiles,
                ]),
                'footer' => ''
            ];
        }

        return $this->render('upload-form', [
            'model' => $process,
            'existingFiles' => $existingFiles,
        ]);
    }

    public function actionDownloadFile($id)
    {
        $file = SysFiles::findOne($id);
        $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path;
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
     * Finds the DuanDtc model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return DuanDtc the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = DuanDtc::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
