<?php

namespace app\modules\danhmuc\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\danhmuc\models\DmHinhthucbotri;

/**
 * DmHinhthucbotriSearch represents the model behind the search form about `app\modules\danhmuc\models\DmHinhthucbotri`.
 */
class DmHinhthucbotriSearch extends DmHinhthucbotri
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten', 'ghi_chu', 'created_at', 'updated_at'], 'safe'],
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
        $query = DmHinhthucbotri::find()->where(['status' => 1]);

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
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['ilike', 'ten', mb_strtoupper($this->ten)])
            ->andFilterWhere(['ilike', 'ghi_chu', mb_strtoupper($this->ghi_chu)]);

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
            'ghi_chu',
            'status',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at',        
        ];
    }
}
