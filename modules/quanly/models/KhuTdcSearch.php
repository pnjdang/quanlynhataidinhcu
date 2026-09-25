<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\KhuTdc;

/**
 * KhuTdcSearch represents the model behind the search form about `app\modules\quanly\models\KhuTdc`.
 */
class KhuTdcSearch extends KhuTdc
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id','nguonvon_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ten_khu', 'diachi', 'donvi_quanly', 'tienich', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom_geojson', 'diachi_full', 'quan_cu', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'ma_dinhdanh'], 'safe'],
            [['lat', 'long', 'botri', 'sl_trong', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd'], 'number'],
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
        $query = KhuTdc::find()->where(['status' => 1]);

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
            'duan_id' => $this->duan_id,
            'nguonvon_id' => $this->nguonvon_id,
            'tongso_can' => $this->tongso_can,
            'sotang' => $this->sotang,
            'nam_bangiao' => $this->nam_bangiao,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'lat' => $this->lat,
            'long' => $this->long,
            'botri' => $this->botri,
            'sl_trong' => $this->sl_trong,
            'tong_qm' => $this->tong_qm,
            'tong_tdc' => $this->tong_tdc,
            'sl_qd' => $this->sl_qd,
            'sl_chua_qd' => $this->sl_chua_qd,
        ]);

        $query->andFilterWhere(['ilike', 'ten_khu', $this->ten_khu])
            ->andFilterWhere(['ilike', 'diachi', $this->diachi])
            ->andFilterWhere(['ilike', 'donvi_quanly', $this->donvi_quanly])
            ->andFilterWhere(['ilike', 'tienich', $this->tienich])
            ->andFilterWhere(['ilike', 'hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'geom_geojson', $this->geom_geojson])
            ->andFilterWhere(['ilike', 'diachi_full', $this->diachi_full])
            ->andFilterWhere(['ilike', 'quan_cu', $this->quan_cu])
            ->andFilterWhere(['ilike', 'geom', $this->geom])
            ->andFilterWhere(['ilike', 'block', $this->block])
            ->andFilterWhere(['ilike', 'so_nha', $this->so_nha])
            ->andFilterWhere(['ilike', 'ten_duong', $this->ten_duong])
            ->andFilterWhere(['ilike', 'ten_px_cu', $this->ten_px_cu])
            ->andFilterWhere(['ilike', 'ten_qh_cu', $this->ten_qh_cu])
            ->andFilterWhere(['ilike', 'ten_tp_cu', $this->ten_tp_cu])
            ->andFilterWhere(['ilike', 'ma_dinhdanh', $this->ma_dinhdanh]);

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
                'attribute' => 'ma_dinhdanh',
                'label' => 'Mã định danh',
            ],
            [
                'attribute' => 'ten_khu',
                'label' => 'Tên khu hạ tầng kỹ thuật',
            ],
            [
                'attribute' => 'duan.ten',
                'label' => 'Dự án TĐC',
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
                'label' => 'Địa chỉ',
            ],
            [
                'attribute' => 'diachi_full',
                'label' => 'Địa chỉ đầy đủ',
            ],
            [
                'attribute' => 'block',
                'label' => 'Block / Lô / Khối',
            ],
            [
                'attribute' => 'sotang',
                'label' => 'Số tầng',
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
                'attribute' => 'quan_cu',
                'label' => 'Quận cũ',
            ],
            [
                'attribute' => 'donvi_quanly',
                'label' => 'Cơ quan, đơn vị quản lý vận hành',
            ],
            [
                'attribute' => 'nam_bangiao',
                'label' => 'Năm hoàn thành/bàn giao',
            ],
            [
                'attribute' => 'tongso_can',
                'label' => 'Tổng số nền đất',
            ],
            [
                'attribute' => 'tong_qm',
                'label' => 'Tổng quy mô nền đất',
            ],
            [
                'attribute' => 'tong_tdc',
                'label' => 'Tổng số lượng nền đất phục vụ TĐC',
            ],
            [
                'attribute' => 'botri',
                'label' => 'Số đã bố trí',
            ],
            [
                'attribute' => 'sl_trong',
                'label' => 'Số nền đất TĐC còn trống',
            ],
            [
                'attribute' => 'tongSoNenDatChuaBocTham',
                'label' => 'SL chưa bốc thăm',
            ],
            [
                'attribute' => 'tongSoNenDatChuaCoQd',
                'label' => 'SL chưa có QĐ bố trí TĐC',
            ],
            [
                'attribute' => 'sl_qd',
                'label' => 'Số nền đất đã có QĐ bố trí',
            ],
            [
                'attribute' => 'sl_chua_qd',
                'label' => 'Số nền đất chưa có QĐ bố trí',
            ],
            [
                'attribute' => 'tongSoNenDatThucTe',
                'label' => 'Tổng số nền đất thực tế',
            ],
            [
                'attribute' => 'soNenDatConTrongThucTe',
                'label' => 'Số nền còn trống thực tế',
            ],
            [
                'attribute' => 'nguonvon.ten',
                'label' => 'Nguồn vốn hình thành',
            ],
            [
                'attribute' => 'tienich',
                'label' => 'Tiện ích',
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
