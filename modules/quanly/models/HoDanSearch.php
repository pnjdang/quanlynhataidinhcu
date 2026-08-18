<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\HoDan;

/**
 * HoDanSearch represents the model behind the search form about `app\modules\quanly\models\HoDan`.
 */
class HoDanSearch extends HoDan
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'giaitoa_id', 'vitridat_id', 'hoso_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ma_hs', 'ten', 'cccd', 'diachi_thuongtru', 'diachi_giaitoa', 'mota_vitri', 'tieuchuan_tdc', 'ghichu', 'created_at', 'updated_at', 'thanhvien', 'dienthoai', 'email', 'so_to', 'so_thua'], 'safe'],
            [['tong_dt_thuhoi', 'dt_dat_o', 'dt_dat_nn', 'dt_dat_khac', 'giatri_bt_dat_o', 'tong_giatri_bt_dat', 'tong_dt_xaydung', 'dt_nha', 'dt_congtrinh_khac', 'dt_san', 'tong_giatri_bt_ht', 'soluong'], 'number'],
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
        $query = HoDan::find()->where(['status' => 1]);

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
            'giaitoa_id' => $this->giaitoa_id,
            'vitridat_id' => $this->vitridat_id,
            'tong_dt_thuhoi' => $this->tong_dt_thuhoi,
            'dt_dat_o' => $this->dt_dat_o,
            'dt_dat_nn' => $this->dt_dat_nn,
            'dt_dat_khac' => $this->dt_dat_khac,
            'giatri_bt_dat_o' => $this->giatri_bt_dat_o,
            'tong_giatri_bt_dat' => $this->tong_giatri_bt_dat,
            'tong_dt_xaydung' => $this->tong_dt_xaydung,
            'dt_nha' => $this->dt_nha,
            'dt_congtrinh_khac' => $this->dt_congtrinh_khac,
            'dt_san' => $this->dt_san,
            'tong_giatri_bt_ht' => $this->tong_giatri_bt_ht,
            'soluong' => $this->soluong,
            'hoso_id' => $this->hoso_id,
            'created_at' => $this->created_at,
            'created_by' => $this->created_by,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'dienthoai' => $this->dienthoai,
            'email' => $this->email,
        ]);

        $query->andFilterWhere(['ilike', 'ma_hs', $this->ma_hs])
            ->andFilterWhere(['ilike', 'ten', $this->ten])
            ->andFilterWhere(['ilike', 'cccd', $this->cccd])
            ->andFilterWhere(['ilike', 'diachi_thuongtru', $this->diachi_thuongtru])
            ->andFilterWhere(['ilike', 'diachi_giaitoa', $this->diachi_giaitoa])
            ->andFilterWhere(['ilike', 'mota_vitri', $this->mota_vitri])
            ->andFilterWhere(['ilike', 'tieuchuan_tdc', $this->tieuchuan_tdc])
            ->andFilterWhere(['ilike', 'ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'thanhvien', $this->thanhvien])
            ->andFilterWhere(['ilike', 'so_to', $this->so_to])
            ->andFilterWhere(['ilike', 'so_thua', $this->so_thua]);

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
                'attribute' => 'ma_hs',
                'label' => 'Mã hồ sơ',
            ],
            [
                'attribute' => 'ten',
                'label' => 'Họ và tên người đại diện',
            ],
            [
                'attribute' => 'cccd',
                'label' => 'Số CCCD',
            ],
            [
                'attribute' => 'dienthoai',
                'label' => 'Điện thoại',
            ],
            [
                'attribute' => 'email',
                'label' => 'Email',
            ],
            [
                'attribute' => 'thanhvien',
                'label' => 'Thông tin thành viên khác',
            ],
            [
                'attribute' => 'diachi_thuongtru',
                'label' => 'Địa chỉ thường trú',
            ],
            [
                'attribute' => 'diachi_giaitoa',
                'label' => 'Địa chỉ giải tỏa',
            ],
            [
                'attribute' => 'dmLoaigiaitoa.ten',
                'label' => 'Loại giải tỏa',
            ],
            [
                'attribute' => 'dmVitridat.ten',
                'label' => 'Vị trí đất',
            ],
            [
                'attribute' => 'so_to',
                'label' => 'Số tờ',
            ],
            [
                'attribute' => 'so_thua',
                'label' => 'Số thửa',
            ],
            [
                'attribute' => 'mota_vitri',
                'label' => 'Mô tả vị trí',
            ],
            [
                'attribute' => 'tong_dt_thuhoi',
                'label' => 'Tổng diện tích thu hồi',
            ],
            [
                'attribute' => 'dt_dat_o',
                'label' => 'Diện tích đất ở',
            ],
            [
                'attribute' => 'dt_dat_nn',
                'label' => 'Diện tích đất nông nghiệp',
            ],
            [
                'attribute' => 'dt_dat_khac',
                'label' => 'Diện tích đất khác',
            ],
            [
                'attribute' => 'giatri_bt_dat_o',
                'label' => 'Giá trị BT, HT đất ở',
            ],
            [
                'attribute' => 'tong_giatri_bt_dat',
                'label' => 'Tổng giá trị BT, HT đất',
            ],
            [
                'attribute' => 'tong_dt_xaydung',
                'label' => 'Tổng diện tích xây dựng',
            ],
            [
                'attribute' => 'dt_nha',
                'label' => 'Diện tích nhà',
            ],
            [
                'attribute' => 'dt_congtrinh_khac',
                'label' => 'Diện tích công trình khác',
            ],
            [
                'attribute' => 'dt_san',
                'label' => 'Diện tích sàn',
            ],
            [
                'attribute' => 'tong_giatri_bt_ht',
                'label' => 'Tổng giá trị BT, HT',
            ],
            [
                'attribute' => 'soluong',
                'label' => 'Số lượng bồi thường',
            ],
            [
                'attribute' => 'dmLoaihoso.ten',
                'label' => 'Loại hồ sơ',
            ],
            [
                'attribute' => 'tieuchuan_tdc',
                'label' => 'Tiêu chuẩn TĐC',
            ],
            [
                'attribute' => 'ghichu',
                'label' => 'Ghi chú',
            ],
        ];
    }
}
