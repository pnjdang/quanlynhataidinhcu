<?php

namespace app\modules\auth\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use gitc\version\models\Version;

/**
 * VersionSearch represents the model behind the search form of `gitc\version\models\Version`.
 */
class VersionSearch extends Version
{
    public $keyword;
    public $date_from;
    public $date_to;
    public $status_target; // 'all', 'exists', 'deleted'

    public function rules(): array
    {
        return [
            [['id', 'object_id'], 'integer'],
            [['object_type', 'action', 'username', 'created_at', 'keyword', 'date_from', 'date_to', 'status_target'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search(array $params): ActiveDataProvider
    {
        $query = Version::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 25,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Filtering
        $query->andFilterWhere([
            'id' => $this->id,
            'object_id' => $this->object_id,
            'action' => $this->action,
        ]);

        if (!empty($this->object_type) && $this->object_type !== 'all') {
            $query->andWhere(['object_type' => $this->object_type]);
        }

        $query->andFilterWhere(['ilike', 'username', $this->username]);

        if (!empty($this->date_from)) {
            $query->andWhere(['>=', 'created_at', date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $this->date_from)))]);
        }

        if (!empty($this->date_to)) {
            $query->andWhere(['<=', 'created_at', date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $this->date_to)))]);
        }

        if (!empty($this->keyword)) {
            $kw = trim($this->keyword);
            if (is_numeric($kw)) {
                $query->andWhere([
                    'or',
                    ['object_id' => (int)$kw],
                    ['ilike', 'username', $kw],
                    ['ilike', 'data', $kw],
                ]);
            } else {
                $query->andWhere([
                    'or',
                    ['ilike', 'username', $kw],
                    ['ilike', 'data', $kw],
                    ['ilike', 'object_type', $kw],
                ]);
            }
        }

        return $dataProvider;
    }
}
