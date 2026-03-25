<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\KhuTdc;

/**
 * KhuTdcSearch represents the model behind the search form about `app\modules\quanly\models\KhuTdc`.
 */
class KhuTdcSearch extends KhuTdc
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten_khu', 'diachi', 'donvi_quanly', 'tienich', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom_geojson', 'diachi_full', 'quan_cu', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'ma_dinhdanh'], 'safe'],
            [['lat', 'long', 'botri', 'sl_trong', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd', 'von_hinhthanh', 'tamung_boithuong', 'tamung_tp', 'dautu_ngansach', 'vonvay_tp', 'dat_hoandoi', 'von_khac'], 'number'],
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
        $query = KhuTdc::find()->where(['status' => 1]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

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
            'von_hinhthanh' => $this->von_hinhthanh,
            'tamung_boithuong' => $this->tamung_boithuong,
            'tamung_tp' => $this->tamung_tp,
            'dautu_ngansach' => $this->dautu_ngansach,
            'vonvay_tp' => $this->vonvay_tp,
            'dat_hoandoi' => $this->dat_hoandoi,
            'von_khac' => $this->von_khac,
        ]);

        $query->andFilterWhere(['ilike', 'ten_khu', mb_strtoupper($this->ten_khu)])
            ->andFilterWhere(['ilike', 'diachi', mb_strtoupper($this->diachi)])
            ->andFilterWhere(['ilike', 'donvi_quanly', mb_strtoupper($this->donvi_quanly)])
            ->andFilterWhere(['ilike', 'tienich', mb_strtoupper($this->tienich)])
            ->andFilterWhere(['ilike', 'hinhanh', mb_strtoupper($this->hinhanh)])
            ->andFilterWhere(['ilike', 'ghichu', mb_strtoupper($this->ghichu)])
            ->andFilterWhere(['ilike', 'geom_geojson', mb_strtoupper($this->geom_geojson)])
            ->andFilterWhere(['ilike', 'diachi_full', mb_strtoupper($this->diachi_full)])
            ->andFilterWhere(['ilike', 'quan_cu', mb_strtoupper($this->quan_cu)])
            ->andFilterWhere(['ilike', 'geom', mb_strtoupper($this->geom)])
            ->andFilterWhere(['ilike', 'block', mb_strtoupper($this->block)])
            ->andFilterWhere(['ilike', 'so_nha', mb_strtoupper($this->so_nha)])
            ->andFilterWhere(['ilike', 'ten_duong', mb_strtoupper($this->ten_duong)])
            ->andFilterWhere(['ilike', 'ten_px_cu', mb_strtoupper($this->ten_px_cu)])
            ->andFilterWhere(['ilike', 'ten_qh_cu', mb_strtoupper($this->ten_qh_cu)])
            ->andFilterWhere(['ilike', 'ten_tp_cu', mb_strtoupper($this->ten_tp_cu)])
            ->andFilterWhere(['ilike', 'ma_dinhdanh', mb_strtoupper($this->ma_dinhdanh)]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'ten_khu',
            'diachi',
            'phuongxa_id',
            'duan_id',
            'donvi_quanly',
            'tongso_can',
            'sotang',
            'nam_bangiao',
            'tienich',
            'hinhanh',
            'ghichu',
            'status',
            'created_by',
            'created_at',
            'updated_at',
            'updated_by',
            'lat',
            'long',
            'geom_geojson',
            'diachi_full',
            'quan_cu',
            'geom',
            'block',
            'so_nha',
            'ten_duong',
            'ten_px_cu',
            'ten_qh_cu',
            'ten_tp_cu',
            'botri',
            'sl_trong',
            'ma_dinhdanh',
            'tong_qm',
            'tong_tdc',
            'sl_qd',
            'sl_chua_qd',
            'von_hinhthanh',
            'tamung_boithuong',
            'tamung_tp',
            'dautu_ngansach',
            'vonvay_tp',
            'dat_hoandoi',
            'von_khac',        
        ];
    }
}
