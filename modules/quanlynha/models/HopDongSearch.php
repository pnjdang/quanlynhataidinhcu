<?php

namespace app\modules\quanlynha\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\NenDat;
use app\modules\services\AuthService;

/**
 * Tìm kiếm Hợp đồng & Bàn giao trực tiếp trên quỹ Căn hộ và Nền đất đã ban hành QĐ / chuyển hồ sơ.
 * - Bảng Căn hộ: dành cho TT QLN&GĐXD, Sở XD, Admin.
 * - Bảng Nền đất: tự động lọc theo địa bàn Phường/Xã quản lý vị trí nền đất đó.
 */
class HopDongSearch extends Model
{
    public $search_ma_dinhdanh;
    public $search_phuong_xa;
    public $search_chungcu;
    public $search_canho;
    public $search_khoi;
    public $search_tang;
    public $search_khu_tdc;
    public $search_nendat;
    public $search_chuho;
    public $search_so_qd;
    public $search_so_hd;
    public $search_tiendo;

    public function rules()
    {
        return [
            [[
                'search_ma_dinhdanh',
                'search_phuong_xa',
                'search_chungcu',
                'search_canho',
                'search_khoi',
                'search_tang',
                'search_khu_tdc',
                'search_nendat',
                'search_chuho',
                'search_so_qd',
                'search_so_hd',
                'search_tiendo',
            ], 'safe'],
        ];
    }

    /**
     * Danh sách Căn hộ đã ban hành QĐ / chuyển hồ sơ hợp đồng (chờ bàn giao hoặc đã bàn giao).
     */
    public function searchCanho($params)
    {
        $query = CanHo::find()
            ->alias('ch')
            ->joinWith([
                'chungcu cc' => function ($q) {
                    $q->joinWith('phuongxa px');
                },
                'tiendo td',
                'hinhthucbotri ht',
            ])
            ->with(['chuHos', 'qdDieuChinhs', 'qdBanHanhPhuongXa'])
            ->where(['ch.status' => 1])
            ->andWhere(['or', ['ch.da_chuyen_hd' => true], ['ch.tiendo_id' => [2, 3]]]);

        $dataProvider = new ActiveDataProvider([
            'id' => 'dp-hd-canho',
            'query' => $query,
            'pagination' => ['pageSize' => 20, 'pageParam' => 'page-ch'],
            'sort' => [
                'defaultOrder' => ['tiendo_sort' => SORT_ASC, 'id' => SORT_DESC],
                'attributes' => [
                    'id' => ['asc' => ['ch.id' => SORT_ASC], 'desc' => ['ch.id' => SORT_DESC]],
                    'tiendo_sort' => [
                        'asc' => [new Expression('CASE WHEN ch.tiendo_id = 3 THEN 0 WHEN ch.tiendo_id = 2 THEN 1 ELSE 2 END ASC'), 'ch.chuyen_hd_at' => SORT_DESC, 'ch.id' => SORT_DESC],
                        'desc' => [new Expression('CASE WHEN ch.tiendo_id = 3 THEN 0 WHEN ch.tiendo_id = 2 THEN 1 ELSE 2 END DESC'), 'ch.id' => SORT_DESC],
                    ],
                ],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        if (!empty($this->search_ma_dinhdanh)) {
            $query->andWhere(['ilike', 'ch.ch_madinhdanh', trim($this->search_ma_dinhdanh)]);
        }
        if (!empty($this->search_phuong_xa)) {
            $query->andWhere(['ilike', 'px.ten', trim($this->search_phuong_xa)]);
        }
        if (!empty($this->search_chungcu)) {
            $query->andWhere(['ilike', 'cc.ten_chungcu', trim($this->search_chungcu)]);
        }
        if (!empty($this->search_canho)) {
            $query->andWhere(['ilike', 'ch.sohieu_can', trim($this->search_canho)]);
        }
        if ($this->search_khoi !== '' && $this->search_khoi !== null) {
            $query->andWhere(['ilike', 'ch.khoi', trim($this->search_khoi)]);
        }
        if ($this->search_tang !== '' && $this->search_tang !== null) {
            $query->andWhere(['ilike', 'ch.tang', trim($this->search_tang)]);
        }
        if (!empty($this->search_chuho)) {
            $kw = trim($this->search_chuho);
            $query->andWhere(['or',
                ['ilike', 'ch.chuho_1', $kw],
                new Expression('EXISTS (SELECT 1 FROM chuho c_h WHERE c_h.canho_id = ch.id AND c_h.status = 1 AND c_h.hoten ILIKE :chkw)', [':chkw' => "%{$kw}%"]),
            ]);
        }
        if (!empty($this->search_so_qd)) {
            $kw = trim($this->search_so_qd);
            $query->andWhere(['or',
                ['ilike', 'ch.quyetdinh', $kw],
                ['ilike', 'ch.soqd_botri_bandau', $kw],
                ['ilike', 'ch.soqd_botri_dieuchinh', $kw],
                new Expression('EXISTS (SELECT 1 FROM qd_botri_dieuchinh qd WHERE qd.object_type = \'can_ho\' AND qd.object_id = ch.id AND qd.status = 1 AND qd.so_qd ILIKE :qdkw)', [':qdkw' => "%{$kw}%"]),
            ]);
        }
        if (!empty($this->search_so_hd)) {
            $query->andWhere(['ilike', 'ch.so_hd', trim($this->search_so_hd)]);
        }
        if ($this->search_tiendo !== '' && $this->search_tiendo !== null) {
            $query->andWhere(['ch.tiendo_id' => (int) $this->search_tiendo]);
        }

        return $dataProvider;
    }

    /**
     * Danh sách Nền đất đã ban hành QĐ / chuyển hồ sơ hợp đồng.
     * - Tài khoản Phường/Xã: chỉ thấy nền đất tọa lạc trên địa bàn phường mình (quản lý vị trí nền đất).
     */
    public function searchNendat($params)
    {
        $query = NenDat::find()
            ->alias('nd')
            ->joinWith([
                'khuTdc k' => function ($q) {
                    $q->joinWith('phuongxa kPx');
                },
                'phuongxa ndPx',
                'tiendo td',
            ])
            ->with(['chuHos', 'qdDieuChinhs', 'qdBanHanhPhuongXa'])
            ->where(['nd.status' => 1])
            ->andWhere(['or', ['nd.da_chuyen_hd' => true], ['nd.tiendo_id' => [2, 3]]]);

        // Phân luồng theo Phường quản lý vị trí nền đất
        if (!AuthService::isAdmin() && !AuthService::isSoxaydung() && !AuthService::isQuanlyNendat()) {
            $userPxId = (int) AuthService::getPhuongxaId();
            if ($userPxId > 0) {
                $query->andWhere(new Expression('COALESCE(nd.phuongxa_id, k.phuongxa_id) = :userPxId', [':userPxId' => $userPxId]));
            } else {
                $query->andWhere('1=0');
            }
        }

        $dataProvider = new ActiveDataProvider([
            'id' => 'dp-hd-nendat',
            'query' => $query,
            'pagination' => ['pageSize' => 20, 'pageParam' => 'page-nd'],
            'sort' => [
                'defaultOrder' => ['tiendo_sort' => SORT_ASC, 'id' => SORT_DESC],
                'attributes' => [
                    'id' => ['asc' => ['nd.id' => SORT_ASC], 'desc' => ['nd.id' => SORT_DESC]],
                    'tiendo_sort' => [
                        'asc' => [new Expression('CASE WHEN nd.tiendo_id = 3 THEN 0 WHEN nd.tiendo_id = 2 THEN 1 ELSE 2 END ASC'), 'nd.chuyen_hd_at' => SORT_DESC, 'nd.id' => SORT_DESC],
                        'desc' => [new Expression('CASE WHEN nd.tiendo_id = 3 THEN 0 WHEN nd.tiendo_id = 2 THEN 1 ELSE 2 END DESC'), 'nd.id' => SORT_DESC],
                    ],
                ],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        if (!empty($this->search_ma_dinhdanh)) {
            $query->andWhere(['ilike', 'nd.nd_madinhdanh', trim($this->search_ma_dinhdanh)]);
        }
        if (!empty($this->search_phuong_xa)) {
            $kwPx = trim($this->search_phuong_xa);
            $query->andWhere(['or', ['ilike', 'ndPx.ten', $kwPx], ['ilike', 'kPx.ten', $kwPx]]);
        }
        if (!empty($this->search_khu_tdc)) {
            $query->andWhere(['ilike', 'k.ten_khu', trim($this->search_khu_tdc)]);
        }
        if (!empty($this->search_nendat)) {
            $query->andWhere(['ilike', 'nd.sohieu_can', trim($this->search_nendat)]);
        }
        if (!empty($this->search_chuho)) {
            $kw = trim($this->search_chuho);
            $query->andWhere(['or',
                ['ilike', 'nd.chuho_1', $kw],
                new Expression('EXISTS (SELECT 1 FROM chuho c_h WHERE c_h.nendat_id = nd.id AND c_h.status = 1 AND c_h.hoten ILIKE :ndchkw)', [':ndchkw' => "%{$kw}%"]),
            ]);
        }
        if (!empty($this->search_so_qd)) {
            $kw = trim($this->search_so_qd);
            $query->andWhere(['or',
                ['ilike', 'nd.quyetdinh', $kw],
                ['ilike', 'nd.soqd_botri_bandau', $kw],
                ['ilike', 'nd.soqd_botri_dieuchinh', $kw],
                new Expression('EXISTS (SELECT 1 FROM qd_botri_dieuchinh qd WHERE qd.object_type = \'nen_dat\' AND qd.object_id = nd.id AND qd.status = 1 AND qd.so_qd ILIKE :ndqdkw)', [':ndqdkw' => "%{$kw}%"]),
            ]);
        }
        if (!empty($this->search_so_hd)) {
            $query->andWhere(['ilike', 'nd.so_hd', trim($this->search_so_hd)]);
        }
        if ($this->search_tiendo !== '' && $this->search_tiendo !== null) {
            $query->andWhere(['nd.tiendo_id' => (int) $this->search_tiendo]);
        }

        return $dataProvider;
    }
}
