<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\DuanDtc;

/**
 * DuanDtcSearch represents the model behind the search form about `app\modules\quanly\models\DuanDtc`.
 */
class DuanDtcSearch extends DuanDtc
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten', 'ma', 'chudautu', 'diachi', 'tien_do', 'so_qd_phaply', 'ngay_khoicong', 'ngay_hoanthanh', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom_geojson', 'diachi_full', 'diadiem_phanbo', 'geom'], 'safe'],
            [['trong_diem','theotuyen'], 'boolean'],
            [['lat', 'long','nguonvon_dautu'], 'number'],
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
        $query = DuanDtc::find()->where(['duan_dtc.status' => 1]);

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
            'soho_anhhuong' => $this->soho_anhhuong,
            'nhucau_canho' => $this->nhucau_canho,
            'nhucau_nendat' => $this->nhucau_nendat,
            'trong_diem' => $this->trong_diem,
            'theotuyen' => $this->theotuyen,
            'ngay_khoicong' => $this->ngay_khoicong,
            'ngay_hoanthanh' => $this->ngay_hoanthanh,
            'tyle_hoanthanh' => $this->tyle_hoanthanh,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'lat' => $this->lat,
            'long' => $this->long,
            'nguonvon_dautu' => $this->nguonvon_dautu,
        ]);

        $query->andFilterWhere(['ilike', 'ten', mb_strtoupper($this->ten)])
            ->andFilterWhere(['ilike', 'ma', mb_strtoupper($this->ma)])
            ->andFilterWhere(['ilike', 'chudautu', mb_strtoupper($this->chudautu)])
            ->andFilterWhere(['ilike', 'diachi', mb_strtoupper($this->diachi)])
            ->andFilterWhere(['ilike', 'diadiem_phanbo', mb_strtoupper($this->diadiem_phanbo)])
            ->andFilterWhere(['ilike', 'tien_do', mb_strtoupper($this->tien_do)])
            ->andFilterWhere(['ilike', 'so_qd_phaply', mb_strtoupper($this->so_qd_phaply)])
            ->andFilterWhere(['ilike', 'hinhanh', mb_strtoupper($this->hinhanh)])
            ->andFilterWhere(['ilike', 'ghichu', mb_strtoupper($this->ghichu)])
            ->andFilterWhere(['ilike', 'geom_geojson', mb_strtoupper($this->geom_geojson)])
            ->andFilterWhere(['ilike', 'diachi_full', mb_strtoupper($this->diachi_full)])
            ->andFilterWhere(['ilike', 'geom', mb_strtoupper($this->geom)]);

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
                'attribute' => 'ten',
                'label' => 'Tên dự án',
            ],
            'ma',
            'theotuyen',
            'chudautu',
            [
                
                'value' => function($model) {
                    return implode(', ', \yii\helpers\ArrayHelper::getColumn($model->phuongxas, 'ten'));
                },
                'label' => 'Phường xã',
            ],
            'diachi',
            'diadiem_phanbo',
            'nguonvon_dautu',
            'tien_do',
            'soho_anhhuong',
            'ngay_khoicong',
            'ngay_hoanthanh',
            'lat',
            'long',
            'ghichu',


            
            
            'so_qd_phaply',
            
            'tyle_hoanthanh',
            'hinhanh',
            'status',
            'created_by',
            'created_at',
            'updated_at',
            'updated_by',
            
            
            
            'geom_geojson',
            'diachi_full',
            'geom',        
        ];
    }
}
