<?php

namespace app\modules\quanly\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\ChungCu;

/**
 * ChungCuSearch represents the model behind the search form of `app\modules\quanly\models\ChungCu`.
 */
class ChungCuSearch extends ChungCu
{
    public $tongso_can_from;
    public $tongso_can_to;
    public $sotang_from;
    public $sotang_to;
    public $nam_bangiao_from;
    public $nam_bangiao_to;
    public $sl_trong_from;
    public $sl_trong_to;
    public $botri_from;
    public $botri_to;
    public $tong_tdc_from;
    public $tong_tdc_to;
    public $co_can_trong;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'phuongxa_id', 'duan_id', 'tongso_can', 'sotang', 'nam_bangiao', 'status', 'created_by', 'updated_by', 'nguonvon_id',
              'tongso_can_from', 'tongso_can_to', 'sotang_from', 'sotang_to', 'nam_bangiao_from', 'nam_bangiao_to'], 'integer'],
            [['ten_chungcu', 'diachi', 'donvi_quanly', 'tienich', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'geom_geojson', 'diachi_full', 'geom', 'block', 'so_nha', 'ten_duong', 'ten_px_cu', 'ten_qh_cu', 'ten_tp_cu', 'ma_dinhdanh', 'co_can_trong'], 'safe'],
            [['lat', 'long', 'botri', 'sl_trong', 'tong_qm', 'tong_tdc', 'sl_qd', 'sl_chua_qd',
              'sl_trong_from', 'sl_trong_to', 'botri_from', 'botri_to', 'tong_tdc_from', 'tong_tdc_to'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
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
        $query = ChungCu::find()->where(['chung_cu.status' => 1]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'chung_cu.id' => $this->id,
            'chung_cu.phuongxa_id' => $this->phuongxa_id,
            'chung_cu.duan_id' => $this->duan_id,
            'chung_cu.tongso_can' => $this->tongso_can,
            'chung_cu.sotang' => $this->sotang,
            'chung_cu.nam_bangiao' => $this->nam_bangiao,
            'chung_cu.created_by' => $this->created_by,
            'chung_cu.created_at' => $this->created_at,
            'chung_cu.updated_at' => $this->updated_at,
            'chung_cu.updated_by' => $this->updated_by,
            'chung_cu.lat' => $this->lat,
            'chung_cu.long' => $this->long,
            'chung_cu.botri' => $this->botri,
            'chung_cu.sl_trong' => $this->sl_trong,
            'chung_cu.tong_qm' => $this->tong_qm,
            'chung_cu.tong_tdc' => $this->tong_tdc,
            'chung_cu.sl_qd' => $this->sl_qd,
            'chung_cu.sl_chua_qd' => $this->sl_chua_qd,
            'chung_cu.nguonvon_id' => $this->nguonvon_id,
        ]);

        $query->andFilterWhere(['>=', 'chung_cu.tongso_can', $this->tongso_can_from])
            ->andFilterWhere(['<=', 'chung_cu.tongso_can', $this->tongso_can_to])
            ->andFilterWhere(['>=', 'chung_cu.sotang', $this->sotang_from])
            ->andFilterWhere(['<=', 'chung_cu.sotang', $this->sotang_to])
            ->andFilterWhere(['>=', 'chung_cu.nam_bangiao', $this->nam_bangiao_from])
            ->andFilterWhere(['<=', 'chung_cu.nam_bangiao', $this->nam_bangiao_to])
            ->andFilterWhere(['>=', 'chung_cu.sl_trong', $this->sl_trong_from])
            ->andFilterWhere(['<=', 'chung_cu.sl_trong', $this->sl_trong_to])
            ->andFilterWhere(['>=', 'chung_cu.botri', $this->botri_from])
            ->andFilterWhere(['<=', 'chung_cu.botri', $this->botri_to])
            ->andFilterWhere(['>=', 'chung_cu.tong_tdc', $this->tong_tdc_from])
            ->andFilterWhere(['<=', 'chung_cu.tong_tdc', $this->tong_tdc_to]);

        if ($this->co_can_trong === '1' || $this->co_can_trong === 1) {
            $query->andWhere(['exists', (new \yii\db\Query())->from('can_ho')->where('can_ho.chungcu_id = chung_cu.id AND can_ho.status = 1 AND can_ho.tiendo_id = 1')]);
        } elseif ($this->co_can_trong === '0' || $this->co_can_trong === 0) {
            $query->andWhere(['not exists', (new \yii\db\Query())->from('can_ho')->where('can_ho.chungcu_id = chung_cu.id AND can_ho.status = 1 AND can_ho.tiendo_id = 1')]);
        }

        $query->andFilterWhere(['ilike', 'chung_cu.ten_chungcu', $this->ten_chungcu])
            ->andFilterWhere(['ilike', 'chung_cu.diachi', $this->diachi])
            ->andFilterWhere(['ilike', 'chung_cu.donvi_quanly', $this->donvi_quanly])
            ->andFilterWhere(['ilike', 'chung_cu.tienich', $this->tienich])
            ->andFilterWhere(['ilike', 'chung_cu.hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'chung_cu.ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'chung_cu.geom_geojson', $this->geom_geojson])
            ->andFilterWhere(['ilike', 'chung_cu.diachi_full', $this->diachi_full])
            ->andFilterWhere(['ilike', 'chung_cu.geom', $this->geom])
            ->andFilterWhere(['ilike', 'chung_cu.block', $this->block])
            ->andFilterWhere(['ilike', 'chung_cu.so_nha', $this->so_nha])
            ->andFilterWhere(['ilike', 'chung_cu.ten_duong', $this->ten_duong])
            ->andFilterWhere(['ilike', 'chung_cu.ten_px_cu', $this->ten_px_cu])
            ->andFilterWhere(['ilike', 'chung_cu.ten_qh_cu', $this->ten_qh_cu])
            ->andFilterWhere(['ilike', 'chung_cu.ten_tp_cu', $this->ten_tp_cu])
            ->andFilterWhere(['ilike', 'chung_cu.ma_dinhdanh', $this->ma_dinhdanh]);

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
                'attribute' => 'ten_chungcu',
                'label' => 'Tên chung cư',
            ],
            [
                'attribute' => 'duan.ten',
                'label' => 'Dự án / Khu TĐC',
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
                'label' => 'Khối / Block',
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
                'attribute' => 'donvi_quanly',
                'label' => 'Cơ quan, đơn vị quản lý vận hành',
            ],
            [
                'attribute' => 'nam_bangiao',
                'label' => 'Năm hoàn thành/bàn giao',
            ],
            [
                'attribute' => 'tongso_can',
                'label' => 'Tổng số lượng căn hộ',
            ],
            [
                'attribute' => 'tong_qm',
                'label' => 'Tổng quy mô căn hộ',
            ],
            [
                'attribute' => 'tong_tdc',
                'label' => 'Tổng số lượng căn hộ phục vụ TĐC',
            ],
            [
                'attribute' => 'botri',
                'label' => 'Số đã bố trí',
            ],
            [
                'attribute' => 'sl_trong',
                'label' => 'Số lượng căn hộ TĐC còn trống',
            ],
            [
                'attribute' => 'sl_qd',
                'label' => 'Số căn hộ đã có QĐ bố trí',
            ],
            [
                'attribute' => 'sl_chua_qd',
                'label' => 'Số căn hộ chưa có QĐ bố trí',
            ],
            [
                'attribute' => 'tongSoCanHoThucTe',
                'label' => 'Tổng số căn hộ thực tế',
            ],
            [
                'attribute' => 'soCanHoConTrongThucTe',
                'label' => 'Số căn còn trống thực tế',
            ],
            [
                'attribute' => 'soCanHoChuaBocTham',
                'label' => 'SL chưa bốc thăm',
            ],
            [
                'attribute' => 'soCanHoChuaCoQd',
                'label' => 'SL chưa có QĐ bố trí TĐC',
            ],
            [
                'attribute' => 'nguonvon.ten',
                'label' => 'Nguồn vốn',
            ],
            [
                'attribute' => 'tienich',
                'label' => 'Tiện ích nội khu',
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