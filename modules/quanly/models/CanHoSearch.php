<?php

namespace app\modules\quanly\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * CanHoSearch represents the model behind the search form of `app\modules\quanly\models\CanHo`.
 */
class CanHoSearch extends CanHo
{
    public $dientich_from;
    public $dientich_to;
    public $is_selected;
    public $phuongxa_id;
    public $chungcu_ma_dinhdanh;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'tang', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'is_selected', 'dacbiet_id', 'phuongxa_id'], 'integer'],
            [['sohieu_can', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'chungcu_id', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dv_bangiao', 'ma_dinhdanh', 'dai', 'rong', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'thoi_han_su_dung', 'tiendo_id', 'chungcu_ma_dinhdanh'], 'safe'],
            [['dientich', 'giatri_hd', 'dientich_from', 'dientich_to', 'd_sotien_thu', 'd_sotien_conlai'], 'number'],
            [[ 'trangthai_capgiay', 'trangthai_noptien', 'trangthai_loai', 'trangthai_dacbiet','trangthai_boctham'], 'boolean'],
        ];
    }

    /**
     * {@inheritdoc}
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
        $query = CanHo::find()->where(['can_ho.status' => 1]);
        $query->joinWith(['chungcu']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $dataProvider->sort->attributes['chungcu_ma_dinhdanh'] = [
            'asc' => ['chung_cu.ma_dinhdanh' => SORT_ASC],
            'desc' => ['chung_cu.ma_dinhdanh' => SORT_DESC],
        ];

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'can_ho.id' => $this->id,
            'can_ho.tang' => $this->tang,
            'can_ho.dientich' => $this->dientich,
            'can_ho.sophong_ngu' => $this->sophong_ngu,
            'can_ho.trangthaisudung_id' => $this->trangthaisudung_id,
            'can_ho.trangthaiphaply_id' => $this->trangthaiphaply_id,
            'can_ho.tiendo_id' => $this->tiendo_id,
            'can_ho.giatri_hd' => $this->giatri_hd,
            'can_ho.nguoidan_id' => $this->nguoidan_id,
            'can_ho.created_by' => $this->created_by,
            'can_ho.created_at' => $this->created_at,
            'can_ho.updated_at' => $this->updated_at,
            'can_ho.updated_by' => $this->updated_by,
            'can_ho.tinhtrangvatly_id' => $this->tinhtrangvatly_id,
            'can_ho.ngay_tiepnhan' => $this->ngay_tiepnhan,
            'can_ho.ngay_bangiao' => $this->ngay_bangiao,
            'can_ho.d_sotien_thu' => $this->d_sotien_thu,
            'can_ho.d_sotien_conlai' => $this->d_sotien_conlai,
            'can_ho.trangthai_capgiay' => $this->trangthai_capgiay,
            'can_ho.trangthai_noptien' => $this->trangthai_noptien,
            'can_ho.trangthai_boctham' => $this->trangthai_boctham,
            'can_ho.trangthai_loai' => $this->trangthai_loai,
            'can_ho.trangthai_dacbiet' => $this->trangthai_dacbiet,
            'can_ho.dacbiet_id' => $this->dacbiet_id,
            'chung_cu.phuongxa_id' => $this->phuongxa_id,
        ]);

        $query->andFilterWhere(['like', 'can_ho.sohieu_can', $this->sohieu_can])
            ->andFilterWhere(['like', 'can_ho.hinhanh', $this->hinhanh])
            ->andFilterWhere(['like', 'can_ho.ghichu', $this->ghichu])
            ->andFilterWhere(['like', 'chung_cu.ten_chungcu', $this->chungcu_id])
            ->andFilterWhere(['>=', 'can_ho.dientich', $this->dientich_from])
            ->andFilterWhere(['<=', 'can_ho.dientich', $this->dientich_to])
            ->andFilterWhere(['like', 'can_ho.khoi', $this->khoi])
            ->andFilterWhere(['like', 'can_ho.dv_quanly', $this->dv_quanly])
            ->andFilterWhere(['like', 'can_ho.quyetdinh', $this->quyetdinh])
            ->andFilterWhere(['like', 'can_ho.geom', $this->geom])
            ->andFilterWhere(['like', 'can_ho.dv_bangiao', $this->dv_bangiao])
            ->andFilterWhere(['like', 'can_ho.ma_dinhdanh', $this->ma_dinhdanh])
            ->andFilterWhere(['like', 'can_ho.dai', $this->dai])
            ->andFilterWhere(['like', 'can_ho.rong', $this->rong])
            ->andFilterWhere(['like', 'chung_cu.ma_dinhdanh', $this->chungcu_ma_dinhdanh])
            ->andFilterWhere(['like', 'can_ho.phap_ly_giao_quan_ly', $this->phap_ly_giao_quan_ly])
            ->andFilterWhere(['like', 'can_ho.don_vi_duoc_giao_quan_ly', $this->don_vi_duoc_giao_quan_ly])
            ->andFilterWhere(['like', 'can_ho.thoi_han_su_dung', $this->thoi_han_su_dung]);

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
                'attribute' => 'chungcu.ma_dinhdanh',
                'label' => 'Mã định danh',
            ],
            [
                'attribute' => 'chungcu.phuongxa.ten',
                'label' => 'Phường xã',
            ],
            [
                'attribute' => 'chungcu.ten_chungcu',
                'label' => 'Tên chung cư',
            ],
            [
                'attribute' => 'chungcu.diachi',
                'label' => 'Địa chỉ chung cư',
            ],
            [
                'attribute' => 'sohieu_can',
                'label' => 'Mã căn',
            ],
            [
                'attribute' => 'tang',
                'label' => 'Tầng',
            ],
            [
                'attribute' => 'khoi',
                'label' => 'Khối',
            ],
            [
                'attribute' => 'dientich',
                'label' => 'Diện tích (m²)',
            ],
            [
                'attribute' => 'sophong_ngu',
                'label' => 'Số phòng ngủ',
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
                'attribute' => 'thoi_han_su_dung',
                'label' => 'Thời hạn sử dụng',
            ],
            [
                'attribute' => 'ngay_bangiao',
                'label' => 'Ngày bàn giao',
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
                'attribute' => 'd_sotien_thu',
                'label' => 'Số tiền thu',
            ],
             [
                'attribute' => 'd_sotien_conlai',
                'label' => 'Số tiền còn lại',
            ],
            [
                'attribute' => 'tinhtrangvatly.ten',
                'label' => 'Tình trạng vật lý',
            ],
            [
                'attribute' => 'trangthai_capgiay',
                'label' => 'Cấp giấy CNQSDĐ',
            ],
            [
                'attribute' => 'trangthai_loai',
                'label' => 'Hình thức hợp đồng',
            ],
            [
                'attribute' => 'duanDacbiet.ten',
                'label' => 'Dự án đặc thù',
            ],
            [
                'attribute' => 'trangthai_dacbiet',
                'label' => 'Trường hợp đặc biệt',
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