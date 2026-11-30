<?php

namespace app\modules\phuongxa\controllers;

use Yii;
use app\modules\base\BaseController;
use app\modules\danhmuc\models\DmTiendobotri;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\NenDat;
use app\modules\services\AuthService;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\Query;
use yii\helpers\ArrayHelper;

/**
 * Trang quản lý riêng Quỹ Căn hộ & Nền đất thuộc phạm vi quản lý của UBND Phường/Xã:
 * 1. Quỹ nhà/đất tọa lạc trên địa bàn Phường/Xã.
 * 2. Quỹ nhà/đất ngoài địa bàn được phân công cho các Đợt đăng ký của Phường/Xã.
 */
class QuyNhaDatController extends BaseController
{
    public $title = 'Quỹ Căn hộ & Nền đất quản lý';

    public function actionIndex($tab = 'canho')
    {
        $tab = ($tab === 'nendat') ? 'nendat' : 'canho';
        $request = Yii::$app->request;

        $userPxId = (int) AuthService::getPhuongxaId();
        $isAdminOrCity = AuthService::isAdmin() || AuthService::isSoxaydung() || $userPxId <= 0;
        $selectedPxId = $isAdminOrCity ? (int) $request->get('phuongxa_id', 0) : $userPxId;

        $wardList = [];
        if ($isAdminOrCity) {
            $wardList = ArrayHelper::map(
                (new Query())->select(['id', 'ten'])->from('phuongxa')->orderBy(['ten' => SORT_ASC])->all(),
                'id',
                'ten'
            );
        }
        $currentWardName = $selectedPxId > 0
            ? (string) (new Query())->select('ten')->from('phuongxa')->where(['id' => $selectedPxId])->scalar()
            : '';

        $wardDotIds = $selectedPxId > 0 ? AuthService::getWardDotIds($selectedPxId) : [];
        $dotIdSqlList = !empty($wardDotIds) ? implode(',', array_map('intval', $wardDotIds)) : '';

        $chStats = $this->buildCanHoStats($selectedPxId, $dotIdSqlList);
        $ndStats = $this->buildNenDatStats($selectedPxId, $dotIdSqlList);

        $filters = [
            'nguon' => trim((string) $request->get('nguon', '')),
            'dot_id' => (int) $request->get('dot_id', 0),
            'chungcu_id' => (int) $request->get('chungcu_id', 0),
            'khu_tdc_id' => (int) $request->get('khu_tdc_id', 0),
            'tiendo_id' => (int) $request->get('tiendo_id', 0),
            'trangthai_boctham' => (string) $request->get('trangthai_boctham', ''),
            'qd_khong_sudung' => (string) $request->get('qd_khong_sudung', ''),
            'keyword' => trim((string) $request->get('keyword', '')),
        ];

        $dotOptions = $this->getDotOptions($wardDotIds, $selectedPxId);
        $tiendoOptions = ArrayHelper::map(
            DmTiendobotri::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all(),
            'id',
            'ten'
        );

        $dataProvider = null;
        $chungCuOptions = [];
        $khuTdcOptions = [];
        $dotMap = [];

        if ($tab === 'canho') {
            $chungCuOptions = $this->getScopedChungCuOptions($selectedPxId, $dotIdSqlList);
            $dataProvider = $this->buildCanHoProvider($selectedPxId, $dotIdSqlList, $filters);
            $pageIds = ArrayHelper::getColumn($dataProvider->getModels(), 'id');
            $dotMap = $this->fetchAssignedDotsMap('canho', $pageIds, $wardDotIds, $selectedPxId);
        } else {
            $khuTdcOptions = $this->getScopedKhuTdcOptions($selectedPxId, $dotIdSqlList);
            $dataProvider = $this->buildNenDatProvider($selectedPxId, $dotIdSqlList, $filters);
            $pageIds = ArrayHelper::getColumn($dataProvider->getModels(), 'id');
            $dotMap = $this->fetchAssignedDotsMap('nendat', $pageIds, $wardDotIds, $selectedPxId);
        }

        return $this->render('index', [
            'tab' => $tab,
            'isAdminOrCity' => $isAdminOrCity,
            'selectedPxId' => $selectedPxId,
            'currentWardName' => $currentWardName,
            'wardList' => $wardList,
            'chStats' => $chStats,
            'ndStats' => $ndStats,
            'filters' => $filters,
            'dotOptions' => $dotOptions,
            'tiendoOptions' => $tiendoOptions,
            'chungCuOptions' => $chungCuOptions,
            'khuTdcOptions' => $khuTdcOptions,
            'dataProvider' => $dataProvider,
            'dotMap' => $dotMap,
            'canCreateNenDat' => AuthService::canEditNenDatCore(),
        ]);
    }

    /**
     * Điều kiện EXISTS trong đợt đăng ký (can_ho hoặc nen_dat).
     */
    private function buildDotExistsExpr($type, $alias, $dotIdSqlList)
    {
        if ($type === 'canho') {
            $cond = $dotIdSqlList !== '' ? " AND dc.dot_id IN ({$dotIdSqlList})" : '';
            return "EXISTS (SELECT 1 FROM dot_canho dc JOIN dot_dangky d ON d.id = dc.dot_id AND d.status = 1 JOIN duan_dtc da ON da.id = d.duan_id AND da.status = 1 WHERE dc.canho_id = {$alias}.id AND dc.status = 1{$cond})";
        }
        $cond = $dotIdSqlList !== '' ? " AND dn.dot_id IN ({$dotIdSqlList})" : '';
        return "EXISTS (SELECT 1 FROM dot_nendat dn JOIN dot_dangky d ON d.id = dn.dot_id AND d.status = 1 JOIN duan_dtc da ON da.id = d.duan_id AND da.status = 1 WHERE dn.nendat_id = {$alias}.id AND dn.status = 1{$cond})";
    }

    private function buildCanHoStats($selectedPxId, $dotIdSqlList)
    {
        $q = (new Query())
            ->from('can_ho ch')
            ->leftJoin('chung_cu cc', 'cc.id = ch.chungcu_id')
            ->where(['ch.status' => 1]);

        if ($selectedPxId > 0) {
            if ($dotIdSqlList !== '') {
                $inDot = $this->buildDotExistsExpr('canho', 'ch', $dotIdSqlList);
                $q->andWhere(['or', ['cc.phuongxa_id' => $selectedPxId], new Expression($inDot)]);
                $diabanExpr = "COUNT(*) FILTER (WHERE cc.phuongxa_id = :px)";
                $ngoaiExpr = "COUNT(*) FILTER (WHERE COALESCE(cc.phuongxa_id, 0) <> :px AND {$inDot})";
            } else {
                $q->andWhere(['cc.phuongxa_id' => $selectedPxId]);
                $diabanExpr = "COUNT(*) FILTER (WHERE cc.phuongxa_id = :px)";
                $ngoaiExpr = "0";
            }
            $q->addParams([':px' => $selectedPxId]);
        } else {
            $inDotAll = $this->buildDotExistsExpr('canho', 'ch', '');
            $diabanExpr = "COUNT(*) FILTER (WHERE cc.phuongxa_id IS NOT NULL)";
            $ngoaiExpr = "COUNT(*) FILTER (WHERE {$inDotAll})";
        }

        $q->select([
            'total' => 'COUNT(*)',
            'diaban' => new Expression($diabanExpr),
            'ngoai_dot' => new Expression($ngoaiExpr),
            'da_qd' => 'COUNT(*) FILTER (WHERE ch.tiendo_id = 3)',
            'qd_huy' => 'COUNT(*) FILTER (WHERE ch.qd_khong_sudung = true)',
        ]);

        $row = $q->one();
        return [
            'total' => (int) ($row['total'] ?? 0),
            'diaban' => (int) ($row['diaban'] ?? 0),
            'ngoai_dot' => (int) ($row['ngoai_dot'] ?? 0),
            'da_qd' => (int) ($row['da_qd'] ?? 0),
            'qd_huy' => (int) ($row['qd_huy'] ?? 0),
        ];
    }

    private function buildNenDatStats($selectedPxId, $dotIdSqlList)
    {
        $q = (new Query())
            ->from('nen_dat nd')
            ->leftJoin('khu_tdc k', 'k.id = nd.khu_tdc_id')
            ->where(['nd.status' => 1]);

        if ($selectedPxId > 0) {
            if ($dotIdSqlList !== '') {
                $inDot = $this->buildDotExistsExpr('nendat', 'nd', $dotIdSqlList);
                $q->andWhere(['or', new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px'), new Expression($inDot)]);
                $diabanExpr = "COUNT(*) FILTER (WHERE COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px)";
                $ngoaiExpr = "COUNT(*) FILTER (WHERE COALESCE(nd.phuongxa_id, k.phuongxa_id, 0) <> :px AND {$inDot})";
            } else {
                $q->andWhere(new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px'));
                $diabanExpr = "COUNT(*) FILTER (WHERE COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px)";
                $ngoaiExpr = "0";
            }
            $q->addParams([':px' => $selectedPxId]);
        } else {
            $inDotAll = $this->buildDotExistsExpr('nendat', 'nd', '');
            $diabanExpr = "COUNT(*) FILTER (WHERE COALESCE(nd.phuongxa_id, k.phuongxa_id) IS NOT NULL)";
            $ngoaiExpr = "COUNT(*) FILTER (WHERE {$inDotAll})";
        }

        $q->select([
            'total' => 'COUNT(*)',
            'diaban' => new Expression($diabanExpr),
            'ngoai_dot' => new Expression($ngoaiExpr),
            'da_qd' => 'COUNT(*) FILTER (WHERE nd.tiendo_id = 3)',
            'qd_huy' => 'COUNT(*) FILTER (WHERE nd.qd_khong_sudung = true)',
        ]);

        $row = $q->one();
        return [
            'total' => (int) ($row['total'] ?? 0),
            'diaban' => (int) ($row['diaban'] ?? 0),
            'ngoai_dot' => (int) ($row['ngoai_dot'] ?? 0),
            'da_qd' => (int) ($row['da_qd'] ?? 0),
            'qd_huy' => (int) ($row['qd_huy'] ?? 0),
        ];
    }

    private function buildCanHoProvider($selectedPxId, $dotIdSqlList, array $filters)
    {
        $query = CanHo::find()
            ->alias('ch')
            ->joinWith([
                'chungcu cc' => function ($q) {
                    $q->joinWith('phuongxa ccPx');
                },
                'tiendo',
                'hinhthucbotri',
            ])
            ->with(['chuHos'])
            ->where(['ch.status' => 1]);

        if ($selectedPxId > 0) {
            if ($dotIdSqlList !== '') {
                $inDot = $this->buildDotExistsExpr('canho', 'ch', $dotIdSqlList);
                $query->andWhere(['or', ['cc.phuongxa_id' => $selectedPxId], new Expression($inDot)]);
            } else {
                $query->andWhere(['cc.phuongxa_id' => $selectedPxId]);
            }
        }

        if ($filters['nguon'] === 'diaban' && $selectedPxId > 0) {
            $query->andWhere(['cc.phuongxa_id' => $selectedPxId]);
        } elseif ($filters['nguon'] === 'ngoai_dot') {
            if ($selectedPxId > 0) {
                if ($dotIdSqlList === '') {
                    $query->andWhere('1=0');
                } else {
                    $inDot = $this->buildDotExistsExpr('canho', 'ch', $dotIdSqlList);
                    $query->andWhere(['and', new Expression("COALESCE(cc.phuongxa_id, 0) <> :px"), new Expression($inDot)])
                        ->addParams([':px' => $selectedPxId]);
                }
            } else {
                $query->andWhere(new Expression($this->buildDotExistsExpr('canho', 'ch', '')));
            }
        } elseif ($filters['nguon'] === 'trong_dot') {
            if ($selectedPxId > 0 && $dotIdSqlList === '') {
                $query->andWhere('1=0');
            } else {
                $query->andWhere(new Expression($this->buildDotExistsExpr('canho', 'ch', $dotIdSqlList)));
            }
        }

        if ($filters['dot_id'] > 0) {
            $query->andWhere(new Expression('EXISTS (SELECT 1 FROM dot_canho dc_f WHERE dc_f.canho_id = ch.id AND dc_f.status = 1 AND dc_f.dot_id = :dotF)'))
                ->addParams([':dotF' => $filters['dot_id']]);
        }
        if ($filters['chungcu_id'] > 0) {
            $query->andWhere(['ch.chungcu_id' => $filters['chungcu_id']]);
        }
        if ($filters['tiendo_id'] > 0) {
            $query->andWhere(['ch.tiendo_id' => $filters['tiendo_id']]);
        }
        if ($filters['trangthai_boctham'] === '1') {
            $query->andWhere(['ch.trangthai_boctham' => true]);
        } elseif ($filters['trangthai_boctham'] === '0') {
            $query->andWhere(['or', ['ch.trangthai_boctham' => false], ['ch.trangthai_boctham' => null]]);
        }
        if ($filters['qd_khong_sudung'] === '1') {
            $query->andWhere(['ch.qd_khong_sudung' => true]);
        } elseif ($filters['qd_khong_sudung'] === '0') {
            $query->andWhere(['or', ['ch.qd_khong_sudung' => false], ['ch.qd_khong_sudung' => null]]);
        }
        if ($filters['keyword'] !== '') {
            $kw = $filters['keyword'];
            $query->andWhere([
                'or',
                ['ilike', 'ch.ch_madinhdanh', $kw],
                ['ilike', 'ch.sohieu_can', $kw],
                ['ilike', 'ch.quyetdinh', $kw],
                ['ilike', 'ch.so_hd', $kw],
                ['ilike', 'cc.ten_chungcu', $kw],
                new Expression('EXISTS (SELECT 1 FROM chuho cho WHERE cho.canho_id = ch.id AND cho.status = 1 AND cho.hoten ILIKE :kw)'),
            ])->addParams([':kw' => '%' . $kw . '%']);
        }

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
                'params' => array_merge(Yii::$app->request->queryParams, ['tab' => 'canho']),
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => [
                    'id' => ['asc' => ['ch.id' => SORT_ASC], 'desc' => ['ch.id' => SORT_DESC]],
                    'sohieu_can' => ['asc' => ['ch.sohieu_can' => SORT_ASC], 'desc' => ['ch.sohieu_can' => SORT_DESC]],
                    'ch_madinhdanh' => ['asc' => ['ch.ch_madinhdanh' => SORT_ASC], 'desc' => ['ch.ch_madinhdanh' => SORT_DESC]],
                    'tiendo_id' => ['asc' => ['ch.tiendo_id' => SORT_ASC], 'desc' => ['ch.tiendo_id' => SORT_DESC]],
                    'dientich' => ['asc' => ['ch.dientich' => SORT_ASC], 'desc' => ['ch.dientich' => SORT_DESC]],
                ],
            ],
        ]);
    }

    private function buildNenDatProvider($selectedPxId, $dotIdSqlList, array $filters)
    {
        $query = NenDat::find()
            ->alias('nd')
            ->joinWith([
                'khuTdc k' => function ($q) {
                    $q->joinWith('phuongxa kPx');
                },
                'phuongxa ndPx',
                'tiendo',
            ])
            ->with(['chuHos'])
            ->where(['nd.status' => 1]);

        if ($selectedPxId > 0) {
            if ($dotIdSqlList !== '') {
                $inDot = $this->buildDotExistsExpr('nendat', 'nd', $dotIdSqlList);
                $query->andWhere(['or', new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px'), new Expression($inDot)])
                    ->addParams([':px' => $selectedPxId]);
            } else {
                $query->andWhere(new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px'))
                    ->addParams([':px' => $selectedPxId]);
            }
        }

        if ($filters['nguon'] === 'diaban' && $selectedPxId > 0) {
            $query->andWhere(new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px'))
                ->addParams([':px' => $selectedPxId]);
        } elseif ($filters['nguon'] === 'ngoai_dot') {
            if ($selectedPxId > 0) {
                if ($dotIdSqlList === '') {
                    $query->andWhere('1=0');
                } else {
                    $inDot = $this->buildDotExistsExpr('nendat', 'nd', $dotIdSqlList);
                    $query->andWhere(['and', new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id, 0) <> :px'), new Expression($inDot)])
                        ->addParams([':px' => $selectedPxId]);
                }
            } else {
                $query->andWhere(new Expression($this->buildDotExistsExpr('nendat', 'nd', '')));
            }
        } elseif ($filters['nguon'] === 'trong_dot') {
            if ($selectedPxId > 0 && $dotIdSqlList === '') {
                $query->andWhere('1=0');
            } else {
                $query->andWhere(new Expression($this->buildDotExistsExpr('nendat', 'nd', $dotIdSqlList)));
            }
        }

        if ($filters['dot_id'] > 0) {
            $query->andWhere(new Expression('EXISTS (SELECT 1 FROM dot_nendat dn_f WHERE dn_f.nendat_id = nd.id AND dn_f.status = 1 AND dn_f.dot_id = :dotF)'))
                ->addParams([':dotF' => $filters['dot_id']]);
        }
        if ($filters['khu_tdc_id'] > 0) {
            $query->andWhere(['nd.khu_tdc_id' => $filters['khu_tdc_id']]);
        }
        if ($filters['tiendo_id'] > 0) {
            $query->andWhere(['nd.tiendo_id' => $filters['tiendo_id']]);
        }
        if ($filters['trangthai_boctham'] === '1') {
            $query->andWhere(['nd.trangthai_boctham' => true]);
        } elseif ($filters['trangthai_boctham'] === '0') {
            $query->andWhere(['or', ['nd.trangthai_boctham' => false], ['nd.trangthai_boctham' => null]]);
        }
        if ($filters['qd_khong_sudung'] === '1') {
            $query->andWhere(['nd.qd_khong_sudung' => true]);
        } elseif ($filters['qd_khong_sudung'] === '0') {
            $query->andWhere(['or', ['nd.qd_khong_sudung' => false], ['nd.qd_khong_sudung' => null]]);
        }
        if ($filters['keyword'] !== '') {
            $kw = $filters['keyword'];
            $query->andWhere([
                'or',
                ['ilike', 'nd.nd_madinhdanh', $kw],
                ['ilike', 'nd.sohieu_can', $kw],
                ['ilike', 'nd.soqd_botri_bandau', $kw],
                ['ilike', 'nd.so_hd', $kw],
                ['ilike', 'k.ten_khu', $kw],
                new Expression('EXISTS (SELECT 1 FROM chuho cho WHERE cho.nendat_id = nd.id AND cho.status = 1 AND cho.hoten ILIKE :kw)'),
            ])->addParams([':kw' => '%' . $kw . '%']);
        }

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
                'params' => array_merge(Yii::$app->request->queryParams, ['tab' => 'nendat']),
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => [
                    'id' => ['asc' => ['nd.id' => SORT_ASC], 'desc' => ['nd.id' => SORT_DESC]],
                    'sohieu_can' => ['asc' => ['nd.sohieu_can' => SORT_ASC], 'desc' => ['nd.sohieu_can' => SORT_DESC]],
                    'nd_madinhdanh' => ['asc' => ['nd.nd_madinhdanh' => SORT_ASC], 'desc' => ['nd.nd_madinhdanh' => SORT_DESC]],
                    'tiendo_id' => ['asc' => ['nd.tiendo_id' => SORT_ASC], 'desc' => ['nd.tiendo_id' => SORT_DESC]],
                    'dientich' => ['asc' => ['nd.dientich' => SORT_ASC], 'desc' => ['nd.dientich' => SORT_DESC]],
                ],
            ],
        ]);
    }

    private function getDotOptions(array $wardDotIds, $selectedPxId)
    {
        if ($selectedPxId > 0 && empty($wardDotIds)) {
            return [];
        }
        $q = (new Query())
            ->select(['d.id', 'd.ten AS dot_ten', 'da.ten AS duan_ten'])
            ->from('dot_dangky d')
            ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
            ->where(['d.status' => 1])
            ->orderBy(['d.id' => SORT_DESC]);
        if ($selectedPxId > 0) {
            $q->andWhere(['d.id' => $wardDotIds]);
        }
        $out = [];
        foreach ($q->all() as $r) {
            $label = trim(($r['duan_ten'] ?: 'Dự án') . ' — ' . ($r['dot_ten'] ?: ('Đợt #' . $r['id'])));
            $out[$r['id']] = $label;
        }
        return $out;
    }

    private function getScopedChungCuOptions($selectedPxId, $dotIdSqlList)
    {
        $q = (new Query())
            ->select(['cc.id', 'cc.ten_chungcu'])
            ->distinct()
            ->from('chung_cu cc')
            ->innerJoin('can_ho ch', 'ch.chungcu_id = cc.id AND ch.status = 1')
            ->where(['cc.status' => 1])
            ->orderBy(['cc.ten_chungcu' => SORT_ASC]);

        if ($selectedPxId > 0) {
            if ($dotIdSqlList !== '') {
                $inDot = $this->buildDotExistsExpr('canho', 'ch', $dotIdSqlList);
                $q->andWhere(['or', ['cc.phuongxa_id' => $selectedPxId], new Expression($inDot)]);
            } else {
                $q->andWhere(['cc.phuongxa_id' => $selectedPxId]);
            }
        }
        return ArrayHelper::map($q->all(), 'id', 'ten_chungcu');
    }

    private function getScopedKhuTdcOptions($selectedPxId, $dotIdSqlList)
    {
        $q = (new Query())
            ->select(['k.id', 'k.ten_khu'])
            ->distinct()
            ->from('khu_tdc k')
            ->innerJoin('nen_dat nd', 'nd.khu_tdc_id = k.id AND nd.status = 1')
            ->where(['k.status' => 1])
            ->orderBy(['k.ten_khu' => SORT_ASC]);

        if ($selectedPxId > 0) {
            if ($dotIdSqlList !== '') {
                $inDot = $this->buildDotExistsExpr('nendat', 'nd', $dotIdSqlList);
                $q->andWhere(['or', new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px'), new Expression($inDot)])
                    ->addParams([':px' => $selectedPxId]);
            } else {
                $q->andWhere(new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id) = :px'))
                    ->addParams([':px' => $selectedPxId]);
            }
        }
        return ArrayHelper::map($q->all(), 'id', 'ten_khu');
    }

    private function fetchAssignedDotsMap($type, array $unitIds, array $wardDotIds, $selectedPxId)
    {
        $unitIds = array_values(array_filter(array_map('intval', $unitIds)));
        if (empty($unitIds)) {
            return [];
        }
        if ($selectedPxId > 0 && empty($wardDotIds)) {
            return [];
        }

        if ($type === 'canho') {
            $q = (new Query())
                ->select(['unit_id' => 'dc.canho_id', 'dot_id' => 'd.id', 'dot_ten' => 'd.ten', 'duan_ten' => 'da.ten'])
                ->from('dot_canho dc')
                ->innerJoin('dot_dangky d', 'd.id = dc.dot_id AND d.status = 1')
                ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
                ->where(['dc.status' => 1, 'dc.canho_id' => $unitIds])
                ->orderBy(['d.id' => SORT_DESC]);
        } else {
            $q = (new Query())
                ->select(['unit_id' => 'dn.nendat_id', 'dot_id' => 'd.id', 'dot_ten' => 'd.ten', 'duan_ten' => 'da.ten'])
                ->from('dot_nendat dn')
                ->innerJoin('dot_dangky d', 'd.id = dn.dot_id AND d.status = 1')
                ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
                ->where(['dn.status' => 1, 'dn.nendat_id' => $unitIds])
                ->orderBy(['d.id' => SORT_DESC]);
        }

        if ($selectedPxId > 0) {
            $q->andWhere(['d.id' => $wardDotIds]);
        }

        $map = [];
        foreach ($q->all() as $r) {
            $uid = (int) $r['unit_id'];
            $map[$uid][] = $r;
        }
        return $map;
    }
}
