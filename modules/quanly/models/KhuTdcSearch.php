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
    public $tongso_can_from;
    public $tongso_can_to;
    public $nam_bangiao_from;
    public $nam_bangiao_to;
    public $sl_trong_from;
    public $sl_trong_to;
    public $botri_from;
    public $botri_to;
    public $tong_tdc_from;
    public $tong_tdc_to;
    public $co_nen_trong;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id','nguonvon_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by',
              'tongso_can_from', 'tongso_can_to', 'nam_bangiao_from', 'nam_bangiao_to'], 'integer'],
            [['ten_khu', 'diachi', 'donvi_quanly', 'tienich', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom_geojson', 'diachi_full', 'quan_cu', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'ma_dinhdanh', 'co_nen_trong'], 'safe'],
            [['lat', 'long', 'botri', 'sl_trong', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd',
              'sl_trong_from', 'sl_trong_to', 'botri_from', 'botri_to', 'tong_tdc_from', 'tong_tdc_to'], 'number'],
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
        $query = KhuTdc::find()->where(['khu_tdc.status' => 1]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'khu_tdc.id' => $this->id,
            'khu_tdc.phuongxa_id' => $this->phuongxa_id,
            'khu_tdc.duan_id' => $this->duan_id,
            'khu_tdc.nguonvon_id' => $this->nguonvon_id,
            'khu_tdc.tongso_can' => $this->tongso_can,
            'khu_tdc.sotang' => $this->sotang,
            'khu_tdc.nam_bangiao' => $this->nam_bangiao,
            'khu_tdc.created_by' => $this->created_by,
            'khu_tdc.created_at' => $this->created_at,
            'khu_tdc.updated_at' => $this->updated_at,
            'khu_tdc.updated_by' => $this->updated_by,
            'khu_tdc.lat' => $this->lat,
            'khu_tdc.long' => $this->long,
            'khu_tdc.botri' => $this->botri,
            'khu_tdc.sl_trong' => $this->sl_trong,
            'khu_tdc.tong_qm' => $this->tong_qm,
            'khu_tdc.tong_tdc' => $this->tong_tdc,
            'khu_tdc.sl_qd' => $this->sl_qd,
            'khu_tdc.sl_chua_qd' => $this->sl_chua_qd,
        ]);

        $query->andFilterWhere(['>=', 'khu_tdc.tongso_can', $this->tongso_can_from])
            ->andFilterWhere(['<=', 'khu_tdc.tongso_can', $this->tongso_can_to])
            ->andFilterWhere(['>=', 'khu_tdc.nam_bangiao', $this->nam_bangiao_from])
            ->andFilterWhere(['<=', 'khu_tdc.nam_bangiao', $this->nam_bangiao_to])
            ->andFilterWhere(['>=', 'khu_tdc.sl_trong', $this->sl_trong_from])
            ->andFilterWhere(['<=', 'khu_tdc.sl_trong', $this->sl_trong_to])
            ->andFilterWhere(['>=', 'khu_tdc.botri', $this->botri_from])
            ->andFilterWhere(['<=', 'khu_tdc.botri', $this->botri_to])
            ->andFilterWhere(['>=', 'khu_tdc.tong_tdc', $this->tong_tdc_from])
            ->andFilterWhere(['<=', 'khu_tdc.tong_tdc', $this->tong_tdc_to]);

        if ($this->co_nen_trong === '1' || $this->co_nen_trong === 1) {
            $query->andWhere(['exists', (new \yii\db\Query())->from('nen_dat')->where('nen_dat.khu_tdc_id = khu_tdc.id AND nen_dat.status = 1 AND nen_dat.tiendo_id = 1')]);
        } elseif ($this->co_nen_trong === '0' || $this->co_nen_trong === 0) {
            $query->andWhere(['not exists', (new \yii\db\Query())->from('nen_dat')->where('nen_dat.khu_tdc_id = khu_tdc.id AND nen_dat.status = 1 AND nen_dat.tiendo_id = 1')]);
        }

        $query->andFilterWhere(['ilike', 'khu_tdc.ten_khu', $this->ten_khu])
            ->andFilterWhere(['ilike', 'khu_tdc.diachi', $this->diachi])
            ->andFilterWhere(['ilike', 'khu_tdc.donvi_quanly', $this->donvi_quanly])
            ->andFilterWhere(['ilike', 'khu_tdc.tienich', $this->tienich])
            ->andFilterWhere(['ilike', 'khu_tdc.hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'khu_tdc.ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'khu_tdc.geom_geojson', $this->geom_geojson])
            ->andFilterWhere(['ilike', 'khu_tdc.diachi_full', $this->diachi_full])
            ->andFilterWhere(['ilike', 'khu_tdc.quan_cu', $this->quan_cu])
            ->andFilterWhere(['ilike', 'khu_tdc.geom', $this->geom])
            ->andFilterWhere(['ilike', 'khu_tdc.block', $this->block])
            ->andFilterWhere(['ilike', 'khu_tdc.so_nha', $this->so_nha])
            ->andFilterWhere(['ilike', 'khu_tdc.ten_duong', $this->ten_duong])
            ->andFilterWhere(['ilike', 'khu_tdc.ten_px_cu', $this->ten_px_cu])
            ->andFilterWhere(['ilike', 'khu_tdc.ten_qh_cu', $this->ten_qh_cu])
            ->andFilterWhere(['ilike', 'khu_tdc.ten_tp_cu', $this->ten_tp_cu])
            ->andFilterWhere(['ilike', 'khu_tdc.ma_dinhdanh', $this->ma_dinhdanh]);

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
