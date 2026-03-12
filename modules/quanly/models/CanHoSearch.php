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

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'tang', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'is_selected'], 'integer'],
            [['sohieu_can', 'bienban_bangiao', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'chungcu_id', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dv_bangiao', 'ma_dinhdanh', 'd_hinhthuc_hd'], 'safe'],
            [['dientich', 'giatri', 'dientich_from', 'dientich_to', 'dai', 'rong', 'd_giatri_hd', 'd_sotien_thu', 'd_sotien_conlai'], 'number'],
            [['d_bangiao', 'trangthai_tn'], 'boolean'],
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
            'can_ho.giatri' => $this->giatri,
            'can_ho.nguoidan_id' => $this->nguoidan_id,
            'can_ho.created_by' => $this->created_by,
            'can_ho.created_at' => $this->created_at,
            'can_ho.updated_at' => $this->updated_at,
            'can_ho.updated_by' => $this->updated_by,
            'can_ho.tinhtrangvatly_id' => $this->tinhtrangvatly_id,
            'can_ho.dai' => $this->dai,
            'can_ho.rong' => $this->rong,
            'can_ho.ngay_tiepnhan' => $this->ngay_tiepnhan,
            'can_ho.ngay_bangiao' => $this->ngay_bangiao,
            'can_ho.d_giatri_hd' => $this->d_giatri_hd,
            'can_ho.d_sotien_thu' => $this->d_sotien_thu,
            'can_ho.d_sotien_conlai' => $this->d_sotien_conlai,
            'can_ho.d_bangiao' => $this->d_bangiao,
            'can_ho.trangthai_tn' => $this->trangthai_tn,
        ]);

        $query->andFilterWhere(['like', 'can_ho.sohieu_can', $this->sohieu_can])
            ->andFilterWhere(['like', 'can_ho.bienban_bangiao', $this->bienban_bangiao])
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
            ->andFilterWhere(['like', 'can_ho.d_hinhthuc_hd', $this->d_hinhthuc_hd]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'chungcu.ten_chungcu',
            'sohieu_can',
            'tang',
            'dientich',
            'sophong_ngu',
            'trangthaisudung.ten',
            'trangthaiphaply.ten',
            'bienban_bangiao',
            'giatri',
            'nguoidan_id',
            'hinhanh',
            'ghichu',
            'status',
            'created_by',
            'created_at',
            'updated_at',
            'updated_by',
            'tinhtrangvatly.ten',
            'khoi',
            'ngay_tiepnhan',
            'ngay_bangiao',
            'dv_quanly',
            'quyetdinh',
            'dai',
            'rong',
            'trangthai_tn',
        ];
    }
}