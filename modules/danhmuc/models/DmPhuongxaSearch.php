<?php

namespace app\modules\danhmuc\models;

use app\modules\Constant;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * DmPhuongxaSearch represents the model behind the search form of `app\modules\danhmuc\models\DmPhuongxa`.
 */
class DmPhuongxaSearch extends DmPhuongxa
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['ten_phuong', 'ma_phuong'], 'safe'],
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
        $query = DmPhuongxa::find()->orderBy('id');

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

        $query->andFilterWhere(['ilike', 'ma_phuong', $this->ma_phuong])
            ->andFilterWhere(['ilike', 'ten_phuong', $this->ten_phuong]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'ma_phuong',
            'ten_phuong',
            'quan.ten_quan',
        ];
    }
}
