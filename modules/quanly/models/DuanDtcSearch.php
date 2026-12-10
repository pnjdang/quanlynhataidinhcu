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
    public $soho_anhhuong_from;
    public $soho_anhhuong_to;
    public $nhucau_canho_from;
    public $nhucau_canho_to;
    public $nhucau_nendat_from;
    public $nhucau_nendat_to;
    public $tyle_hoanthanh_from;
    public $tyle_hoanthanh_to;
    public $ngay_khoicong_from;
    public $ngay_khoicong_to;
    public $ngay_hoanthanh_from;
    public $ngay_hoanthanh_to;
    public $co_dot_dk;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'tyle_hoanthanh', 'trangthai_id', 'status', 'created_by', 'updated_by',
              'soho_anhhuong_from', 'soho_anhhuong_to', 'nhucau_canho_from', 'nhucau_canho_to',
              'nhucau_nendat_from', 'nhucau_nendat_to', 'tyle_hoanthanh_from', 'tyle_hoanthanh_to'], 'integer'],
            [['ten', 'ma', 'chudautu', 'diachi', 'tien_do', 'so_qd_phaply', 'ngay_khoicong', 'ngay_hoanthanh',
              'ngay_khoicong_from', 'ngay_khoicong_to', 'ngay_hoanthanh_from', 'ngay_hoanthanh_to',
              'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom_geojson', 'diachi_full', 'diadiem_phanbo',
              'geom', 'phuongxa_ids', 'nguonvon_dautu', 'trong_diem', 'theotuyen', 'truonghop_dacbiet', 'co_dot_dk'], 'safe'],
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
            return $dataProvider;
        }

        $query->andFilterWhere([
            'duan_dtc.id' => $this->id,
            'duan_dtc.soho_anhhuong' => $this->soho_anhhuong,
            'duan_dtc.nhucau_canho' => $this->nhucau_canho,
            'duan_dtc.nhucau_nendat' => $this->nhucau_nendat,
            'duan_dtc.trangthai_id' => $this->trangthai_id,
            'duan_dtc.ngay_khoicong' => $this->ngay_khoicong,
            'duan_dtc.ngay_hoanthanh' => $this->ngay_hoanthanh,
            'duan_dtc.tyle_hoanthanh' => $this->tyle_hoanthanh,
            'duan_dtc.created_by' => $this->created_by,
            'duan_dtc.created_at' => $this->created_at,
            'duan_dtc.updated_at' => $this->updated_at,
            'duan_dtc.updated_by' => $this->updated_by,
            'duan_dtc.lat' => $this->lat,
            'duan_dtc.long' => $this->long,
        ]);

        foreach (['trong_diem', 'theotuyen', 'truonghop_dacbiet'] as $boolCol) {
            if ($this->$boolCol !== null && $this->$boolCol !== '') {
                $isTrue = ($this->$boolCol === true || $this->$boolCol === '1' || $this->$boolCol == 1);
                if ($isTrue) {
                    $query->andWhere(['duan_dtc.' . $boolCol => true]);
                } else {
                    $query->andWhere(['or', ['duan_dtc.' . $boolCol => false], ['is', 'duan_dtc.' . $boolCol, null]]);
                }
            }
        }

        // Lọc khoảng số lượng / tỷ lệ
        $query->andFilterWhere(['>=', 'duan_dtc.soho_anhhuong', $this->soho_anhhuong_from])
            ->andFilterWhere(['<=', 'duan_dtc.soho_anhhuong', $this->soho_anhhuong_to])
            ->andFilterWhere(['>=', 'duan_dtc.nhucau_canho', $this->nhucau_canho_from])
            ->andFilterWhere(['<=', 'duan_dtc.nhucau_canho', $this->nhucau_canho_to])
            ->andFilterWhere(['>=', 'duan_dtc.nhucau_nendat', $this->nhucau_nendat_from])
            ->andFilterWhere(['<=', 'duan_dtc.nhucau_nendat', $this->nhucau_nendat_to])
            ->andFilterWhere(['>=', 'duan_dtc.tyle_hoanthanh', $this->tyle_hoanthanh_from])
            ->andFilterWhere(['<=', 'duan_dtc.tyle_hoanthanh', $this->tyle_hoanthanh_to])
            ->andFilterWhere(['>=', 'duan_dtc.ngay_khoicong', $this->ngay_khoicong_from])
            ->andFilterWhere(['<=', 'duan_dtc.ngay_khoicong', $this->ngay_khoicong_to])
            ->andFilterWhere(['>=', 'duan_dtc.ngay_hoanthanh', $this->ngay_hoanthanh_from])
            ->andFilterWhere(['<=', 'duan_dtc.ngay_hoanthanh', $this->ngay_hoanthanh_to]);

        if ($this->co_dot_dk === '1' || $this->co_dot_dk === 1) {
            $query->andWhere(['exists', (new \yii\db\Query())->from('dot_dangky')->where('dot_dangky.duan_id = duan_dtc.id AND dot_dangky.status = 1')]);
        } elseif ($this->co_dot_dk === '0' || $this->co_dot_dk === 0) {
            $query->andWhere(['not exists', (new \yii\db\Query())->from('dot_dangky')->where('dot_dangky.duan_id = duan_dtc.id AND dot_dangky.status = 1')]);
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

        $query->andFilterWhere(['ilike', 'duan_dtc.ten', $this->ten])
            ->andFilterWhere(['ilike', 'duan_dtc.ma', $this->ma])
            ->andFilterWhere(['ilike', 'duan_dtc.chudautu', $this->chudautu])
            ->andFilterWhere(['ilike', 'duan_dtc.diachi', $this->diachi])
            ->andFilterWhere(['ilike', 'duan_dtc.diadiem_phanbo', $this->diadiem_phanbo])
            ->andFilterWhere(['ilike', 'duan_dtc.nguonvon_dautu', $this->nguonvon_dautu])
            ->andFilterWhere(['ilike', 'duan_dtc.tien_do', $this->tien_do])
            ->andFilterWhere(['ilike', 'duan_dtc.so_qd_phaply', $this->so_qd_phaply])
            ->andFilterWhere(['ilike', 'duan_dtc.hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'duan_dtc.ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'duan_dtc.geom_geojson', $this->geom_geojson])
            ->andFilterWhere(['ilike', 'duan_dtc.diachi_full', $this->diachi_full])
            ->andFilterWhere(['ilike', 'duan_dtc.geom', $this->geom]);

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
