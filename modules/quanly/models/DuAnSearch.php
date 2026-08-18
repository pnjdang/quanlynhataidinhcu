<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\DuAn;

/**
 * DuAnSearch represents the model behind the search form about `app\modules\quanly\models\DuAn`.
 */
class DuAnSearch extends DuAn
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id', 'soho_anhhuong', 'nhucau_canho', 'nhucau_nendat', 'trangthai_id', 'tyle_hoanthanh', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten', 'ma', 'chudautu', 'diachi', 'tien_do', 'so_qd_phaply', 'ngay_khoicong', 'ngay_hoanthanh', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom', 'geom_geojson', 'diachi_full'], 'safe'],
            [['trong_diem'], 'boolean'],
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
        $query = DuAn::find()->where(['status' => 1]);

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
            'phuongxa_id' => $this->phuongxa_id,
            'soho_anhhuong' => $this->soho_anhhuong,
            'nhucau_canho' => $this->nhucau_canho,
            'nhucau_nendat' => $this->nhucau_nendat,
            'trong_diem' => $this->trong_diem,
            'trangthai_id' => $this->trangthai_id,
            'ngay_khoicong' => $this->ngay_khoicong,
            'ngay_hoanthanh' => $this->ngay_hoanthanh,
            'tyle_hoanthanh' => $this->tyle_hoanthanh,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'lat' => $this->lat,
            'long' => $this->long,
        ]);

        $query->andFilterWhere(['ilike', 'ten', $this->ten])
            ->andFilterWhere(['ilike', 'ma', $this->ma])
            ->andFilterWhere(['ilike', 'chudautu', $this->chudautu])
            ->andFilterWhere(['ilike', 'diachi', $this->diachi])
            ->andFilterWhere(['ilike', 'tien_do', $this->tien_do])
            ->andFilterWhere(['ilike', 'so_qd_phaply', $this->so_qd_phaply])
            ->andFilterWhere(['ilike', 'hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'diachi_full', $this->diachi_full]);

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
                'label' => 'Tên dự án TĐC',
            ],
            [
                'attribute' => 'chudautu',
                'label' => 'Chủ đầu tư',
            ],
            [
                'attribute' => 'phuongxa.ten',
                'label' => 'Phường/Xã',
            ],
            [
                'attribute' => 'so_nha',
                'label' => 'Số nhà',
            ],
            [
                'attribute' => 'ten_duong',
                'label' => 'Tên đường',
            ],
            [
                'attribute' => 'diachi',
                'label' => 'Địa chỉ dự án',
            ],
            [
                'attribute' => 'diachi_full',
                'label' => 'Địa chỉ đầy đủ',
            ],
            [
                'attribute' => 'ten_cc_tdc',
                'label' => 'Tên chung cư TĐC',
            ],
            [
                'attribute' => 'block',
                'label' => 'Block/Lô/Khối',
            ],
            [
                'attribute' => 'ten_px_cu',
                'label' => 'Tên phường/xã cũ',
            ],
            [
                'attribute' => 'ten_qh_cu',
                'label' => 'Tên quận/huyện cũ',
            ],
            [
                'attribute' => 'ten_tp_cu',
                'label' => 'Tên thành phố cũ',
            ],
            [
                'attribute' => 'loai',
                'label' => 'Loại (Căn hộ/Nền đất)',
            ],
            [
                'attribute' => 'soho_anhhuong',
                'label' => 'Tổng số hộ dân bị giải tỏa',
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
                'attribute' => 'trangthai.ten',
                'label' => 'Trạng thái tổng thể',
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
                'attribute' => 'tong',
                'label' => 'Tổng căn hộ/nền đất',
            ],
            [
                'attribute' => 'botri',
                'label' => 'Số đã bố trí',
            ],
            [
                'attribute' => 'sl_trong',
                'label' => 'Số lượng còn trống',
            ],
            [
                'attribute' => 'tong_qm_canho',
                'label' => 'Tổng quy mô căn hộ',
            ],
            [
                'attribute' => 'tong_qm_nendat',
                'label' => 'Tổng quy mô nền đất',
            ],
            [
                'attribute' => 'tong_sl_canho',
                'label' => 'Tổng số căn hộ phục vụ TĐC',
            ],
            [
                'attribute' => 'tong_sl_nendat',
                'label' => 'Tổng số nền đất phục vụ TĐC',
            ],
            [
                'attribute' => 'sl_canho_trong',
                'label' => 'Số căn hộ TĐC còn trống',
            ],
            [
                'attribute' => 'sl_nendat_trong',
                'label' => 'Số nền đất TĐC còn trống',
            ],
            [
                'attribute' => 'sl_canho_qd',
                'label' => 'Số căn hộ đã ban hành QĐ bố trí',
            ],
            [
                'attribute' => 'sl_nendat_qd',
                'label' => 'Số nền đất đã ban hành QĐ bố trí',
            ],
            [
                'attribute' => 'sl_canho_chua_qd',
                'label' => 'Số căn hộ chưa ban hành QĐ bố trí',
            ],
            [
                'attribute' => 'sl_nendat_chua_qd',
                'label' => 'Số nền đất chưa ban hành QĐ bố trí',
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
