<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\CanHo;

/**
 * CanHoSearch represents the model behind the search form about `app\modules\quanly\models\CanHo`.
 */
class CanHoSearch extends CanHo
{
    public $is_selected;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'is_selected'], 'integer'],
            [['sohieu_can', 'tang', 'bienban_bangiao', 'hinhanh', 'ghichu', 'created_at', 'updated_at','khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dvci', 'quyetdinh'], 'safe'],
            [['dientich', 'giatri', 'dai', 'rong'], 'number'],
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
        $query = CanHo::find()->where(['status' => 1]);
        
        // // Join với bảng danh mục tình trạng vật lý (giả sử tên bảng là dm_tinhtrang_vatly)
        // $query->joinWith(['tinhtrangvatly']); 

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
            'chungcu_id' => $this->chungcu_id,
            'dientich' => $this->dientich,
            'dai' => $this->dai,
            'rong' => $this->rong,
            'sophong_ngu' => $this->sophong_ngu,
            'trangthaisudung_id' => $this->trangthaisudung_id,
            'trangthaiphaply_id' => $this->trangthaiphaply_id,
            'giatri' => $this->giatri,
            'nguoidan_id' => $this->nguoidan_id,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'tinhtrangvatly_id' => $this->tinhtrangvatly_id,
        ]);

        $query->andFilterWhere(['ilike', 'sohieu_can', mb_strtoupper($this->sohieu_can)])
            ->andFilterWhere(['ilike', 'tang', mb_strtoupper($this->tang)])
            ->andFilterWhere(['ilike', 'bienban_bangiao', mb_strtoupper($this->bienban_bangiao)])
            ->andFilterWhere(['ilike', 'hinhanh', mb_strtoupper($this->hinhanh)])
            ->andFilterWhere(['ilike', 'khoi', mb_strtoupper($this->khoi)])
            ->andFilterWhere(['ilike', 'ngay_tiepnhan', mb_strtoupper($this->ngay_tiepnhan)])
            ->andFilterWhere(['ilike', 'ngay_bangiao', mb_strtoupper($this->ngay_bangiao)])
            ->andFilterWhere(['ilike', 'dvci', mb_strtoupper($this->dvci)])
            ->andFilterWhere(['ilike', 'quyetdinh', mb_strtoupper($this->quyetdinh)])
            ->andFilterWhere(['ilike', 'ghichu', mb_strtoupper($this->ghichu)]);
            // Giả sử quan hệ trong model CanHo là getTinhtrangvatly() và bảng danh mục có cột 'ten'
            // ->andFilterWhere(['ilike', 'dm_tinhtrang_vatly.ten', mb_strtoupper($this->tinhtrangvatly_ten)]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'chungcu_id',
            'sohieu_can',
            'tang',
            'dientich',
            'dai',
            'rong',
            'sophong_ngu',
            'trangthaisudung_id',
            'trangthaiphaply_id',
            'bienban_bangiao',
            'giatri',
            'nguoidan_id',
            'khoi', 
            'ngay_tiepnhan', 
            'ngay_bangiao', 
            'dvci', 
            'quyetdinh',
            'hinhanh',
            'ghichu',
            'status',
            'created_by',
            'created_at',
            'updated_at',
            'updated_by',
            'tinhtrangvatly_id',        
        ];
    }
}
