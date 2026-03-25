<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\DotDangky;

/**
 * DotDangkySearch represents the model behind the search form about `app\modules\quanly\models\DotDangky`.
 */
class DotDangkySearch extends DotDangky
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'duan_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten', 'thoihan', 'ghichu', 'created_at', 'updated_at'], 'safe'],
            [['nhucau_canho', 'nhucau_nendat'], 'number'],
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
        $query = DotDangky::find()->where(['status' => 1]);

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
            'thoihan' => $this->thoihan,
            'duan_id' => $this->duan_id,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['ilike', 'ten', mb_strtoupper($this->ten)])
            ->andFilterWhere(['ilike', 'ghichu', mb_strtoupper($this->ghichu)])
            ->andFilterWhere(['>=', 'nhucau_canho', $this->nhucau_canho])
            ->andFilterWhere(['>=', 'nhucau_nendat', $this->nhucau_nendat]);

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
            'thoihan',
            'duan_id',
            'ghichu',
            'status',
            'created_by',
            'created_at',
            'updated_at',
            'updated_by',
            'nhucau_canho',
            'nhucau_nendat',
        ];
    }
}
