<?php

namespace app\modules\commons\models;

use app\modules\Constant;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * SysGlobalSearch represents the model behind the search form of `app\modules\danhmuc\models\SysGlobal`.
 */
class SysGlobalSearch extends SysGlobal
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['type', 'value'], 'safe'],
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
        $query = SysGlobal::find()->orderBy('id');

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

        $query->andFilterWhere(['ilike', 'value', $this->value])
            ->andFilterWhere(['ilike', 'type', $this->type]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'type',
            'value'
        ];
    }
}
