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

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'khu_tdc_id', 'phuongxa_id', 'trangthaisudung_id', 'trangthaiphaply_id', 'status', 'created_by', 'updated_by', 'is_selected'], 'integer'],
            [['diachi', 'soto_bando', 'sothua', 'hientrang', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom', 'geom_geojson', 'diachi_full', 'sohieu_can', 'tang', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_bangiao'], 'safe'],
            [['dientich', 'giatri', 'lat', 'long'], 'number'],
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
        $query = NenDat::find()->where(['status' => 1]);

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
            'khu_tdc_id' => $this->khu_tdc_id,
            'phuongxa_id' => $this->phuongxa_id,
            'dientich' => $this->dientich,
            'trangthaisudung_id' => $this->trangthaisudung_id,
            'trangthaiphaply_id' => $this->trangthaiphaply_id,
            'giatri' => $this->giatri,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'lat' => $this->lat,
            'long' => $this->long,
        ]);

        $query->andFilterWhere(['ilike', 'diachi', mb_strtoupper($this->diachi)])
            ->andFilterWhere(['ilike', 'diachi_full', mb_strtoupper($this->diachi_full)])
            ->andFilterWhere(['ilike', 'soto_bando', mb_strtoupper($this->soto_bando)])
            ->andFilterWhere(['ilike', 'sothua', mb_strtoupper($this->sothua)])
            ->andFilterWhere(['ilike', 'sohieu_can', mb_strtoupper($this->sohieu_can)])
            ->andFilterWhere(['ilike', 'tang', mb_strtoupper($this->tang)])
            ->andFilterWhere(['ilike', 'khoi', mb_strtoupper($this->khoi)])
            ->andFilterWhere(['ilike', 'hientrang', mb_strtoupper($this->hientrang)])
            ->andFilterWhere(['ilike', 'hinhanh', mb_strtoupper($this->hinhanh)])
            ->andFilterWhere(['ilike', 'ghichu', mb_strtoupper($this->ghichu)])
            ->andFilterWhere(['ilike', 'geom', mb_strtoupper($this->geom)])
            ->andFilterWhere(['ilike', 'geom_geojson', mb_strtoupper($this->geom_geojson)]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'khu_tdc_id',
            'diachi',
            'diachi_full',
            'phuongxa.ten',
            'soto_bando',
            'sothua',
            'sohieu_can',
            'tang',
            'khoi',
            'ngay_tiepnhan',
            'ngay_bangiao',
            'dv_bangiao',
            'dientich',
            'hientrang',
            'trangthaisudung.ten',
            'trangthaiphaply.ten',
            'giatri',
            'hinhanh',
            'ghichu',
            'geom',
            'lat',
            'long',
            'geom_geojson',        
        ];
    }
}
