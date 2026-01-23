<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\ChungCu;

/**
 * ChungCuSearch represents the model behind the search form about `app\modules\quanly\models\ChungCu`.
 */
class ChungCuSearch extends ChungCu
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten_chungcu', 'diachi', 'donvi_quanly', 'tienich', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom', 'geom_geojson', 'diachi_full'], 'safe'],
            [['lat', 'long'], 'number'],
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
        $query = ChungCu::find()->where(['status' => 1]);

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
            'status' => $this->status,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'lat' => $this->lat,
            'long' => $this->long,
        ]);

        $query->andFilterWhere(['ilike', 'ten_chungcu', mb_strtoupper($this->ten_chungcu)])
            ->andFilterWhere(['ilike', 'diachi', mb_strtoupper($this->diachi)])
            ->andFilterWhere(['ilike', 'diachi_full', mb_strtoupper($this->diachi_full)])
            ->andFilterWhere(['ilike', 'donvi_quanly', mb_strtoupper($this->donvi_quanly)])
            ->andFilterWhere(['ilike', 'tienich', mb_strtoupper($this->tienich)])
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
            'ten_chungcu',
            'diachi',
            'diachi_full',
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
            'geom',
            'lat',
            'long',
            'geom_geojson',        
        ];
    }
}
