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
                        'actions' => ['logout', 'index', 'search', 'heatmap-nhucau'],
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
            // 1. Tìm kiếm Dự án
            $duans = DuAn::find()->where(['status' => 1])->andWhere(['or', ['ilike', 'ten', $qTrim], ['ilike', 'ma', $qTrim]])->all();
            foreach ($duans as $d) {
                $results[] = [
                    'type' => 'Dự án',
                    'title' => $d->ten,
                    'description' => 'Mã dự án: ' . $d->ma . ' | Chủ đầu tư: ' . ($d->chudautu ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/du-an/view', 'id' => $d->id])
                ];
            }

            // 2. Tìm kiếm Chung cư
            $chungcus = ChungCu::find()->where(['status' => 1])->andWhere(['or', ['ilike', 'ten_chungcu', $qTrim], ['ilike', 'ma_dinhdanh', $qTrim], ['ilike', 'diachi', $qTrim]])->all();
            foreach ($chungcus as $c) {
                $results[] = [
                    'type' => 'Chung cư',
                    'title' => $c->ten_chungcu,
                    'description' => 'Địa chỉ: ' . ($c->diachi ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/chung-cu/view', 'id' => $c->id])
                ];
            }

            // 3. Tìm kiếm Căn hộ
            $canhos = CanHo::find()->where(['status' => 1])->andWhere(['or', ['ilike', 'sohieu_can', $qTrim], ['ilike', 'ch_madinhdanh', $qTrim]])->all();
            foreach ($canhos as $c) {
                $results[] = [
                    'type' => 'Căn hộ',
                    'title' => 'Số hiệu: ' . $c->sohieu_can,
                    'description' => 'Thuộc chung cư: ' . ($c->chungcu ? $c->chungcu->ten_chungcu : 'Chưa xác định'),
                    'url' => Url::to(['/quanly/can-ho/view', 'id' => $c->id])
                ];
            }

            // 4. Tìm kiếm Khu TĐC
            $khutdcs = KhuTdc::find()->where(['status' => 1])->andWhere(['or', ['ilike', 'ten_khu', $qTrim], ['ilike', 'ma_dinhdanh', $qTrim], ['ilike', 'diachi', $qTrim]])->all();
            foreach ($khutdcs as $k) {
                $results[] = [
                    'type' => 'Khu TĐC',
                    'title' => $k->ten_khu,
                    'description' => 'Địa chỉ: ' . ($k->diachi ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/khu-tdc/view', 'id' => $k->id])
                ];
            }

            // 5. Tìm kiếm Nền đất
            $nendats = NenDat::find()->where(['status' => 1])->andWhere(['or', ['ilike', 'sohieu_can', $qTrim], ['ilike', 'nd_madinhdanh', $qTrim]])->all();
            foreach ($nendats as $n) {
                $results[] = [
                    'type' => 'Nền đất',
                    'title' => 'Mã định danh: ' . $n->ma_dinhdanh,
                    'description' => 'Thuộc khu: ' . ($n->khuTdc ? $n->khuTdc->ten_khu : 'Chưa xác định'),
                    'url' => Url::to(['/quanly/nen-dat/view', 'id' => $n->id])
                ];
            }

            // 6. Tìm kiếm Hộ dân (Dựa theo dữ liệu có thể liên quan của hệ thống)
            if (class_exists('app\modules\quanly\models\HoDan')) {
                $hodans = \app\modules\quanly\models\HoDan::find()->where(['status' => 1])->andWhere(['or', ['ilike', 'ten', $qTrim], ['ilike', 'cccd', $qTrim]])->all();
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
