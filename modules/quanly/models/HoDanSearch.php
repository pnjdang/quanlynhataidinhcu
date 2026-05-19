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

        $query->andFilterWhere(['ilike', 'ma_hs', mb_strtoupper($this->ma_hs)])
            ->andFilterWhere(['ilike', 'ten', mb_strtoupper($this->ten)])
            ->andFilterWhere(['ilike', 'cccd', mb_strtoupper($this->cccd)])
            ->andFilterWhere(['ilike', 'diachi_thuongtru', mb_strtoupper($this->diachi_thuongtru)])
            ->andFilterWhere(['ilike', 'diachi_giaitoa', mb_strtoupper($this->diachi_giaitoa)])
            ->andFilterWhere(['ilike', 'mota_vitri', mb_strtoupper($this->mota_vitri)])
            ->andFilterWhere(['ilike', 'tieuchuan_tdc', mb_strtoupper($this->tieuchuan_tdc)])
            ->andFilterWhere(['ilike', 'ghichu', mb_strtoupper($this->ghichu)])
            ->andFilterWhere(['ilike', 'thanhvien', mb_strtoupper($this->thanhvien)])
            ->andFilterWhere(['ilike', 'so_to', mb_strtoupper($this->so_to)])
            ->andFilterWhere(['ilike', 'so_thua', mb_strtoupper($this->so_thua)]);

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            'ma_hs',
            'ten',
            'cccd',
            'dienthoai',
            'email',
            'thanhvien', 
            'diachi_thuongtru',
            'diachi_giaitoa',
            'giaitoa_id',
            'vitridat_id',
            'so_to',
            'so_thua',
            'mota_vitri',
            'tong_dt_thuhoi',
            'dt_dat_o',
            'dt_dat_nn',
            'dt_dat_khac',
            'giatri_bt_dat_o',
            'tong_giatri_bt_dat',
            'tong_dt_xaydung',
            'dt_nha',
            'dt_congtrinh_khac',
            'dt_san',
            'tong_giatri_bt_ht',
            'soluong',
            'hoso_id',
            'tieuchuan_tdc',
            'ghichu',       
        ];
    }
}
