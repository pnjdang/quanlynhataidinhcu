<?php

namespace app\modules\auth\models;

use hcmgis\user\Constant;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * AuthUserSearch represents the model behind the search form about `hcmgis\cms\models\AuthUser`.
 */
class AuthUserSearch extends AuthUser
{

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'status', 'active', 'confirmed'], 'integer'],
            [['username', 'email', 'password', 'auth_key', 'created_at', 'updated_at', 'password_reset_token', 'access_token', 'avatar', 'fullname'], 'safe'],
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

    public function formName()
    {
        return '';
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
        $query = AuthUser::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'status' => Constant::STATUS_ACTIVE,
            'active' => $this->active,
            'confirmed' => $this->confirmed,
            'is_admin' => $this->is_admin,
        ]);

        $query->andFilterWhere(['ilike', 'username', $this->username])
            ->andFilterWhere(['ilike', 'password', $this->password])
            ->andFilterWhere(['ilike', 'auth_key', $this->auth_key])
            ->andFilterWhere(['ilike', 'password_reset_token', $this->password_reset_token])
            ->andFilterWhere(['ilike', 'access_token', $this->access_token])
            ->andFilterWhere(['ilike', 'avatar', $this->avatar])
            ->andFilterWhere(['ilike', 'fullname', $this->fullname])
            ->andFilterWhere(['ilike', 'email', $this->email]);

        return $dataProvider;
    }
}
