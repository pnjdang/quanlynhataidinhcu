<?php

namespace app\modules\danhmuc\models;

use app\modules\Constant;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ImportHistorySearch represents the model behind the search form of `app\modules\danhmuc\models\ImportHistory`.
 */
class ImportHistorySearch extends ImportHistory
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['url', 'temp_id', 'error_log', 'error_file'], 'string'],
            [['trang_thai'], 'safe'],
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
        $query = ImportHistory::find()->orderBy('id');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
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
            'table' => $this->table,
        ]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'table',
            'temp_id',
            'url',
            'trang_thai',
            'error_log',
            'error_file',
            'record',
        ];
    }
}
