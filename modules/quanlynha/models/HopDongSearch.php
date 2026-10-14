<?php

namespace app\modules\quanlynha\models;

use app\modules\commons\models\ResettlementProcess;
use app\modules\services\QuytrinhService;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

/**
 * Search model cho ResettlementProcess dùng ở trang hop-dong/index
 */
class HopDongSearch extends ResettlementProcess
{
    // Thuộc tính filter mở rộng
    public $search_ma_dinhdanh;
    public $search_phuong_xa;
    public $search_ten;
    public $search_canho;
    public $search_chungcu;
    public $search_khu_tdc;
    public $search_nendat;
    public $search_hinhthuc_hd;
    public $search_status;

    // New apartment columns
    public $search_tang;
    public $search_block;
    public $search_dientich;
    public $search_ngay_tiepnhan;
    public $search_phaply_giao_ql;
    public $search_dv_duoc_giao_ql;
    public $search_dv_quanly;
    public $search_quyetdinh;
    public $search_thoi_han_sd;
    public $search_ngay_bangiao;
    public $search_dv_bangiao;

    public function rules()
    {
        return [
            [['search_ten', 'search_canho', 'search_chungcu', 'search_khu_tdc', 'search_nendat', 'search_hinhthuc_hd', 'search_status', 'search_ma_dinhdanh', 'search_phuong_xa'], 'safe'],
            [['search_tang', 'search_block', 'search_dientich', 'search_ngay_tiepnhan', 'search_phaply_giao_ql', 'search_dv_duoc_giao_ql', 'search_dv_quanly', 'search_quyetdinh', 'search_thoi_han_sd', 'search_ngay_bangiao', 'search_dv_bangiao'], 'safe'],
        ];
    }

    /**
     * DataProvider cho hồ sơ chọn Căn hộ
     */
    public function searchCanho($params)
    {
        $step5Statuses = QuytrinhService::getStatusStep5();

        $query = ResettlementProcess::find()
            ->where(['in', 'resettlement_process.status', $step5Statuses])
            ->andWhere(['IS NOT', 'resettlement_process.canho_id', null]);
        $query->joinWith(['hoDan', 'canho.chungcu.phuongxa']);

        $dataProvider = new ActiveDataProvider([
            'id' => 'dp-canho',
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if ($this->search_ten) {
            $query->andFilterWhere(['ilike', 'ho_dan.ten', $this->search_ten]);
        }
        if ($this->search_canho) {
            $query->andFilterWhere(['ilike', 'canho.sohieu_can', $this->search_canho]);
        }
        if ($this->search_chungcu) {
            $query->andFilterWhere(['ilike', 'chung_cu.ten_chungcu', $this->search_chungcu]);
        }
        if ($this->search_hinhthuc_hd) {
            $query->andFilterWhere(['ilike', 'canho.d_hinhthuc_hd', $this->search_hinhthuc_hd]);
        }
        if ($this->search_ma_dinhdanh) {
            $query->andFilterWhere(['or',
                ['ilike', 'canho.ch_madinhdanh', $this->search_ma_dinhdanh],
                ['ilike', 'can_ho.ch_madinhdanh', $this->search_ma_dinhdanh],
            ]);
        }
        if ($this->search_phuong_xa) {
            $query->andFilterWhere(['ilike', 'phuongxa.ten', $this->search_phuong_xa]);
        }

        // New apartment filters
        if ($this->search_tang) {
            $query->andFilterWhere(['ilike', 'canho.tang', $this->search_tang]);
        }
        if ($this->search_block) {
            $query->andFilterWhere(['ilike', 'canho.khoi', $this->search_block]);
        }
        if ($this->search_dientich) {
            $query->andFilterWhere(['canho.dientich' => $this->search_dientich]);
        }
        if ($this->search_ngay_tiepnhan) {
            $query->andFilterWhere(['ilike', 'canho.ngay_tiepnhan', $this->search_ngay_tiepnhan]);
        }
        if ($this->search_phaply_giao_ql) {
            $query->andFilterWhere(['ilike', 'canho.phap_ly_giao_quan_ly', $this->search_phaply_giao_ql]);
        }
        if ($this->search_dv_duoc_giao_ql) {
            $query->andFilterWhere(['ilike', 'canho.don_vi_duoc_giao_quan_ly', $this->search_dv_duoc_giao_ql]);
        }
        if ($this->search_dv_quanly) {
            $query->andFilterWhere(['ilike', 'canho.dv_quanly', $this->search_dv_quanly]);
        }
        if ($this->search_quyetdinh) {
            $query->andFilterWhere(['ilike', 'canho.quyetdinh', $this->search_quyetdinh]);
        }
        if ($this->search_thoi_han_sd) {
            $query->andFilterWhere(['ilike', 'canho.thoi_han_su_dung', $this->search_thoi_han_sd]);
        }
        if ($this->search_ngay_bangiao) {
            $query->andFilterWhere(['ilike', 'canho.ngay_bangiao', $this->search_ngay_bangiao]);
        }
        if ($this->search_dv_bangiao) {
            $query->andFilterWhere(['ilike', 'canho.dv_bangiao', $this->search_dv_bangiao]);
        }

        if ($this->search_status) {
            $query->andFilterWhere(['resettlement_process.status' => $this->search_status]);
        }

        $this->applySortOrder($dataProvider, $step5Statuses);

        return $dataProvider;
    }

    /**
     * DataProvider cho hồ sơ chọn Nền đất
     */
    public function searchNendat($params)
    {
        $step5Statuses = QuytrinhService::getStatusStep5();

        $query = ResettlementProcess::find()
            ->where(['in', 'resettlement_process.status', $step5Statuses])
            ->andWhere(['IS NOT', 'resettlement_process.nendat_id', null]);
        $query->joinWith(['hoDan', 'nendat.phuongxa', 'nendat.khuTdc']);

        $dataProvider = new ActiveDataProvider([
            'id' => 'dp-nendat',
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if ($this->search_ten) {
            $query->andFilterWhere(['ilike', 'ho_dan.ten', $this->search_ten]);
        }
        if ($this->search_khu_tdc) {
            $query->andFilterWhere(['ilike', 'khu_tdc.ten_khu', $this->search_khu_tdc]);
        }
        if ($this->search_nendat) {
            $query->andFilterWhere(['or',
                ['ilike', 'nendat.sohieu_can', $this->search_nendat],
                ['ilike', 'nen_dat.sohieu_can', $this->search_nendat],
            ]);
        }
        if ($this->search_hinhthuc_hd) {
            $query->andFilterWhere(['or',
                ['ilike', 'nendat.d_hinhthuc_hd', $this->search_hinhthuc_hd],
                ['ilike', 'nen_dat.d_hinhthuc_hd', $this->search_hinhthuc_hd],
            ]);
        }
        if ($this->search_ma_dinhdanh) {
            $query->andFilterWhere(['or',
                ['ilike', 'nendat.nd_madinhdanh', $this->search_ma_dinhdanh],
                ['ilike', 'nen_dat.nd_madinhdanh', $this->search_ma_dinhdanh],
            ]);
        }
        if ($this->search_phuong_xa) {
            $query->andFilterWhere(['ilike', 'phuongxa.ten', $this->search_phuong_xa]);
        }
        if ($this->search_status) {
            $query->andFilterWhere(['resettlement_process.status' => $this->search_status]);
        }

        $this->applySortOrder($dataProvider, $step5Statuses);

        return $dataProvider;
    }

    private function applySortOrder($dataProvider, $step5Statuses)
    {
        $expression = "CASE resettlement_process.status ";
        foreach ($step5Statuses as $idx => $status) {
            $expression .= "WHEN '$status' THEN $idx ";
        }
        $expression .= "ELSE " . count($step5Statuses) . " END";

        $dataProvider->sort->attributes['status_priority'] = [
            'asc' => new Expression($expression),
            'desc' => new Expression($expression . ' DESC'),
        ];
        $dataProvider->sort->defaultOrder = [
            'status_priority' => SORT_ASC,
            'updated_at' => SORT_DESC,
        ];
    }
}
