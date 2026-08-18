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
        $query = DotDangky::find()->where(['dot_dangky.status' => 1]);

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
            'dot_dangky.id' => $this->id,
            'dot_dangky.thoihan' => $this->thoihan,
            'dot_dangky.duan_id' => $this->duan_id,
            'dot_dangky.status' => $this->status,
            'dot_dangky.created_by' => $this->created_by,
            'dot_dangky.created_at' => $this->created_at,
            'dot_dangky.updated_at' => $this->updated_at,
            'dot_dangky.updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['ilike', 'dot_dangky.ten', $this->ten])
            ->andFilterWhere(['ilike', 'dot_dangky.ghichu', $this->ghichu])
            ->andFilterWhere(['>=', 'dot_dangky.nhucau_canho', $this->nhucau_canho])
            ->andFilterWhere(['>=', 'dot_dangky.nhucau_nendat', $this->nhucau_nendat]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            [
                'attribute' => 'ten',
                'label' => 'Tên đợt đăng ký',
            ],
            [
                'attribute' => 'duanDtc.ten',
                'label' => 'Dự án',
            ],
            [
                'attribute' => 'thoihan',
                'label' => 'Thời hạn đăng ký',
            ],
            [
                'attribute' => 'nhucau_canho',
                'label' => 'Nhu cầu căn hộ dự kiến',
            ],
            [
                'attribute' => 'nhucau_nendat',
                'label' => 'Nhu cầu nền đất dự kiến',
            ],
            [
                'attribute' => 'canho_phucvu',
                'label' => 'Số căn hộ phục vụ TĐC',
            ],
            [
                'attribute' => 'nendat_phucvu',
                'label' => 'Số nền đất phục vụ TĐC',
            ],
            [
                'attribute' => 'ghichu',
                'label' => 'Ghi chú',
            ],
        ];
    }
}
