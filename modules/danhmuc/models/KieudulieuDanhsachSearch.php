<?php

namespace app\modules\danhmuc\models;

use app\modules\Constant;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * KieudulieuDanhsachSearch represents the model behind the search form of `app\modules\danhmuc\models\KieudulieuDanhsach`.
 */
class KieudulieuDanhsachSearch extends KieudulieuDanhsach
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['ten_kieu', 'mo_ta'], 'string'],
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
        $query = KieudulieuDanhsach::find()->orderBy('id');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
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
            'status' => Constant::STATUS_ACTIVE,
        ]);

        $query->andFilterWhere(['ilike', 'ten_kieu', $this->ten_kieu])
        ->andFilterWhere(['ilike', 'mo_ta', $this->mo_ta]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'ten_kieu',
            'gia_tri',
            'mo_ta',
            'flg_public',
            'flg_select_all',
        ];
    }
}
