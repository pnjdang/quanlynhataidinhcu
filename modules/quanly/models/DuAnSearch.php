<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\DuAn;

/**
 * DuAnSearch represents the model behind the search form about `app\modules\quanly\models\DuAn`.
 */
class DuAnSearch extends DuAn
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trangthai_id', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten', 'ma', 'chudautu', 'diachi', 'tien_do', 'so_qd_phaply', 'ngay_khoicong', 'ngay_hoanthanh', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom', 'geom_geojson', 'diachi_full'], 'safe'],
            [['trong_diem'], 'boolean'],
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
        $query = DuAn::find()->where(['status' => 1]);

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
            'trangthai_id' => $this->trangthai_id,
            'ngay_khoicong' => $this->ngay_khoicong,
            'ngay_hoanthanh' => $this->ngay_hoanthanh,
            'tyle_hoanthanh' => $this->tyle_hoanthanh,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'lat' => $this->lat,
            'long' => $this->long,
        ]);

        $query->andFilterWhere(['ilike', 'ten', mb_strtoupper($this->ten)])
            ->andFilterWhere(['ilike', 'ma', mb_strtoupper($this->ma)])
            ->andFilterWhere(['ilike', 'chudautu', mb_strtoupper($this->chudautu)])
            ->andFilterWhere(['ilike', 'diachi', mb_strtoupper($this->diachi)])
            ->andFilterWhere(['ilike', 'tien_do', mb_strtoupper($this->tien_do)])
            ->andFilterWhere(['ilike', 'so_qd_phaply', mb_strtoupper($this->so_qd_phaply)])
            ->andFilterWhere(['ilike', 'hinhanh', mb_strtoupper($this->hinhanh)])
            ->andFilterWhere(['ilike', 'ghichu', mb_strtoupper($this->ghichu)])
            ->andFilterWhere(['ilike', 'geom', mb_strtoupper($this->geom)])
            ->andFilterWhere(['ilike', 'geom_geojson', mb_strtoupper($this->geom_geojson)])
            ->andFilterWhere(['ilike', 'diachi_full', mb_strtoupper($this->diachi_full)]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'ten',
            'ma',
            'chudautu',
            'phuongxa_id',
            'diachi',
            'soho_anhhuong',
            'nhucau_canho',
            'nhucau_nendat',
            'trong_diem',
            'trangthai_id',
            'tien_do',
            'so_qd_phaply',
            'ngay_khoicong',
            'ngay_hoanthanh',
            'tyle_hoanthanh',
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
            'diachi_full',        
        ];
    }
}
