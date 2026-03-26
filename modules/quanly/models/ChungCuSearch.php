<?php

namespace app\modules\quanly\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\ChungCu;

/**
 * ChungCuSearch represents the model behind the search form of `app\modules\quanly\models\ChungCu`.
 */
class ChungCuSearch extends ChungCu
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by', 'nguonvon_id'], 'integer'],
            [['ten_chungcu', 'diachi', 'donvi_quanly', 'tienich', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom_geojson', 'diachi_full', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'ma_dinhdanh'], 'safe'],
            [['lat', 'long', 'botri', 'sl_trong', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd'], 'number'],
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
        $query = ChungCu::find()->where(['status' => 1]);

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
            'id' => $this->id,
            'phuongxa_id' => $this->phuongxa_id,
            'duan_id' => $this->duan_id,
            'tongso_can' => $this->tongso_can,
            'sotang' => $this->sotang,
            'nam_bangiao' => $this->nam_bangiao,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'lat' => $this->lat,
            'long' => $this->long,
            'botri' => $this->botri,
            'sl_trong' => $this->sl_trong,
            'tong_qm' => $this->tong_qm,
            'tong_tdc' => $this->tong_tdc,
            'sl_qd' => $this->sl_qd,
            'sl_chua_qd' => $this->sl_chua_qd,
            'nguonvon_id' => $this->nguonvon_id,
        ]);

        $query->andFilterWhere(['ilike', 'ten_chungcu', $this->ten_chungcu])
            ->andFilterWhere(['ilike', 'diachi', $this->diachi])
            ->andFilterWhere(['ilike', 'donvi_quanly', $this->donvi_quanly])
            ->andFilterWhere(['ilike', 'tienich', $this->tienich])
            ->andFilterWhere(['ilike', 'hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'geom_geojson', $this->geom_geojson])
            ->andFilterWhere(['ilike', 'diachi_full', $this->diachi_full])
            ->andFilterWhere(['ilike', 'geom', $this->geom])
            ->andFilterWhere(['ilike', 'block', $this->block])
            ->andFilterWhere(['ilike', 'so_nha', $this->so_nha])
            ->andFilterWhere(['ilike', 'ten_duong', $this->ten_duong])
            ->andFilterWhere(['ilike', 'ten_px_cu', $this->ten_px_cu])
            ->andFilterWhere(['ilike', 'ten_qh_cu', $this->ten_qh_cu])
            ->andFilterWhere(['ilike', 'ten_tp_cu', $this->ten_tp_cu])
            ->andFilterWhere(['ilike', 'ma_dinhdanh', $this->ma_dinhdanh]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            ['class' => 'kartik\grid\SerialColumn'],
            'id',
            'ten_chungcu',
            'diachi',
            'phuongxa.ten',
            'duan.ten',
            'donvi_quanly',
            'tongso_can',
            'sotang',
            'nam_bangiao',
            'tienich',
            'ghichu',
            'lat',
            'long',
            'block',
            'so_nha',
            'ten_duong',
            'botri',
            'sl_trong',
            'ma_dinhdanh',
            'nguonvon.ten',
        ];
    }
}