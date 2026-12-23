<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\DotDangky;
use app\modules\quanly\models\DuAn;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\NenDat;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error', 'captcha', 'thongke'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index', 'search', 'heatmap-nhucau', 'dashboard-map-data', 'dashboard-map-detail'],
                        'allow' => true,
                        'roles' => (isset(Yii::$app->params['require_login']) && Yii::$app->params['require_login']) ? ['@'] : ['?', '@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $db = Yii::$app->db;

        // 1. CHUNG CU / CAN HO (status = 1)
        $countChungCu = (int) ChungCu::find()->where(['status' => 1])->count();
        $countCanHo = (int) CanHo::find()->where(['status' => 1])->count();
        $canHoDaNhan = (int) CanHo::find()->where(['status' => 1, 'da_tiepnhan' => true])->count();
        $canHoChuaNhan = max(0, $countCanHo - $canHoDaNhan);
        $countCanHoDaBanGiao = (int) CanHo::find()->where(['status' => 1, 'tiendo_id' => 2])->count();
        $countCanHoTamCu = (int) CanHo::find()->where(['status' => 1, 'hinhthucbotri_id' => 1])->count();
        $countCanHoChuaBoTri = (int) CanHo::find()->where(['status' => 1, 'tiendo_id' => 1])->count();
        $countCanHoDaBoTri = (int) CanHo::find()->where(['status' => 1, 'tiendo_id' => 3])->count();
        $countCanHoDaDuaVaoPaBt = 0;
        $countCanHoQdKhongSuDung = (int) CanHo::find()->where(['status' => 1, 'qd_khong_sudung' => true])->count();

        // Tap Trong (tiendo_id IN (1, 3))
        $canHoTrong = $countCanHoChuaBoTri + $countCanHoDaBoTri;
        $canHoTrongDaChon = (int) $db->createCommand("
            SELECT COUNT(DISTINCT ch.id)
            FROM can_ho ch
            INNER JOIN dot_canho dc ON dc.canho_id = ch.id AND dc.status = 1
            INNER JOIN dot_dangky dd ON dd.id = dc.dot_id AND dd.status = 1
            INNER JOIN duan_dtc da ON da.id = dd.duan_id AND da.status = 1
            WHERE ch.status = 1 AND ch.tiendo_id IN (1, 3)
        ")->queryScalar();
        $canHoTrongChuaChon = max(0, $canHoTrong - $canHoTrongDaChon);
        $canHoTrongDaBocTham = (int) $db->createCommand("
            SELECT COUNT(*) FROM can_ho
            WHERE status = 1 AND tiendo_id IN (1, 3) AND trangthai_boctham IS TRUE
        ")->queryScalar();
        $canHoTrongChuaBocTham = max(0, $canHoTrong - $canHoTrongDaBocTham);
        $canHoTrongDaCoQd = $countCanHoDaBoTri;
        $canHoTrongChuaCoQd = $countCanHoChuaBoTri;

        // 2. KHU TDC / NEN DAT (loai tru nen_dat.tiendo_id IS NULL theo Muc 2.3)
        $countKhuTdc = (int) KhuTdc::find()->where(['status' => 1])->count();
        $countNenDat = (int) NenDat::find()->where(['status' => 1])->andWhere(['is not', 'tiendo_id', null])->count();
        $nenDatDaNhan = (int) NenDat::find()->where(['status' => 1, 'da_tiepnhan' => true])->andWhere(['is not', 'tiendo_id', null])->count();
        $nenDatChuaNhan = max(0, $countNenDat - $nenDatDaNhan);
        $countNenDatDaBanGiao = (int) NenDat::find()->where(['status' => 1, 'tiendo_id' => 2])->count();
        $countNenDatChuaBoTri = (int) NenDat::find()->where(['status' => 1, 'tiendo_id' => 1])->count();
        $countNenDatDaBoTri = (int) NenDat::find()->where(['status' => 1, 'tiendo_id' => 3])->count();
        $countNenDatDaDuaVaoPaBt = 0;
        $countNenDatQdKhongSuDung = (int) NenDat::find()->where(['status' => 1, 'qd_khong_sudung' => true])->andWhere(['is not', 'tiendo_id', null])->count();
        $countNenDatNullTiendo = (int) NenDat::find()->where(['status' => 1])->andWhere(['is', 'tiendo_id', null])->count();

        // Tap Trong (tiendo_id IN (1, 3))
        $nenDatTrong = $countNenDatChuaBoTri + $countNenDatDaBoTri;
        $nenDatTrongDaChon = (int) $db->createCommand("
            SELECT COUNT(DISTINCT nd.id)
            FROM nen_dat nd
            INNER JOIN dot_nendat dn ON dn.nendat_id = nd.id AND dn.status = 1
            INNER JOIN dot_dangky dd ON dd.id = dn.dot_id AND dd.status = 1
            INNER JOIN duan_dtc da ON da.id = dd.duan_id AND da.status = 1
            WHERE nd.status = 1 AND nd.tiendo_id IN (1, 3)
        ")->queryScalar();
        $nenDatTrongChuaChon = max(0, $nenDatTrong - $nenDatTrongDaChon);
        $nenDatTrongDaBocTham = (int) $db->createCommand("
            SELECT COUNT(*) FROM nen_dat
            WHERE status = 1 AND tiendo_id IN (1, 3) AND trangthai_boctham IS TRUE
        ")->queryScalar();
        $nenDatTrongChuaBocTham = max(0, $nenDatTrong - $nenDatTrongDaBocTham);
        $nenDatTrongDaCoQd = $countNenDatDaBoTri;
        $nenDatTrongChuaCoQd = $countNenDatChuaBoTri;

        $countDuanDtc = DuanDtc::find()->where(['status' => 1])->count();
        $countDuAn = DuAn::find()->where(['status' => 1])->count();

        $sumSoHoAnhHuong = DuanDtc::find()->where(['status' => 1])->sum('soho_anhhuong');
        $sumNhuCauCanHo = DotDangky::find()
            ->innerJoin('duan_dtc da', 'da.id = dot_dangky.duan_id AND da.status = 1')
            ->where(['dot_dangky.status' => 1])
            ->sum('dot_dangky.nhucau_canho');
        $sumNhuCauNenDat = DotDangky::find()
            ->innerJoin('duan_dtc da', 'da.id = dot_dangky.duan_id AND da.status = 1')
            ->where(['dot_dangky.status' => 1])
            ->sum('dot_dangky.nhucau_nendat');

        // Nhu cầu TĐC dự kiến: số căn hộ / nền đất phường-xã đã chọn trong các đợt đăng ký đang hoạt động
        $canHoDaChonQuery = (new \yii\db\Query())
            ->from('dot_canho')
            ->innerJoin('dot_dangky', 'dot_dangky.id = dot_canho.dot_id')
            ->innerJoin('duan_dtc', 'duan_dtc.id = dot_dangky.duan_id AND duan_dtc.status = 1')
            ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
            ->where(['dot_canho.status' => 1, 'dot_dangky.status' => 1, 'can_ho.status' => 1]);
        $nenDatDaChonQuery = (new \yii\db\Query())
            ->from('dot_nendat')
            ->innerJoin('dot_dangky', 'dot_dangky.id = dot_nendat.dot_id')
            ->innerJoin('duan_dtc', 'duan_dtc.id = dot_dangky.duan_id AND duan_dtc.status = 1')
            ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
            ->where(['dot_nendat.status' => 1, 'dot_dangky.status' => 1, 'nen_dat.status' => 1])
            ->andWhere(['is not', 'nen_dat.tiendo_id', null]);

        $nhuCauCanHoDuKien = (int)(clone $canHoDaChonQuery)->count('DISTINCT can_ho.id');
        $nhuCauNenDatDuKien = (int)(clone $nenDatDaChonQuery)->count('DISTINCT nen_dat.id');

        // Số căn hộ / nền đất đã chọn và đã bốc thăm
        $canHoDaBocTham = (int)(clone $canHoDaChonQuery)->andWhere(['can_ho.trangthai_boctham' => true])->count('DISTINCT can_ho.id');
        $nenDatDaBocTham = (int)(clone $nenDatDaChonQuery)->andWhere(['nen_dat.trangthai_boctham' => true])->count('DISTINCT nen_dat.id');

        // Nhu cầu TĐC thực tế = Đã chọn - Đã bốc thăm
        $nhuCauCanHoThucTe = max(0, $nhuCauCanHoDuKien - $canHoDaBocTham);
        $nhuCauNenDatThucTe = max(0, $nhuCauNenDatDuKien - $nenDatDaBocTham);

        $countHoSoDangKy = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'awaitingApproval'])
            ->count();

        $countHoSoDaPheDuyet = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'approved'])
            ->count();

        $countHoSoDangXuLy = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'inProgress'])
            ->count();

        $countHoSoTuChoi = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'Cancelled'])
            ->count();

        $countDuanDtcDaPhanBo = (new \yii\db\Query())
            ->select('duan_dtc.id')
            ->distinct()
            ->from('duan_dtc')
            ->innerJoin('dot_dangky', 'dot_dangky.duan_id = duan_dtc.id')
            ->where(['duan_dtc.status' => 1, 'dot_dangky.status' => 1])
            ->andWhere([
                'OR',
                [
                    'exists',
                    (new \yii\db\Query())
                        ->from('dot_canho')
                        ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
                        ->where('dot_canho.dot_id = dot_dangky.id')
                        ->andWhere(['dot_canho.status' => 1, 'can_ho.status' => 1]),
                ],
                [
                    'exists',
                    (new \yii\db\Query())
                        ->from('dot_nendat')
                        ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
                        ->where('dot_nendat.dot_id = dot_dangky.id')
                        ->andWhere(['dot_nendat.status' => 1, 'nen_dat.status' => 1]),
                ],
            ])
            ->count();

        return $this->render('index', [
            'countChungCu' => $countChungCu,
            'countCanHo' => $countCanHo,
            'canHoDaNhan' => $canHoDaNhan,
            'canHoChuaNhan' => $canHoChuaNhan,
            'countCanHoDaBanGiao' => $countCanHoDaBanGiao,
            'countCanHoChuaBoTri' => $countCanHoChuaBoTri,
            'countCanHoDaBoTri' => $countCanHoDaBoTri,
            'countCanHoTamCu' => $countCanHoTamCu,
            'countCanHoDaDuaVaoPaBt' => $countCanHoDaDuaVaoPaBt,
            'countCanHoQdKhongSuDung' => $countCanHoQdKhongSuDung,
            'canHoTrong' => $canHoTrong,
            'canHoTrongDaChon' => $canHoTrongDaChon,
            'canHoTrongChuaChon' => $canHoTrongChuaChon,
            'canHoTrongDaBocTham' => $canHoTrongDaBocTham,
            'canHoTrongChuaBocTham' => $canHoTrongChuaBocTham,
            'canHoTrongDaCoQd' => $canHoTrongDaCoQd,
            'canHoTrongChuaCoQd' => $canHoTrongChuaCoQd,
            'countKhuTdc' => $countKhuTdc,
            'countNenDat' => $countNenDat,
            'nenDatDaNhan' => $nenDatDaNhan,
            'nenDatChuaNhan' => $nenDatChuaNhan,
            'countNenDatDaBanGiao' => $countNenDatDaBanGiao,
            'countNenDatChuaBoTri' => $countNenDatChuaBoTri,
            'countNenDatDaBoTri' => $countNenDatDaBoTri,
            'countNenDatDaDuaVaoPaBt' => $countNenDatDaDuaVaoPaBt,
            'countNenDatQdKhongSuDung' => $countNenDatQdKhongSuDung,
            'countNenDatNullTiendo' => $countNenDatNullTiendo,
            'nenDatTrong' => $nenDatTrong,
            'nenDatTrongDaChon' => $nenDatTrongDaChon,
            'nenDatTrongChuaChon' => $nenDatTrongChuaChon,
            'nenDatTrongDaBocTham' => $nenDatTrongDaBocTham,
            'nenDatTrongChuaBocTham' => $nenDatTrongChuaBocTham,
            'nenDatTrongDaCoQd' => $nenDatTrongDaCoQd,
            'nenDatTrongChuaCoQd' => $nenDatTrongChuaCoQd,
            'countDuanDtc' => $countDuanDtc,
            'sumNhuCauCanHo' => $sumNhuCauCanHo,
            'sumNhuCauNenDat' => $sumNhuCauNenDat,
            'countDuAn' => $countDuAn,
            'sumSoHoAnhHuong' => $sumSoHoAnhHuong,
            'countHoSoDangKy' => $countHoSoDangKy,
            'countHoSoDaPheDuyet' => $countHoSoDaPheDuyet,
            'countHoSoDangXuLy' => $countHoSoDangXuLy,
            'countHoSoTuChoi' => $countHoSoTuChoi,
            'countDuanDtcDaPhanBo' => $countDuanDtcDaPhanBo,
            'nhuCauCanHoDuKien' => $nhuCauCanHoDuKien,
            'nhuCauNenDatDuKien' => $nhuCauNenDatDuKien,
            'nhuCauCanHoThucTe' => $nhuCauCanHoThucTe,
            'nhuCauNenDatThucTe' => $nhuCauNenDatThucTe,
        ]);
    }

    /**
     * Mục 4 — API dữ liệu Biểu đồ nhiệt (Heatmap) phân bố nhu cầu theo 168 Phường/Xã TP.HCM.
     * Hỗ trợ 3 chỉ tiêu: dot_dangky | soho_anhhuong | so_duan.
     */
    public function actionHeatmapNhucau($metric = 'dot_dangky', $includeGeo = '1')
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $validMetrics = ['dot_dangky', 'soho_anhhuong', 'so_duan'];
        if (!in_array($metric, $validMetrics, true)) {
            $metric = 'dot_dangky';
        }

        $db = Yii::$app->db;
        $wards = $db->createCommand("SELECT id, ma, ten FROM phuongxa ORDER BY id ASC")->queryAll();

        $geojson = null;
        if ((string) $includeGeo !== '0') {
            $cache = Yii::$app->has('cache', true) ? Yii::$app->cache : null;
            $loader = function () use ($db) {
                $rows = $db->createCommand("
                    SELECT id, ma, ten,
                           COALESCE(
                               ST_AsGeoJSON(ST_Force2D(ST_SimplifyPreserveTopology(geom, 0.0003))),
                               geojson::text
                           ) AS geom_json
                    FROM phuongxa
                    ORDER BY id ASC
                ")->queryAll();
                $features = [];
                foreach ($rows as $r) {
                    $g = json_decode((string) $r['geom_json'], true);
                    if (!is_array($g)) {
                        continue;
                    }
                    if (isset($g['type']) && $g['type'] === 'Feature') {
                        $g['properties'] = array_merge($g['properties'] ?? [], [
                            'id' => (int) $r['id'],
                            'ma' => $r['ma'],
                            'name' => $r['ten'],
                        ]);
                        $features[] = $g;
                    } else {
                        $features[] = [
                            'type' => 'Feature',
                            'properties' => [
                                'id' => (int) $r['id'],
                                'ma' => $r['ma'],
                                'name' => $r['ten'],
                            ],
                            'geometry' => $g,
                        ];
                    }
                }
                return [
                    'type' => 'FeatureCollection',
                    'features' => $features,
                ];
            };
            $geojson = $cache ? $cache->getOrSet('heatmap_phuongxa_geojson_v1', $loader, 3600) : $loader();
        }

        $aggMap = [];
        if ($metric === 'dot_dangky') {
            $label = 'Nhu cầu TĐC từ Đợt đăng ký';
            $unit = 'căn/nền';
            $aggRows = $db->createCommand("
                SELECT dp.phuongxa_id,
                       COALESCE(SUM(dd.nhucau_canho), 0) AS nhucau_canho,
                       COALESCE(SUM(dd.nhucau_nendat), 0) AS nhucau_nendat,
                       COALESCE(SUM(dd.nhucau_canho), 0) + COALESCE(SUM(dd.nhucau_nendat), 0) AS val,
                       COUNT(DISTINCT dd.id) AS so_dot
                FROM dot_dangky dd
                INNER JOIN duan_dtc da ON da.id = dd.duan_id AND da.status = 1
                INNER JOIN duantdc_px dp ON dp.duan_id = dd.duan_id AND dp.status = 1
                WHERE dd.status = 1
                GROUP BY dp.phuongxa_id
            ")->queryAll();
            foreach ($aggRows as $ar) {
                $aggMap[(int) $ar['phuongxa_id']] = [
                    'value' => (int) $ar['val'],
                    'nhucau_canho' => (int) $ar['nhucau_canho'],
                    'nhucau_nendat' => (int) $ar['nhucau_nendat'],
                    'so_dot' => (int) $ar['so_dot'],
                ];
            }
        } elseif ($metric === 'soho_anhhuong') {
            $label = 'Số hộ ảnh hưởng (Dự án ĐTC)';
            $unit = 'hộ dân';
            $aggRows = $db->createCommand("
                SELECT dp.phuongxa_id,
                       COALESCE(SUM(da.soho_anhhuong), 0) AS val,
                       COUNT(DISTINCT da.id) AS so_duan
                FROM duan_dtc da
                INNER JOIN duantdc_px dp ON dp.duan_id = da.id AND dp.status = 1
                WHERE da.status = 1
                GROUP BY dp.phuongxa_id
            ")->queryAll();
            foreach ($aggRows as $ar) {
                $aggMap[(int) $ar['phuongxa_id']] = [
                    'value' => (int) $ar['val'],
                    'so_duan' => (int) $ar['so_duan'],
                ];
            }
        } else {
            $label = 'Số dự án ĐTC có nhu cầu TĐC';
            $unit = 'dự án';
            $aggRows = $db->createCommand("
                SELECT dp.phuongxa_id,
                       COUNT(DISTINCT da.id) AS val,
                       COALESCE(SUM(da.soho_anhhuong), 0) AS soho_anhhuong
                FROM duan_dtc da
                INNER JOIN duantdc_px dp ON dp.duan_id = da.id AND dp.status = 1
                WHERE da.status = 1
                GROUP BY dp.phuongxa_id
            ")->queryAll();
            foreach ($aggRows as $ar) {
                $aggMap[(int) $ar['phuongxa_id']] = [
                    'value' => (int) $ar['val'],
                    'soho_anhhuong' => (int) $ar['soho_anhhuong'],
                ];
            }
        }

        $data = [];
        $nonZero = [];
        $totalSum = 0;
        $maxVal = 0;

        foreach ($wards as $w) {
            $wid = (int) $w['id'];
            $extra = $aggMap[$wid] ?? ['value' => 0];
            $val = (int) ($extra['value'] ?? 0);
            $item = array_merge($extra, [
                'id' => $wid,
                'ma' => $w['ma'],
                'name' => $w['ten'],
                'value' => $val,
            ]);
            $data[] = $item;
            $totalSum += $val;
            if ($val > $maxVal) {
                $maxVal = $val;
            }
            if ($val > 0) {
                $nonZero[] = $item;
            }
        }

        $desc = $nonZero;
        usort($desc, function ($a, $b) {
            return $b['value'] <=> $a['value'];
        });
        $asc = $nonZero;
        usort($asc, function ($a, $b) {
            return $a['value'] <=> $b['value'];
        });

        $result = [
            'metric' => $metric,
            'label' => $label,
            'unit' => $unit,
            'data' => $data,
            'max' => max(1, $maxVal),
            'summary' => [
                'total' => $totalSum,
                'active_wards' => count($nonZero),
                'total_wards' => count($wards),
                'zero_wards' => count($wards) - count($nonZero),
            ],
            'top10' => array_slice($desc, 0, 10),
            'bottom10' => array_slice($asc, 0, 10),
        ];
        if ($geojson !== null) {
            $result['geojson'] = $geojson;
        }
        return $result;
    }

    /**
     * Search action.
     *
     * @param string $q
     * @return string
     */
    public function actionSearch($q = '')
    {
        $results = [];
        $qTrim = trim($q);

        if (!empty($qTrim)) {
            // 1. Tìm kiếm Dự án có nhu cầu tái định cư (Dự án đầu tư công - duan_dtc)
            $duanDtcs = DuanDtc::find()
                ->where(['status' => 1])
                ->andWhere(['or',
                    ['ilike', 'ten', $qTrim],
                    ['ilike', 'ma', $qTrim],
                    ['ilike', 'chudautu', $qTrim],
                    ['ilike', 'so_qd_phaply', $qTrim],
                    ['ilike', 'diachi', $qTrim],
                ])
                ->limit(50)
                ->all();
            foreach ($duanDtcs as $d) {
                $results[] = [
                    'type' => 'Dự án có nhu cầu TĐC',
                    'title' => $d->ten ?: ('Dự án #' . $d->id),
                    'description' => 'Mã dự án: ' . ($d->ma ?: '-') . ' | Chủ đầu tư: ' . ($d->chudautu ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/duan-dtc/view', 'id' => $d->id])
                ];
            }

            // 2. Tìm kiếm Khu tái định cư (du_an)
            $duans = DuAn::find()
                ->where(['status' => 1])
                ->andWhere(['or',
                    ['ilike', 'ten', $qTrim],
                    ['ilike', 'ma', $qTrim],
                    ['ilike', 'chudautu', $qTrim],
                    ['ilike', 'diachi', $qTrim],
                ])
                ->limit(50)
                ->all();
            foreach ($duans as $d) {
                $results[] = [
                    'type' => 'Khu tái định cư',
                    'title' => $d->ten ?: ('Khu TĐC #' . $d->id),
                    'description' => 'Mã: ' . ($d->ma ?: '-') . ' | Chủ đầu tư: ' . ($d->chudautu ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/du-an/view', 'id' => $d->id])
                ];
            }

            // 3. Tìm kiếm Đợt đăng ký TĐC
            $dots = DotDangky::find()
                ->alias('dd')
                ->innerJoin('duan_dtc da', 'da.id = dd.duan_id AND da.status = 1')
                ->with('duanDtc')
                ->where(['dd.status' => 1])
                ->andWhere(['or',
                    ['ilike', 'dd.ten', $qTrim],
                    ['ilike', 'da.ten', $qTrim],
                ])
                ->limit(30)
                ->all();
            foreach ($dots as $dot) {
                $results[] = [
                    'type' => 'Đợt đăng ký TĐC',
                    'title' => $dot->ten ?: ('Đợt #' . $dot->id),
                    'description' => 'Dự án: ' . ($dot->duanDtc ? $dot->duanDtc->ten : '-'),
                    'url' => Url::to(['/quanly/dot-dangky/view', 'id' => $dot->id])
                ];
            }

            // 4. Tìm kiếm Chung cư
            $chungcus = ChungCu::find()
                ->where(['status' => 1])
                ->andWhere(['or', ['ilike', 'ten_chungcu', $qTrim], ['ilike', 'ma_dinhdanh', $qTrim], ['ilike', 'diachi', $qTrim]])
                ->limit(50)
                ->all();
            foreach ($chungcus as $c) {
                $results[] = [
                    'type' => 'Chung cư',
                    'title' => $c->ten_chungcu,
                    'description' => 'Địa chỉ: ' . ($c->diachi ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/chung-cu/view', 'id' => $c->id])
                ];
            }

            // 5. Tìm kiếm Căn hộ
            $canhos = CanHo::find()
                ->with('chungcu')
                ->where(['status' => 1])
                ->andWhere(['or', ['ilike', 'sohieu_can', $qTrim], ['ilike', 'ch_madinhdanh', $qTrim], ['ilike', 'chuho_1', $qTrim], ['ilike', 'so_hd', $qTrim]])
                ->limit(50)
                ->all();
            foreach ($canhos as $c) {
                $results[] = [
                    'type' => 'Căn hộ',
                    'title' => 'Số hiệu: ' . ($c->sohieu_can ?: ('#' . $c->id)),
                    'description' => 'Mã ĐD: ' . ($c->ch_madinhdanh ?: '-') . ' | Chung cư: ' . ($c->chungcu ? $c->chungcu->ten_chungcu : 'Chưa xác định'),
                    'url' => Url::to(['/quanly/can-ho/view', 'id' => $c->id])
                ];
            }

            // 6. Tìm kiếm Khu hạ tầng kỹ thuật
            $khutdcs = KhuTdc::find()
                ->where(['status' => 1])
                ->andWhere(['or', ['ilike', 'ten_khu', $qTrim], ['ilike', 'ma_dinhdanh', $qTrim], ['ilike', 'diachi', $qTrim]])
                ->limit(50)
                ->all();
            foreach ($khutdcs as $k) {
                $results[] = [
                    'type' => 'Khu HTKT',
                    'title' => $k->ten_khu,
                    'description' => 'Địa chỉ: ' . ($k->diachi ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/khu-tdc/view', 'id' => $k->id])
                ];
            }

            // 7. Tìm kiếm Nền đất
            $nendats = NenDat::find()
                ->with('khuTdc')
                ->where(['status' => 1])
                ->andWhere(['or', ['ilike', 'sohieu_can', $qTrim], ['ilike', 'nd_madinhdanh', $qTrim], ['ilike', 'chuho_1', $qTrim], ['ilike', 'so_hd', $qTrim]])
                ->limit(50)
                ->all();
            foreach ($nendats as $n) {
                $results[] = [
                    'type' => 'Nền đất',
                    'title' => 'Số hiệu: ' . ($n->sohieu_can ?: ($n->nd_madinhdanh ?: ('#' . $n->id))),
                    'description' => 'Mã ĐD: ' . ($n->nd_madinhdanh ?: '-') . ' | Khu HTKT: ' . ($n->khuTdc ? $n->khuTdc->ten_khu : 'Chưa xác định'),
                    'url' => Url::to(['/quanly/nen-dat/view', 'id' => $n->id])
                ];
            }

            // 8. Tìm kiếm Hộ dân (Dựa theo dữ liệu có thể liên quan của hệ thống)
            if (class_exists('app\modules\quanly\models\HoDan')) {
                $hodans = \app\modules\quanly\models\HoDan::find()
                    ->where(['status' => 1])
                    ->andWhere(['or', ['ilike', 'ten', $qTrim], ['ilike', 'cccd', $qTrim]])
                    ->limit(50)
                    ->all();
                foreach ($hodans as $h) {
                    $results[] = [
                        'type' => 'Hộ dân',
                        'title' => $h->ten,
                        'description' => 'CCCD: ' . $h->cccd . ' | Địa chỉ: ' . ($h->diachi ?? 'Chưa xác định'),
                        'url' => Url::to(['/quanly/ho-dan/view', 'id' => $h->id])
                    ];
                }
            }
        }

        $dataProvider = new ArrayDataProvider([
            'allModels' => $results,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('search', [
                'q' => $q,
                'dataProvider' => $dataProvider,
            ]);
        }

        return $this->render('search', [
            'q' => $q,
            'dataProvider' => $dataProvider,
        ]);
    }

    // public function actionThongke()
    // {
    //     //$this->layout = false;
    //     return $this->render('thongke');
    // }

    /**
     * API JSON dữ liệu tổng hợp 3 lớp bản đồ Dashboard:
     * - Căn hộ trống (chung_cu + can_ho)
     * - Nền đất trống (khu_tdc + nen_dat)
     * - Nhà ở xã hội (noxh)
     */
    public function actionDashboardMapData()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;

        // 1. Chung cư / Căn hộ trống
        $canhoRows = $db->createCommand("
            SELECT
                cc.id,
                cc.ma_dinhdanh,
                cc.ten_chungcu AS name,
                cc.diachi,
                px.ten AS phuongxa,
                COALESCE(cc.lat, ST_Y(ST_Centroid(cc.geom))) AS lat,
                COALESCE(cc.long, ST_X(ST_Centroid(cc.geom))) AS lng,
                COUNT(ch.id) AS tong,
                COUNT(ch.id) FILTER (WHERE ch.tiendo_id IN (1, 3)) AS trong,
                COUNT(ch.id) FILTER (WHERE ch.tiendo_id = 1) AS chua_botri,
                COUNT(ch.id) FILTER (WHERE ch.tiendo_id = 3) AS da_co_qd,
                COUNT(ch.id) FILTER (WHERE ch.tiendo_id = 2) AS da_bangiao
            FROM chung_cu cc
            LEFT JOIN phuongxa px ON px.id = cc.phuongxa_id
            INNER JOIN can_ho ch ON ch.chungcu_id = cc.id AND ch.status = 1
            WHERE cc.status = 1
            GROUP BY cc.id, px.ten
            HAVING COALESCE(cc.lat, ST_Y(ST_Centroid(cc.geom))) IS NOT NULL
               AND COALESCE(cc.long, ST_X(ST_Centroid(cc.geom))) IS NOT NULL
            ORDER BY trong DESC, tong DESC
        ")->queryAll();

        $canhoList = [];
        $totalCanhoTrong = 0;
        $totalCanhoTong = 0;
        foreach ($canhoRows as $r) {
            $lat = (float) $r['lat'];
            $lng = (float) $r['lng'];
            if ($lat < 8 || $lat > 13 || $lng < 104 || $lng > 109) {
                continue;
            }
            $trong = (int) $r['trong'];
            $tong = (int) $r['tong'];
            $totalCanhoTrong += $trong;
            $totalCanhoTong += $tong;
            $canhoList[] = [
                'id' => (int) $r['id'],
                'type' => 'canho',
                'code' => $r['ma_dinhdanh'] ?: ('#' . $r['id']),
                'name' => $r['name'] ?: ('Chung cư #' . $r['id']),
                'diachi' => $r['diachi'] ?: '',
                'phuongxa' => $r['phuongxa'] ?: '',
                'lat' => $lat,
                'lng' => $lng,
                'trong' => $trong,
                'tong' => $tong,
            ];
        }

        // 2. Khu HTKT / Nền đất trống
        $nendatRows = $db->createCommand("
            SELECT
                k.id,
                k.ma_dinhdanh,
                k.ten_khu AS name,
                k.diachi,
                px.ten AS phuongxa,
                COALESCE(k.lat, ST_Y(ST_Centroid(k.geom))) AS lat,
                COALESCE(k.long, ST_X(ST_Centroid(k.geom))) AS lng,
                COUNT(nd.id) AS tong,
                COUNT(nd.id) FILTER (WHERE nd.tiendo_id IN (1, 3)) AS trong,
                COUNT(nd.id) FILTER (WHERE nd.tiendo_id = 1) AS chua_botri,
                COUNT(nd.id) FILTER (WHERE nd.tiendo_id = 3) AS da_co_qd,
                COUNT(nd.id) FILTER (WHERE nd.tiendo_id = 2) AS da_bangiao,
                COUNT(nd.id) FILTER (WHERE nd.tiendo_id IS NULL) AS chua_tiendo
            FROM khu_tdc k
            LEFT JOIN phuongxa px ON px.id = k.phuongxa_id
            INNER JOIN nen_dat nd ON nd.khu_tdc_id = k.id AND nd.status = 1
            WHERE k.status = 1
            GROUP BY k.id, px.ten
            HAVING COALESCE(k.lat, ST_Y(ST_Centroid(k.geom))) IS NOT NULL
               AND COALESCE(k.long, ST_X(ST_Centroid(k.geom))) IS NOT NULL
            ORDER BY trong DESC, tong DESC
        ")->queryAll();

        $nendatList = [];
        $totalNendatTrong = 0;
        $totalNendatTong = 0;
        foreach ($nendatRows as $r) {
            $lat = (float) $r['lat'];
            $lng = (float) $r['lng'];
            if ($lat < 8 || $lat > 13 || $lng < 104 || $lng > 109) {
                continue;
            }
            $trong = (int) $r['trong'];
            $tong = (int) $r['tong'];
            $totalNendatTrong += $trong;
            $totalNendatTong += $tong;
            $nendatList[] = [
                'id' => (int) $r['id'],
                'type' => 'nendat',
                'code' => $r['ma_dinhdanh'] ?: ('#khu-' . $r['id']),
                'name' => $r['name'] ?: ('Khu HTKT #' . $r['id']),
                'diachi' => $r['diachi'] ?: '',
                'phuongxa' => $r['phuongxa'] ?: '',
                'lat' => $lat,
                'lng' => $lng,
                'trong' => $trong,
                'tong' => $tong,
            ];
        }

        // 3. Nhà ở xã hội (bảng noxh)
        $noxhList = [];
        $totalNoxh = 0;
        if ($db->getTableSchema('noxh', true) !== null) {
            $noxhRows = $db->createCommand("
                SELECT
                    n.id,
                    n.ten_da AS name,
                    n.dia_diem,
                    n.chu_dautu,
                    px.ten AS phuongxa,
                    COALESCE(n.tong_ch_noxh, 0) AS tong,
                    COALESCE(n.tong_ch_du_dk_moban, 0) AS du_dk_count,
                    n.du_dk_moban,
                    n.dang_tiepnhan_hs,
                    COALESCE(n.lat, ST_Y(ST_Centroid(n.geom))) AS lat,
                    COALESCE(n.long, ST_X(ST_Centroid(n.geom))) AS lng
                FROM noxh n
                LEFT JOIN phuongxa px ON px.id = n.phuongxa_id
                WHERE (n.status = 1 OR n.status IS NULL)
                ORDER BY COALESCE(n.tong_ch_noxh, 0) DESC, n.id ASC
            ")->queryAll();

            foreach ($noxhRows as $r) {
                if ($r['lat'] === null || $r['lng'] === null) {
                    continue;
                }
                $lat = (float) $r['lat'];
                $lng = (float) $r['lng'];
                if ($lat < 8 || $lat > 13 || $lng < 104 || $lng > 109) {
                    continue;
                }
                $tong = (int) $r['tong'];
                $totalNoxh += $tong;
                $noxhList[] = [
                    'id' => (int) $r['id'],
                    'type' => 'noxh',
                    'code' => 'NOXH-' . $r['id'],
                    'name' => $r['name'] ?: ('Dự án NOXH #' . $r['id']),
                    'diachi' => $r['dia_diem'] ?: '',
                    'phuongxa' => $r['phuongxa'] ?: '',
                    'chu_dautu' => $r['chu_dautu'] ?: '',
                    'lat' => $lat,
                    'lng' => $lng,
                    'tong' => $tong,
                    'du_dk_count' => (int) $r['du_dk_count'],
                    'du_dk_moban' => (bool) $r['du_dk_moban'],
                    'dang_tiepnhan_hs' => (bool) $r['dang_tiepnhan_hs'],
                ];
            }
        }

        // Tính tổng thực tế toàn TP (bao gồm cả điểm chưa có tọa độ nếu có) để khớp thẻ thống kê
        $grandCanhoTrong = (int) $db->createCommand("SELECT COUNT(*) FROM can_ho WHERE status = 1 AND tiendo_id IN (1, 3)")->queryScalar();
        $grandNendatTrong = (int) $db->createCommand("SELECT COUNT(*) FROM nen_dat WHERE status = 1 AND tiendo_id IN (1, 3)")->queryScalar();

        return [
            'success' => true,
            'totals' => [
                'canho_trong' => $grandCanhoTrong,
                'canho_tong' => $totalCanhoTong,
                'nendat_trong' => $grandNendatTrong,
                'nendat_tong' => $totalNendatTong,
                'noxh_tong' => $totalNoxh,
            ],
            'layers' => [
                'canho' => $canhoList,
                'nendat' => $nendatList,
                'noxh' => $noxhList,
            ],
        ];
    }

    /**
     * API JSON chi tiết 1 điểm trên bản đồ Dashboard (mở panel trượt bên trái).
     */
    public function actionDashboardMapDetail($type, $id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $db = Yii::$app->db;
        $id = (int) $id;
        $baseUrl = rtrim(Yii::$app->request->baseUrl, '/');

        if ($type === 'canho') {
            $cc = $db->createCommand("
                SELECT cc.*, px.ten AS phuongxa_ten
                FROM chung_cu cc
                LEFT JOIN phuongxa px ON px.id = cc.phuongxa_id
                WHERE cc.id = :id AND cc.status = 1
            ", [':id' => $id])->queryOne();
            if (!$cc) {
                return ['success' => false, 'message' => 'Không tìm thấy chung cư.'];
            }

            $stats = $db->createCommand("
                SELECT
                    COUNT(*) AS tong,
                    COUNT(*) FILTER (WHERE tiendo_id IN (1, 3)) AS trong,
                    COUNT(*) FILTER (WHERE tiendo_id = 1) AS chua_botri,
                    COUNT(*) FILTER (WHERE tiendo_id = 3) AS da_co_qd,
                    COUNT(*) FILTER (WHERE tiendo_id = 2) AS da_bangiao
                FROM can_ho
                WHERE status = 1 AND chungcu_id = :id
            ", [':id' => $id])->queryOne();

            $byArea = $db->createCommand("
                SELECT
                    ROUND(COALESCE(dientich, 0)::numeric, 0) AS dientich,
                    COUNT(*) AS tong,
                    COUNT(*) FILTER (WHERE tiendo_id IN (1, 3)) AS trong
                FROM can_ho
                WHERE status = 1 AND chungcu_id = :id
                GROUP BY ROUND(COALESCE(dientich, 0)::numeric, 0)
                ORDER BY COUNT(*) DESC, dientich ASC
                LIMIT 12
            ", [':id' => $id])->queryAll();

            $files = $db->createCommand("
                SELECT file_path, file_name
                FROM sys_files
                WHERE object_id = :id AND object_type = :otype AND group_code = 'CHUNG_CU_HINHANH'
                ORDER BY id ASC
                LIMIT 8
            ", [':id' => $id, ':otype' => ChungCu::class])->queryAll();

            $photos = [];
            foreach ($files as $f) {
                if (!empty($f['file_path'])) {
                    $photos[] = $baseUrl . '/' . ltrim($f['file_path'], '/');
                }
            }

            return [
                'success' => true,
                'type' => 'canho',
                'data' => [
                    'id' => $id,
                    'code' => $cc['ma_dinhdanh'] ?: ('#' . $id),
                    'name' => $cc['ten_chungcu'] ?: ('Chung cư #' . $id),
                    'phuongxa' => $cc['phuongxa_ten'] ?: '',
                    'diachi' => $cc['diachi'] ?: ($cc['diachi_full'] ?: ''),
                    'donvi_quanly' => $cc['donvi_quanly'] ?: '',
                    'block' => $cc['block'] ?: '',
                    'sotang' => $cc['sotang'] ?: '',
                    'nam_bangiao' => $cc['nam_bangiao'] ?: '',
                    'tienich' => $cc['tienich'] ?: '',
                    'ghichu' => $cc['ghichu'] ?: '',
                    'photos' => $photos,
                    'stats' => [
                        'tong' => (int) ($stats['tong'] ?? 0),
                        'trong' => (int) ($stats['trong'] ?? 0),
                        'chua_botri' => (int) ($stats['chua_botri'] ?? 0),
                        'da_co_qd' => (int) ($stats['da_co_qd'] ?? 0),
                        'da_bangiao' => (int) ($stats['da_bangiao'] ?? 0),
                    ],
                    'by_area' => array_map(function ($r) {
                        return [
                            'dientich' => (float) $r['dientich'],
                            'tong' => (int) $r['tong'],
                            'trong' => (int) $r['trong'],
                        ];
                    }, $byArea),
                    'view_url' => Url::to(['/quanly/chung-cu/view', 'id' => $id]),
                    'list_url' => Url::to(['/quanly/can-ho/index', 'CanHoSearch[chungcu_id]' => $id]),
                ],
            ];
        }

        if ($type === 'nendat') {
            $k = $db->createCommand("
                SELECT k.*, px.ten AS phuongxa_ten
                FROM khu_tdc k
                LEFT JOIN phuongxa px ON px.id = k.phuongxa_id
                WHERE k.id = :id AND k.status = 1
            ", [':id' => $id])->queryOne();
            if (!$k) {
                return ['success' => false, 'message' => 'Không tìm thấy khu hạ tầng kỹ thuật.'];
            }

            $stats = $db->createCommand("
                SELECT
                    COUNT(*) AS tong,
                    COUNT(*) FILTER (WHERE tiendo_id IN (1, 3)) AS trong,
                    COUNT(*) FILTER (WHERE tiendo_id = 1) AS chua_botri,
                    COUNT(*) FILTER (WHERE tiendo_id = 3) AS da_co_qd,
                    COUNT(*) FILTER (WHERE tiendo_id = 2) AS da_bangiao,
                    COUNT(*) FILTER (WHERE tiendo_id IS NULL) AS chua_tiendo
                FROM nen_dat
                WHERE status = 1 AND khu_tdc_id = :id
            ", [':id' => $id])->queryOne();

            $files = $db->createCommand("
                SELECT file_path, file_name
                FROM sys_files
                WHERE object_id = :id AND object_type = :otype AND group_code = 'KHU_TDC_HINHANH'
                ORDER BY id ASC
                LIMIT 8
            ", [':id' => $id, ':otype' => KhuTdc::class])->queryAll();

            $photos = [];
            foreach ($files as $f) {
                if (!empty($f['file_path'])) {
                    $photos[] = $baseUrl . '/' . ltrim($f['file_path'], '/');
                }
            }

            return [
                'success' => true,
                'type' => 'nendat',
                'data' => [
                    'id' => $id,
                    'code' => $k['ma_dinhdanh'] ?: ('#khu-' . $id),
                    'name' => $k['ten_khu'] ?: ('Khu HTKT #' . $id),
                    'phuongxa' => $k['phuongxa_ten'] ?: '',
                    'diachi' => $k['diachi'] ?: ($k['diachi_full'] ?: ''),
                    'donvi_quanly' => $k['donvi_quanly'] ?: '',
                    'nam_bangiao' => $k['nam_bangiao'] ?: '',
                    'ghichu' => $k['ghichu'] ?: '',
                    'photos' => $photos,
                    'stats' => [
                        'tong' => (int) ($stats['tong'] ?? 0),
                        'trong' => (int) ($stats['trong'] ?? 0),
                        'chua_botri' => (int) ($stats['chua_botri'] ?? 0),
                        'da_co_qd' => (int) ($stats['da_co_qd'] ?? 0),
                        'da_bangiao' => (int) ($stats['da_bangiao'] ?? 0),
                        'chua_tiendo' => (int) ($stats['chua_tiendo'] ?? 0),
                    ],
                    'view_url' => Url::to(['/quanly/khu-tdc/view', 'id' => $id]),
                    'list_url' => Url::to(['/quanly/nen-dat/index', 'NenDatSearch[khu_tdc_id]' => $id]),
                ],
            ];
        }

        if ($type === 'noxh' && $db->getTableSchema('noxh', true) !== null) {
            $n = $db->createCommand("
                SELECT n.*, px.ten AS phuongxa_ten
                FROM noxh n
                LEFT JOIN phuongxa px ON px.id = n.phuongxa_id
                WHERE n.id = :id AND (n.status = 1 OR n.status IS NULL)
            ", [':id' => $id])->queryOne();
            if (!$n) {
                return ['success' => false, 'message' => 'Không tìm thấy dự án Nhà ở xã hội.'];
            }

            return [
                'success' => true,
                'type' => 'noxh',
                'data' => [
                    'id' => $id,
                    'name' => $n['ten_da'] ?: ('Dự án NOXH #' . $id),
                    'dia_diem' => $n['dia_diem'] ?: '',
                    'phuongxa' => $n['phuongxa_ten'] ?: '',
                    'chu_dautu' => $n['chu_dautu'] ?: '',
                    'tong_ch_noxh' => (int) ($n['tong_ch_noxh'] ?? 0),
                    'tong_ch_du_dk_moban' => (int) ($n['tong_ch_du_dk_moban'] ?? 0),
                    'dieukien_moban' => $n['dieukien_moban'] ?: '',
                    'du_dk_moban' => (bool) $n['du_dk_moban'],
                    'dang_tiepnhan_hs' => (bool) $n['dang_tiepnhan_hs'],
                    'so_ch_mua_thuemua' => $n['so_ch_mua_thuemua'] !== null ? (int) $n['so_ch_mua_thuemua'] : null,
                    'so_ch_thue' => $n['so_ch_thue'] !== null ? (int) $n['so_ch_thue'] : null,
                    'gia_mua_thuemua_text' => $n['gia_mua_thuemua_text'] ?: '',
                    'gia_mua_thuemua_min' => $n['gia_mua_thuemua_min'] !== null ? (float) $n['gia_mua_thuemua_min'] : null,
                    'gia_mua_thuemua_max' => $n['gia_mua_thuemua_max'] !== null ? (float) $n['gia_mua_thuemua_max'] : null,
                    'gia_thue' => $n['gia_thue'] !== null ? (float) $n['gia_thue'] : null,
                    'thoigian_tiepnhan_hs' => $n['thoigian_tiepnhan_hs'] ?: '',
                    'tiepnhan_tu' => $n['tiepnhan_tu'] ?: '',
                    'tiepnhan_den' => $n['tiepnhan_den'] ?: '',
                    'vanban_quyetdinh' => $n['vanban_quyetdinh'] ?: '',
                    'ghichu' => $n['ghichu'] ?: '',
                ],
            ];
        }

        return ['success' => false, 'message' => 'Loại đối tượng không hợp lệ.'];
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
