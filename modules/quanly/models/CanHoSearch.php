<?php

namespace app\modules\quanly\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * CanHoSearch represents the model behind the search form of `app\modules\quanly\models\CanHo`.
 */
class CanHoSearch extends CanHo
{
    public $dientich_from;
    public $dientich_to;
    public $is_selected;
    public $phuongxa_id;
    public $chungcu_ma_dinhdanh;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'tang', 'sophong_ngu', 'trangthaisudung_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'is_selected', 'dacbiet_id', 'phuongxa_id', 'trangthai_loai'], 'integer'],
            [['sohieu_can', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'chungcu_id', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dv_bangiao', 'ch_madinhdanh', 'dai', 'rong', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'thoi_han_su_dung', 'tiendo_id', 'chungcu_ma_dinhdanh', 'ma_qd_botri', 'da_boithuong', 'soqd_botri_bandau', 'ngayqd_botri_bandau', 'noiqd_botri_bandau', 'soqd_botri_dieuchinh', 'ngayqd_botri_dieuchinh', 'noiqd_botri_dieuchinh', 'thoihan_sudung', 'ngay_hethan_botri', 'hinhthuc_botri', 'so_hd', 'ngay_hd', 'chuho_1', 'sdt_ch1', 'ngaysinh_ch1', 'cccd_ch1', 'cccd_ngaycap_ch1', 'cccd_noicap_ch1', 'chuho_2', 'ngaysinh_ch2', 'cccd_ch2', 'cccd_ngaycap_ch2', 'cccd_noicap_ch2', 'nguoi_uyquyen', 'sdt_uyquyen', 'so_plhd', 'ngay_plhd', 'so_bbtl', 'ngay_bbtl', 'cv_thuly', 'cv_giu_hs', 'tinhtrang_hs', 'so_hd_huy', 'ngay_hd_huy', 'so_bbtl_huy', 'ngay_bbtl_huy', 'so_bbbg', 'ngay_bbbg'], 'safe'],
            [['dientich', 'giatri_hd', 'dientich_from', 'dientich_to', 'd_sotien_thu', 'd_sotien_conlai', 'tong_hd_bandau', 'tong_hd_dieuchinh_goc', 'tong_hd_dieuchinh_lai', 'tien_hd_landau', 'tien_hd_conlai'], 'number'],
            [[ 'trangthai_capgiay', 'trangthai_noptien', 'trangthai_dacbiet','trangthai_boctham', 'banve_raso', 'hd_tragop'], 'boolean'],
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
        $query = CanHo::find()->where(['can_ho.status' => 1]);
        $query->joinWith(['chungcu']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $dataProvider->sort->attributes['chungcu_ma_dinhdanh'] = [
            'asc' => ['chung_cu.ma_dinhdanh' => SORT_ASC],
            'desc' => ['chung_cu.ma_dinhdanh' => SORT_DESC],
        ];

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        foreach (['ngayqd_botri_bandau', 'ngayqd_botri_dieuchinh', 'ngay_hethan_botri', 'ngay_hd', 'ngaysinh_ch1', 'cccd_ngaycap_ch1', 'ngaysinh_ch2', 'cccd_ngaycap_ch2', 'ngay_plhd', 'ngay_bbtl', 'ngay_hd_huy', 'ngay_bbtl_huy', 'ngay_bbbg', 'ngay_tiepnhan', 'ngay_bangiao'] as $dateAttr) {
            if (!empty($this->$dateAttr)) {
                if (is_string($this->$dateAttr) && strpos($this->$dateAttr, '/') !== false) {
                    $parts = explode('/', $this->$dateAttr);
                    if (count($parts) === 3 && checkdate((int)$parts[1], (int)$parts[0], (int)$parts[2])) {
                        $this->$dateAttr = sprintf('%04d-%02d-%02d', (int)$parts[2], (int)$parts[1], (int)$parts[0]);
                    } else {
                        $this->$dateAttr = null;
                    }
                } elseif (is_string($this->$dateAttr) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->$dateAttr)) {
                    $this->$dateAttr = null;
                }
            }
        }

        $query->andFilterWhere([
            'can_ho.id' => $this->id,
            'can_ho.tang' => $this->tang,
            'can_ho.dientich' => $this->dientich,
            'can_ho.sophong_ngu' => $this->sophong_ngu,
            'can_ho.trangthaisudung_id' => $this->trangthaisudung_id,
            'can_ho.trangthaiphaply_id' => $this->trangthaiphaply_id,
            'can_ho.tiendo_id' => $this->tiendo_id,
            'can_ho.giatri_hd' => $this->giatri_hd,
            'can_ho.nguoidan_id' => $this->nguoidan_id,
            'can_ho.created_by' => $this->created_by,
            'can_ho.created_at' => $this->created_at,
            'can_ho.updated_at' => $this->updated_at,
            'can_ho.updated_by' => $this->updated_by,
            'can_ho.tinhtrangvatly_id' => $this->tinhtrangvatly_id,
            'can_ho.ngay_tiepnhan' => $this->ngay_tiepnhan,
            'can_ho.ngay_bangiao' => $this->ngay_bangiao,
            'can_ho.d_sotien_thu' => $this->d_sotien_thu,
            'can_ho.d_sotien_conlai' => $this->d_sotien_conlai,
            'can_ho.trangthai_capgiay' => $this->trangthai_capgiay,
            'can_ho.trangthai_noptien' => $this->trangthai_noptien,
            'can_ho.trangthai_boctham' => $this->trangthai_boctham,
            'can_ho.trangthai_loai' => $this->trangthai_loai,
            'can_ho.trangthai_dacbiet' => $this->trangthai_dacbiet,
            'can_ho.dacbiet_id' => $this->dacbiet_id,
            'chung_cu.phuongxa_id' => $this->phuongxa_id,
            'can_ho.tong_hd_bandau' => $this->tong_hd_bandau,
            'can_ho.tong_hd_dieuchinh_goc' => $this->tong_hd_dieuchinh_goc,
            'can_ho.tong_hd_dieuchinh_lai' => $this->tong_hd_dieuchinh_lai,
            'can_ho.tien_hd_landau' => $this->tien_hd_landau,
            'can_ho.tien_hd_conlai' => $this->tien_hd_conlai,
            'can_ho.banve_raso' => $this->banve_raso,
            'can_ho.hd_tragop' => $this->hd_tragop,
            'can_ho.ngayqd_botri_bandau' => $this->ngayqd_botri_bandau,
            'can_ho.ngayqd_botri_dieuchinh' => $this->ngayqd_botri_dieuchinh,
            'can_ho.ngay_hethan_botri' => $this->ngay_hethan_botri,
            'can_ho.ngay_hd' => $this->ngay_hd,
            'can_ho.ngaysinh_ch1' => $this->ngaysinh_ch1,
            'can_ho.cccd_ngaycap_ch1' => $this->cccd_ngaycap_ch1,
            'can_ho.ngaysinh_ch2' => $this->ngaysinh_ch2,
            'can_ho.cccd_ngaycap_ch2' => $this->cccd_ngaycap_ch2,
            'can_ho.ngay_plhd' => $this->ngay_plhd,
            'can_ho.ngay_bbtl' => $this->ngay_bbtl,
            'can_ho.ngay_hd_huy' => $this->ngay_hd_huy,
            'can_ho.ngay_bbtl_huy' => $this->ngay_bbtl_huy,
            'can_ho.ngay_bbbg' => $this->ngay_bbbg,
        ]);

        $query->andFilterWhere(['ilike', 'can_ho.sohieu_can', $this->sohieu_can])
            ->andFilterWhere(['ilike', 'can_ho.hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'can_ho.ghichu', $this->ghichu])
            ->andFilterWhere(['ilike', 'chung_cu.ten_chungcu', $this->chungcu_id])
            ->andFilterWhere(['>=', 'can_ho.dientich', $this->dientich_from])
            ->andFilterWhere(['<=', 'can_ho.dientich', $this->dientich_to])
            ->andFilterWhere(['ilike', 'can_ho.khoi', $this->khoi])
            ->andFilterWhere(['ilike', 'can_ho.dv_quanly', $this->dv_quanly])
            ->andFilterWhere(['ilike', 'can_ho.quyetdinh', $this->quyetdinh])
            ->andFilterWhere(['ilike', 'can_ho.geom', $this->geom])
            ->andFilterWhere(['ilike', 'can_ho.dv_bangiao', $this->dv_bangiao])
            ->andFilterWhere(['ilike', 'can_ho.ch_madinhdanh', $this->ch_madinhdanh])
            ->andFilterWhere(['ilike', 'can_ho.dai', $this->dai])
            ->andFilterWhere(['ilike', 'can_ho.rong', $this->rong])
            ->andFilterWhere(['ilike', 'chung_cu.ma_dinhdanh', $this->chungcu_ma_dinhdanh])
            ->andFilterWhere(['ilike', 'can_ho.phap_ly_giao_quan_ly', $this->phap_ly_giao_quan_ly])
            ->andFilterWhere(['ilike', 'can_ho.don_vi_duoc_giao_quan_ly', $this->don_vi_duoc_giao_quan_ly])
            ->andFilterWhere(['ilike', 'can_ho.thoi_han_su_dung', $this->thoi_han_su_dung])
            ->andFilterWhere(['ilike', 'can_ho.ma_qd_botri', $this->ma_qd_botri])
            ->andFilterWhere(['ilike', 'can_ho.da_boithuong', $this->da_boithuong])
            ->andFilterWhere(['ilike', 'can_ho.soqd_botri_bandau', $this->soqd_botri_bandau])
            ->andFilterWhere(['ilike', 'can_ho.noiqd_botri_bandau', $this->noiqd_botri_bandau])
            ->andFilterWhere(['ilike', 'can_ho.soqd_botri_dieuchinh', $this->soqd_botri_dieuchinh])
            ->andFilterWhere(['ilike', 'can_ho.noiqd_botri_dieuchinh', $this->noiqd_botri_dieuchinh])
            ->andFilterWhere(['ilike', 'can_ho.thoihan_sudung', $this->thoihan_sudung])
            ->andFilterWhere(['ilike', 'can_ho.hinhthuc_botri', $this->hinhthuc_botri])
            ->andFilterWhere(['ilike', 'can_ho.so_hd', $this->so_hd])
            ->andFilterWhere(['ilike', 'can_ho.chuho_1', $this->chuho_1])
            ->andFilterWhere(['ilike', 'can_ho.sdt_ch1', $this->sdt_ch1])
            ->andFilterWhere(['ilike', 'can_ho.cccd_ch1', $this->cccd_ch1])
            ->andFilterWhere(['ilike', 'can_ho.cccd_noicap_ch1', $this->cccd_noicap_ch1])
            ->andFilterWhere(['ilike', 'can_ho.chuho_2', $this->chuho_2])
            ->andFilterWhere(['ilike', 'can_ho.cccd_ch2', $this->cccd_ch2])
            ->andFilterWhere(['ilike', 'can_ho.cccd_noicap_ch2', $this->cccd_noicap_ch2])
            ->andFilterWhere(['ilike', 'can_ho.nguoi_uyquyen', $this->nguoi_uyquyen])
            ->andFilterWhere(['ilike', 'can_ho.sdt_uyquyen', $this->sdt_uyquyen])
            ->andFilterWhere(['ilike', 'can_ho.so_plhd', $this->so_plhd])
            ->andFilterWhere(['ilike', 'can_ho.so_bbtl', $this->so_bbtl])
            ->andFilterWhere(['ilike', 'can_ho.cv_thuly', $this->cv_thuly])
            ->andFilterWhere(['ilike', 'can_ho.cv_giu_hs', $this->cv_giu_hs])
            ->andFilterWhere(['ilike', 'can_ho.tinhtrang_hs', $this->tinhtrang_hs])
            ->andFilterWhere(['ilike', 'can_ho.so_hd_huy', $this->so_hd_huy])
            ->andFilterWhere(['ilike', 'can_ho.so_bbtl_huy', $this->so_bbtl_huy])
            ->andFilterWhere(['ilike', 'can_ho.so_bbbg', $this->so_bbbg]);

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
                'attribute' => 'ch_madinhdanh',
                'label' => 'Mã định danh căn hộ',
            ],
             [
                'attribute' => 'chungcu.ma_dinhdanh',
                'label' => 'Mã định danh chung cư',
            ],
            [
                'attribute' => 'chungcu.phuongxa.ten',
                'label' => 'Phường xã',
            ],
            [
                'attribute' => 'chungcu.ten_chungcu',
                'label' => 'Tên chung cư',
            ],
            [
                'attribute' => 'chungcu.diachi',
                'label' => 'Địa chỉ chung cư',
            ],
            [
                'attribute' => 'sohieu_can',
                'label' => 'Mã căn',
            ],
            [
                'attribute' => 'tang',
                'label' => 'Tầng',
            ],
            [
                'attribute' => 'khoi',
                'label' => 'Khối',
            ],
            [
                'attribute' => 'dientich',
                'label' => 'Diện tích (m²)',
            ],
            [
                'attribute' => 'sophong_ngu',
                'label' => 'Số phòng ngủ',
            ],
             [
                'attribute' => 'ngay_tiepnhan',
                'label' => 'Ngày tiếp nhận',
            ],
             [
                'attribute' => 'phap_ly_giao_quan_ly',
                'label' => 'Pháp lý giao quản lý',
            ],
            [
                'attribute' => 'don_vi_duoc_giao_quan_ly',
                'label' => 'Đơn vị được giao quản lý',
            ],
            [
                'attribute' => 'dv_quanly',
                'label' => 'Đơn vị quản lý',
            ],
            [
                'attribute' => 'quyetdinh',
                'label' => 'Quyết định',
            ],
            [
                'attribute' => 'thoi_han_su_dung',
                'label' => 'Thời hạn sử dụng',
            ],
            [
                'attribute' => 'ngay_bangiao',
                'label' => 'Ngày bàn giao',
            ],
            [
                'attribute' => 'trangthaisudung.ten',
                'label' => 'Trạng thái sử dụng',
            ],
            [
                'attribute' => 'trangthaiphaply.ten',
                'label' => 'Trạng thái pháp lý',
            ],
            [
                'attribute' => 'tiendo.ten',
                'label' => 'Tiến độ bố trí',
            ],
            [
                'attribute' => 'giatri_hd',
                'label' => 'Giá trị hợp đồng',
            ],
             [
                'attribute' => 'd_sotien_thu',
                'label' => 'Số tiền thu',
            ],
             [
                'attribute' => 'd_sotien_conlai',
                'label' => 'Số tiền còn lại',
            ],
            [
                'attribute' => 'tinhtrangvatly.ten',
                'label' => 'Tình trạng vật lý',
            ],
            [
                'attribute' => 'trangthai_capgiay',
                'label' => 'Cấp giấy CNQSDĐ',
            ],
            [
                'attribute' => 'trangthai_loai',
                'label' => 'Hình thức hợp đồng',
            ],
            [
                'attribute' => 'duanDacbiet.ten',
                'label' => 'Dự án đặc thù',
            ],
            [
                'attribute' => 'trangthai_dacbiet',
                'label' => 'Trường hợp đặc biệt',
            ],
            [
                'attribute' => 'trangthai_boctham',
                'label' => 'Tình trạng bốc thăm',
            ],
            [
                'attribute' => 'ghichu',
                'label' => 'Ghi chú',
            ],
        ];
    }
}