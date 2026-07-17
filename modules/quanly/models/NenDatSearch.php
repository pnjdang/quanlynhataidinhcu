<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\NenDat;

/**
 * NenDatSearch represents the model behind the search form about `app\modules\quanly\models\NenDat`.
 */
class NenDatSearch extends NenDat
{
    public $is_selected;
    public $dientich_from;
    public $dientich_to;
    public $khu_tdc_name;
    public $nendat_ma_dinhdanh;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'khu_tdc_id', 'phuongxa_id', 'trangthaisudung_id', 'trangthaiphaply_id', 'status', 'created_by', 'updated_by', 'is_selected'], 'integer'],
            [['sohieu_can', 'hinhanh', 'ghichu', 'created_at', 'updated_at','ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dv_bangiao', 'ma_dinhdanh', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly','tiendo_id', 'nendat_ma_dinhdanh'], 'safe'],
            [['dientich', 'giatri_hd', 'dientich_from', 'dientich_to', 'd_sotien_thu', 'd_sotien_conlai'], 'number'],
            [[ 'trangthai_capgiay', 'trangthai_noptien','trangthai_boctham'], 'boolean'],
            [['khu_tdc_name'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = NenDat::find()->where(['nen_dat.status' => 1]);
        $query->joinWith(['khuTdc']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $dataProvider->sort->attributes['nendat_ma_dinhdanh'] = [
            'asc' => ['khu_tdc.ma_dinhdanh' => SORT_ASC],
            'desc' => ['khu_tdc.ma_dinhdanh' => SORT_DESC],
        ];

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'nen_dat.id' => $this->id,
            'nen_dat.khu_tdc_id' => $this->khu_tdc_id,
            'nen_dat.dientich' => $this->dientich,
            'nen_dat.trangthaisudung_id' => $this->trangthaisudung_id,
            'nen_dat.trangthaiphaply_id' => $this->trangthaiphaply_id,
            'nen_dat.giatri_hd' => $this->giatri_hd,
            'nen_dat.created_by' => $this->created_by,
            'nen_dat.created_at' => $this->created_at,
            'nen_dat.updated_at' => $this->updated_at,
            'nen_dat.updated_by' => $this->updated_by,
            'nen_dat.ngay_tiepnhan' => $this->ngay_tiepnhan,
            'nen_dat.ngay_bangiao' => $this->ngay_bangiao,
            'nen_dat.d_sotien_thu' => $this->d_sotien_thu,
            'nen_dat.d_sotien_conlai' => $this->d_sotien_conlai,
            'nen_dat.trangthai_capgiay' => $this->trangthai_capgiay,
            'nen_dat.trangthai_noptien' => $this->trangthai_noptien,
            'nen_dat.trangthai_boctham' => $this->trangthai_boctham,
            'khu_tdc.phuongxa_id' => $this->phuongxa_id,
        ]);

        if (is_string($this->tiendo_id) && strpos($this->tiendo_id, ',') !== false) {
            $query->andFilterWhere(['nen_dat.tiendo_id' => explode(',', $this->tiendo_id)]);
        } else {
            $query->andFilterWhere(['nen_dat.tiendo_id' => $this->tiendo_id]);
        }

        // range filter for diện tích
        $query->andFilterWhere(['>=', 'dientich', $this->dientich_from])
              ->andFilterWhere(['<=', 'dientich', $this->dientich_to]);
        // text search for khu name
        $query->andFilterWhere(['ilike', 'khu_tdc.ten_khu', $this->khu_tdc_name]);

       $query->andFilterWhere(['like', 'nen_dat.sohieu_can', $this->sohieu_can])
            ->andFilterWhere(['like', 'nen_dat.hinhanh', $this->hinhanh])
            ->andFilterWhere(['like', 'nen_dat.ghichu', $this->ghichu])
            ->andFilterWhere(['>=', 'nen_dat.dientich', $this->dientich_from])
            ->andFilterWhere(['<=', 'nen_dat.dientich', $this->dientich_to])
            ->andFilterWhere(['like', 'nen_dat.khoi', $this->khoi])
            ->andFilterWhere(['like', 'nen_dat.dv_quanly', $this->dv_quanly])
            ->andFilterWhere(['like', 'nen_dat.quyetdinh', $this->quyetdinh])
            ->andFilterWhere(['like', 'nen_dat.geom', $this->geom])
            ->andFilterWhere(['like', 'nen_dat.dv_bangiao', $this->dv_bangiao])
            ->andFilterWhere(['like', 'nen_dat.ma_dinhdanh', $this->ma_dinhdanh])
            ->andFilterWhere(['like', 'khu_tdc.ma_dinhdanh', $this->nendat_ma_dinhdanh])
            ->andFilterWhere(['like', 'nen_dat.phap_ly_giao_quan_ly', $this->phap_ly_giao_quan_ly])
            ->andFilterWhere(['like', 'nen_dat.don_vi_duoc_giao_quan_ly', $this->don_vi_duoc_giao_quan_ly]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            [
                'attribute' => 'khuTdc.ma_dinhdanh',
                'label' => 'Mã định danh',
            ],
             [
                'attribute' => 'khuTdc.phuongxa.ten',
                'label' => 'Phường xã',
            ],
            [
                'attribute' => 'khuTdc.ten_khu',
                'label' => 'Tên khu TĐC',
            ],
            [
                'attribute' => 'khuTdc.diachi',
                'label' => 'Địa chỉ khu TĐC',
            ],
            [
                'attribute' => 'lat',
                'label' => 'Vĩ độ',
            ],
            [
                'attribute' => 'long',
                'label' => 'Kinh độ',
            ],
            [
                'attribute' => 'sohieu_can',
                'label' => 'Mã nền đất',
            ],
            [
                'attribute' => 'dientich',
                'label' => 'Diện tích (m2)',
            ],
            [
                'attribute' => 'ngay_tiepnhan',
                'label' => 'Ngày tiếp nhận',
            ],
            [
                'attribute' => 'phap_ly_giao_quan_ly',
                'label' => 'Pháp lý giao quản lý',
            ],
            [
                'attribute' => 'don_vi_duoc_giao_quan_ly',
                'label' => 'Đơn vị được giao quản lý',
            ],
            [
                'attribute' => 'dv_quanly',
                'label' => 'Đơn vị quản lý',
            ],
             [
                'attribute' => 'quyetdinh',
                'label' => 'Quyết định',
            ],
            [
                'attribute' => 'trangthaisudung.ten',
                'label' => 'Trạng thái sử dụng',
            ],
            [
                'attribute' => 'trangthaiphaply.ten',
                'label' => 'Trạng thái pháp lý',
            ],
            [
                'attribute' => 'tiendo.ten',
                'label' => 'Tiến độ bố trí',
            ],
            [
                'attribute' => 'giatri_hd',
                'label' => 'Giá trị hợp đồng',
            ],
            [
                'attribute' => 'hinhanh',
                'label' => 'Ảnh thực tế',
            ],
            [
                'attribute' => 'ngay_bangiao',
                'label' => 'Ngày bàn giao',
            ],
            [
                'attribute' => 'trangthai_capgiay',
                'label' => 'Cấp giấy CNQSDĐ',
            ],
            [
                'attribute' => 'trangthai_noptien',
                'label' => 'Tình trạng nộp tiền',
            ],
             [
                'attribute' => 'trangthai_boctham',
                'label' => 'Tình trạng bốc thăm',
            ],
             [
                'attribute' => 'ghichu',
                'label' => 'Ghi chú',
            ],
           
        ];
    }
}
