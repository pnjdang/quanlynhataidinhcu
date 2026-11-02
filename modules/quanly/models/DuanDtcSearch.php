<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\DuanDtc;

/**
 * DuanDtcSearch represents the model behind the search form about `app\modules\quanly\models\DuanDtc`.
 */
class DuanDtcSearch extends DuanDtc
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten', 'ma', 'chudautu', 'diachi', 'tien_do', 'so_qd_phaply', 'ngay_khoicong', 'ngay_hoanthanh', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom_geojson', 'diachi_full', 'diadiem_phanbo', 'geom', 'phuongxa_ids', 'nguonvon_dautu'], 'safe'],
            [['trong_diem','theotuyen', 'truonghop_dacbiet'], 'boolean'],
            [['lat', 'long'], 'number'],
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
        $query = DuanDtc::find()->where(['duan_dtc.status' => 1]);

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
            'soho_anhhuong' => $this->soho_anhhuong,
            'nhucau_canho' => $this->nhucau_canho,
            'nhucau_nendat' => $this->nhucau_nendat,
            'trong_diem' => $this->trong_diem,
            'theotuyen' => $this->theotuyen,
            'ngay_khoicong' => $this->ngay_khoicong,
            'ngay_hoanthanh' => $this->ngay_hoanthanh,
            'tyle_hoanthanh' => $this->tyle_hoanthanh,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'lat' => $this->lat,
            'long' => $this->long,
        ]);

        if ($this->truonghop_dacbiet !== null && $this->truonghop_dacbiet !== '') {
            $isSpecial = ($this->truonghop_dacbiet === true || $this->truonghop_dacbiet === '1' || $this->truonghop_dacbiet == 1);
            if ($isSpecial) {
                $query->andWhere(['duan_dtc.truonghop_dacbiet' => true]);
            } else {
                $query->andWhere(['or', 
                    ['duan_dtc.truonghop_dacbiet' => false], 
                    ['is', 'duan_dtc.truonghop_dacbiet', null]
                ]);
            }
        }

        $pxIds = is_array($this->phuongxa_ids) ? array_filter($this->phuongxa_ids) : $this->phuongxa_ids;
        if (!empty($pxIds)) {
            $query->andWhere([
                'duan_dtc.id' => (new \yii\db\Query())
                    ->select('duan_id')
                    ->from('duantdc_px')
                    ->where(['phuongxa_id' => $pxIds])
            ]);
        }

        $query->andFilterWhere(['ilike', 'ten', $this->ten])
            ->andFilterWhere(['ilike', 'ma', $this->ma])
            ->andFilterWhere(['ilike', 'chudautu', $this->chudautu])
            ->andFilterWhere(['ilike', 'diachi', $this->diachi])
            ->andFilterWhere(['ilike', 'diadiem_phanbo', $this->diadiem_phanbo])
            ->andFilterWhere(['ilike', 'nguonvon_dautu', $this->nguonvon_dautu])
            ->andFilterWhere(['ilike', 'tien_do', $this->tien_do])
            ->andFilterWhere(['ilike', 'so_qd_phaply', $this->so_qd_phaply])
            ->andFilterWhere(['ilike', 'hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'geom_geojson', $this->geom_geojson])
            ->andFilterWhere(['ilike', 'diachi_full', $this->diachi_full])
            ->andFilterWhere(['ilike', 'geom', $this->geom]);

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
                'attribute' => 'ma',
                'label' => 'Mã dự án',
            ],
            [
                'attribute' => 'ten',
                'label' => 'Tên dự án có nhu cầu TĐC',
            ],
            [
                'attribute' => 'chudautu',
                'label' => 'Chủ đầu tư',
            ],
            [
                'attribute' => 'phuongxa',
                'label' => 'Phường/Xã',
                'value' => function($model) {
                    return implode(', ', \yii\helpers\ArrayHelper::getColumn($model->phuongxas, 'ten'));
                },
            ],
            [
                'attribute' => 'diachi',
                'label' => 'Địa chỉ dự án',
            ],
            [
                'attribute' => 'diadiem_phanbo',
                'label' => 'Địa điểm phân bổ',
            ],
            [
                'attribute' => 'soho_anhhuong',
                'label' => 'Tổng số trường hợp bị ảnh hưởng',
            ],
            [
                'attribute' => 'nhucau_canho',
                'label' => 'Số căn hộ TĐC dự kiến cần',
            ],
            [
                'attribute' => 'nhucau_nendat',
                'label' => 'Số nền đất TĐC dự kiến cần',
            ],
            [
                'attribute' => 'trong_diem',
                'label' => 'Dự án trọng điểm/cấp bách',
                'value' => function($model) {
                    return $model->trong_diem ? 'Có' : 'Không';
                }
            ],
            [
                'attribute' => 'theotuyen',
                'label' => 'Dự án theo tuyến',
                'value' => function($model) {
                    return $model->theotuyen ? 'Có' : 'Không';
                }
            ],
            [
                'attribute' => 'truonghop_dacbiet',
                'label' => 'Trường hợp đặc biệt',
                'value' => function($model) {
                    return $model->truonghop_dacbiet ? 'Có' : 'Không';
                }
            ],
            [
                'attribute' => 'nguonvon_dautu',
                'label' => 'Nguồn vốn đầu tư',
            ],
            [
                'attribute' => 'so_qd_phaply',
                'label' => 'Số QĐ phê duyệt dự án',
            ],
            [
                'attribute' => 'ngay_khoicong',
                'label' => 'Ngày khởi công',
            ],
            [
                'attribute' => 'ngay_hoanthanh',
                'label' => 'Ngày dự kiến hoàn thành',
            ],
            [
                'attribute' => 'tyle_hoanthanh',
                'label' => '% tiến độ',
                'value' => function($model) {
                    return $model->tyle_hoanthanh !== null ? $model->tyle_hoanthanh . '%' : '';
                }
            ],
            [
                'attribute' => 'tien_do',
                'label' => 'Mô tả tiến độ',
            ],
            [
                'attribute' => 'tiendos',
                'label' => 'Tiến độ dự án',
                'value' => function($model) {
                    return implode(', ', \yii\helpers\ArrayHelper::getColumn($model->tiendos, 'ten'));
                }
            ],
            [
                'attribute' => 'lat',
                'label' => 'Vĩ độ (Lat)',
            ],
            [
                'attribute' => 'long',
                'label' => 'Kinh độ (Long)',
            ],
            [
                'attribute' => 'ghichu',
                'label' => 'Ghi chú',
            ],
        ];
    }
}
