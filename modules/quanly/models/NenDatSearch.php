<?php

namespace app\modules\quanly\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\quanly\models\NenDat;

/**
 * NenDatSearch represents the model behind the search form about `app\modules\quanly\models\NenDat`.
 */
class NenDatSearch extends NenDat
{
    public $is_selected;
    public $dientich_from;
    public $dientich_to;
    public $khu_tdc_name;
    public $nendat_ma_dinhdanh;
    public $ma_dinhdanh;
    public $ngay_hd_type;
    public $ngay_hd_quarter;
    public $ngay_hd_quarter_year;
    public $ngay_hd_from;
    public $ngay_hd_to;
    public $ngay_hd_year_from;
    public $ngay_hd_year_to;
    public $duan_dtc_ids;
    public $chuho;
    public $da_tiepnhan;
    public $da_chon;
    public $trong_only;
    public $qd_khong_sudung;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'khu_tdc_id', 'phuongxa_id', 'trangthaisudung_id', 'trangthaiphaply_id', 'status', 'created_by', 'updated_by', 'is_selected', 'ngay_hd_type', 'ngay_hd_quarter', 'ngay_hd_quarter_year', 'ngay_hd_year_from', 'ngay_hd_year_to'], 'integer'],
            [['sohieu_can', 'hinhanh', 'ghichu', 'created_at', 'updated_at','ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dv_bangiao', 'nd_madinhdanh', 'ma_dinhdanh', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly','tiendo_id', 'nendat_ma_dinhdanh', 'ma_qd_botri', 'da_boithuong', 'soqd_botri_bandau', 'ngayqd_botri_bandau', 'noiqd_botri_bandau', 'soqd_botri_dieuchinh', 'ngayqd_botri_dieuchinh', 'noiqd_botri_dieuchinh', 'thoihan_sudung', 'ngay_hethan_botri', 'hinhthuc_botri', 'so_hd', 'ngay_hd', 'ngay_hd_from', 'ngay_hd_to', 'chuho', 'chuho_1', 'sdt_ch1', 'ngaysinh_ch1', 'cccd_ch1', 'cccd_ngaycap_ch1', 'cccd_noicap_ch1', 'chuho_2', 'ngaysinh_ch2', 'cccd_ch2', 'cccd_ngaycap_ch2', 'cccd_noicap_ch2', 'nguoi_uyquyen', 'sdt_uyquyen', 'so_plhd', 'ngay_plhd', 'so_bbtl', 'ngay_bbtl', 'cv_thuly', 'cv_giu_hs', 'tinhtrang_hs', 'so_hd_huy', 'ngay_hd_huy', 'so_bbtl_huy', 'ngay_bbtl_huy', 'so_bbbg', 'ngay_bbbg', 'duan_dtc_ids', 'da_tiepnhan', 'da_chon', 'trong_only', 'qd_khong_sudung'], 'safe'],
            [['dientich', 'giatri_hd', 'dientich_from', 'dientich_to', 'd_sotien_thu', 'd_sotien_conlai', 'tong_hd_bandau', 'tong_hd_dieuchinh_goc', 'tong_hd_dieuchinh_lai', 'tien_hd_landau', 'tien_hd_conlai'], 'number'],
            [[ 'trangthai_capgiay', 'trangthai_noptien', 'trangthai_dacbiet', 'trangthai_boctham', 'banve_raso', 'hd_tragop'], 'boolean'],
            [['khu_tdc_name'], 'string'],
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
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'duan_dtc_ids' => 'Dự án có nhu cầu tái định cư',
            'nendat_ma_dinhdanh' => 'Mã định danh khu TĐC',
            'khu_tdc_name' => 'Khu hạ tầng kỹ thuật',
            'phuongxa_id' => 'Phường/Xã',
            'sohieu_can' => 'Mã nền đất',
            'chuho' => 'Chủ hộ / Thành viên',
            'dientich_from' => 'Diện tích từ',
            'dientich_to' => 'Diện tích đến',
            'da_tiepnhan' => 'UBND P-X tiếp nhận',
            'da_chon' => 'UBND P-X chọn vào Đợt',
            'trong_only' => 'Chỉ nền đất trống',
            'qd_khong_sudung' => 'QĐ bố trí không sử dụng nữa',
        ]);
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
        $query = NenDat::find()->where(['nen_dat.status' => 1]);
        $query->joinWith(['khuTdc']);
        $query->with(['phuongxa', 'trangthaiphaply', 'trangthaisudung', 'tiendo']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $dataProvider->sort->attributes['nendat_ma_dinhdanh'] = [
            'asc' => ['khu_tdc.ma_dinhdanh' => SORT_ASC],
            'desc' => ['khu_tdc.ma_dinhdanh' => SORT_DESC],
        ];

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $parsedDates = [];
        $dateAttrs = ['ngayqd_botri_bandau', 'ngayqd_botri_dieuchinh', 'ngay_hethan_botri', 'ngay_hd', 'ngay_hd_from', 'ngay_hd_to', 'ngaysinh_ch1', 'cccd_ngaycap_ch1', 'ngaysinh_ch2', 'cccd_ngaycap_ch2', 'ngay_plhd', 'ngay_bbtl', 'ngay_hd_huy', 'ngay_bbtl_huy', 'ngay_bbbg', 'ngay_tiepnhan', 'ngay_bangiao'];
        foreach ($dateAttrs as $dateAttr) {
            $parsedDates[$dateAttr] = null;
            if (!empty($this->$dateAttr)) {
                $val = $this->$dateAttr;
                if (is_string($val) && strpos($val, '/') !== false) {
                    $parts = explode('/', $val);
                    if (count($parts) === 3 && checkdate((int)$parts[1], (int)$parts[0], (int)$parts[2])) {
                        $parsedDates[$dateAttr] = sprintf('%04d-%02d-%02d', (int)$parts[2], (int)$parts[1], (int)$parts[0]);
                    }
                } elseif (is_string($val) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
                    $parsedDates[$dateAttr] = $val;
                }
            }
        }

        $query->andFilterWhere([
            'nen_dat.id' => $this->id,
            'nen_dat.khu_tdc_id' => $this->khu_tdc_id,
            'nen_dat.dientich' => $this->dientich,
            'nen_dat.trangthaisudung_id' => $this->trangthaisudung_id,
            'nen_dat.trangthaiphaply_id' => $this->trangthaiphaply_id,
            'nen_dat.giatri_hd' => $this->giatri_hd,
            'nen_dat.created_by' => $this->created_by,
            'nen_dat.created_at' => $this->created_at,
            'nen_dat.updated_at' => $this->updated_at,
            'nen_dat.updated_by' => $this->updated_by,
            'nen_dat.ngay_tiepnhan' => $parsedDates['ngay_tiepnhan'],
            'nen_dat.ngay_bangiao' => $parsedDates['ngay_bangiao'],
            'nen_dat.d_sotien_thu' => $this->d_sotien_thu,
            'nen_dat.d_sotien_conlai' => $this->d_sotien_conlai,
            'nen_dat.trangthai_capgiay' => $this->trangthai_capgiay,
            'nen_dat.trangthai_noptien' => $this->trangthai_noptien,
            'nen_dat.trangthai_dacbiet' => $this->trangthai_dacbiet,
            'nen_dat.trangthai_boctham' => $this->trangthai_boctham,
            'khu_tdc.phuongxa_id' => $this->phuongxa_id,
            'nen_dat.tong_hd_bandau' => $this->tong_hd_bandau,
            'nen_dat.tong_hd_dieuchinh_goc' => $this->tong_hd_dieuchinh_goc,
            'nen_dat.tong_hd_dieuchinh_lai' => $this->tong_hd_dieuchinh_lai,
            'nen_dat.tien_hd_landau' => $this->tien_hd_landau,
            'nen_dat.tien_hd_conlai' => $this->tien_hd_conlai,
            'nen_dat.banve_raso' => $this->banve_raso,
            'nen_dat.hd_tragop' => $this->hd_tragop,
            'nen_dat.ngayqd_botri_bandau' => $parsedDates['ngayqd_botri_bandau'],
            'nen_dat.ngayqd_botri_dieuchinh' => $parsedDates['ngayqd_botri_dieuchinh'],
            'nen_dat.ngay_hethan_botri' => $parsedDates['ngay_hethan_botri'],
            'nen_dat.ngaysinh_ch1' => $parsedDates['ngaysinh_ch1'],
            'nen_dat.cccd_ngaycap_ch1' => $parsedDates['cccd_ngaycap_ch1'],
            'nen_dat.ngaysinh_ch2' => $parsedDates['ngaysinh_ch2'],
            'nen_dat.cccd_ngaycap_ch2' => $parsedDates['cccd_ngaycap_ch2'],
            'nen_dat.ngay_plhd' => $parsedDates['ngay_plhd'],
            'nen_dat.ngay_bbtl' => $parsedDates['ngay_bbtl'],
            'nen_dat.ngay_hd_huy' => $parsedDates['ngay_hd_huy'],
            'nen_dat.ngay_bbtl_huy' => $parsedDates['ngay_bbtl_huy'],
            'nen_dat.ngay_bbbg' => $parsedDates['ngay_bbbg'],
        ]);

        if ($this->ngay_hd_type == 2) {
            // Mode 2: Theo quý
            if (!empty($this->ngay_hd_quarter_year)) {
                $qYear = (int)$this->ngay_hd_quarter_year;
                $qNum = (int)$this->ngay_hd_quarter;
                switch ($qNum) {
                    case 1:
                        $qFrom = "{$qYear}-01-01";
                        $qTo = "{$qYear}-03-31";
                        break;
                    case 2:
                        $qFrom = "{$qYear}-04-01";
                        $qTo = "{$qYear}-06-30";
                        break;
                    case 3:
                        $qFrom = "{$qYear}-07-01";
                        $qTo = "{$qYear}-09-30";
                        break;
                    case 4:
                        $qFrom = "{$qYear}-10-01";
                        $qTo = "{$qYear}-12-31";
                        break;
                    default:
                        $qFrom = "{$qYear}-01-01";
                        $qTo = "{$qYear}-12-31";
                        break;
                }
                $query->andFilterWhere(['>=', 'nen_dat.ngay_hd', $qFrom])
                      ->andFilterWhere(['<=', 'nen_dat.ngay_hd', $qTo]);
            }
        } elseif ($this->ngay_hd_type == 3 || (!empty($this->ngay_hd_year_from) || !empty($this->ngay_hd_year_to))) {
            // Mode 3: Theo năm
            if (!empty($this->ngay_hd_year_from)) {
                $query->andFilterWhere(['>=', 'nen_dat.ngay_hd', $this->ngay_hd_year_from . '-01-01']);
            }
            if (!empty($this->ngay_hd_year_to)) {
                $query->andFilterWhere(['<=', 'nen_dat.ngay_hd', $this->ngay_hd_year_to . '-12-31']);
            }
        } else {
            // Mode 1: Theo ngày (từ dd/mm/yyyy đến dd/mm/yyyy)
            $dateFrom = $parsedDates['ngay_hd_from'] ?? $parsedDates['ngay_hd'];
            $dateTo = $parsedDates['ngay_hd_to'] ?? null;
            if (!empty($dateFrom)) {
                $query->andFilterWhere(['>=', 'nen_dat.ngay_hd', $dateFrom]);
            }
            if (!empty($dateTo)) {
                $query->andFilterWhere(['<=', 'nen_dat.ngay_hd', $dateTo]);
            }
        }

        if ($this->tiendo_id === '__NULL__' || (is_array($this->tiendo_id) && in_array('__NULL__', $this->tiendo_id, true))) {
            $query->andWhere(['is', 'nen_dat.tiendo_id', null]);
        } elseif (!empty($this->tiendo_id)) {
            if (is_string($this->tiendo_id) && strpos($this->tiendo_id, ',') !== false) {
                $query->andFilterWhere(['nen_dat.tiendo_id' => explode(',', $this->tiendo_id)]);
            } else {
                $query->andFilterWhere(['nen_dat.tiendo_id' => $this->tiendo_id]);
            }
        } else {
            // Mục 2.3: Loại trừ nền đất chưa cập nhật tiến độ (tiendo_id IS NULL) khỏi danh sách thống kê/mặc định
            $query->andWhere(['is not', 'nen_dat.tiendo_id', null]);
        }

        if (!empty($this->duan_dtc_ids)) {
            $selectedIds = is_array($this->duan_dtc_ids) ? array_filter($this->duan_dtc_ids) : [$this->duan_dtc_ids];
            if (!empty($selectedIds)) {
                // 1. Lấy danh sách tên dự án từ bảng duan_dtc
                $projects = (new \yii\db\Query())
                    ->select(['id', 'ten', 'ma'])
                    ->from('duan_dtc')
                    ->where(['id' => $selectedIds])
                    ->all();

                $projectNames = [];
                foreach ($projects as $p) {
                    if (!empty($p['ten'])) $projectNames[] = trim($p['ten']);
                }

                // 2. Tìm ID tương ứng trong bảng du_an theo tên dự án (nếu khu_tdc liên kết qua bảng du_an)
                $duAnIds = [];
                if (!empty($projectNames)) {
                    $duAnConditions = ['OR'];
                    foreach ($projectNames as $pName) {
                        $duAnConditions[] = ['ilike', 'ten', $pName];
                    }
                    $duAnIds = (new \yii\db\Query())
                        ->select('id')
                        ->from('du_an')
                        ->where($duAnConditions)
                        ->column();
                }

                // 3. Tìm danh sách ID nền đất trong các đợt đăng ký thuộc dự án này (dot_dangky -> dot_nendat)
                $nenDatIdsFromDot = (new \yii\db\Query())
                    ->select('dn.nendat_id')
                    ->from('dot_nendat dn')
                    ->innerJoin('dot_dangky dd', 'dd.id = dn.dot_id AND dd.status = 1')
                    ->innerJoin('duan_dtc da', 'da.id = dd.duan_id AND da.status = 1')
                    ->where(['dd.duan_id' => $selectedIds])
                    ->andWhere(['or', ['dn.status' => 1], ['dn.status' => null]])
                    ->column();

                $allKhuDuanIds = array_unique(array_merge($selectedIds, $duAnIds));

                // 4. Tổng hợp tất cả điều kiện kết nối
                $orConditions = ['OR'];
                
                // a. Khu TĐC thuộc dự án (khu_tdc.duan_id)
                if (!empty($allKhuDuanIds)) {
                    $orConditions[] = ['in', 'khu_tdc.duan_id', $allKhuDuanIds];
                }

                // b. Nền đất được phân bổ theo Đợt đăng ký của Dự án này
                if (!empty($nenDatIdsFromDot)) {
                    $orConditions[] = ['in', 'nen_dat.id', $nenDatIdsFromDot];
                }

                // c. Tên dự án bồi thường / Tên khu TĐC chứa tên dự án
                if (!empty($projectNames)) {
                    foreach ($projectNames as $pName) {
                        $orConditions[] = ['ilike', 'nen_dat.da_boithuong', $pName];
                        $orConditions[] = ['ilike', 'khu_tdc.ten_khu', $pName];
                    }
                }

                $query->andWhere($orConditions);
            }
        }

        // range filter for diện tích
        $query->andFilterWhere(['>=', 'dientich', $this->dientich_from])
              ->andFilterWhere(['<=', 'dientich', $this->dientich_to]);
        // text search for khu name
        $query->andFilterWhere(['ilike', 'khu_tdc.ten_khu', $this->khu_tdc_name]);

       $query->andFilterWhere(['ilike', 'nen_dat.sohieu_can', $this->sohieu_can])
            ->andFilterWhere(['ilike', 'nen_dat.hinhanh', $this->hinhanh])
            ->andFilterWhere(['ilike', 'nen_dat.ghichu', $this->ghichu])
            ->andFilterWhere(['>=', 'nen_dat.dientich', $this->dientich_from])
            ->andFilterWhere(['<=', 'nen_dat.dientich', $this->dientich_to])
            ->andFilterWhere(['ilike', 'nen_dat.khoi', $this->khoi])
            ->andFilterWhere(['ilike', 'nen_dat.dv_quanly', $this->dv_quanly])
            ->andFilterWhere(['ilike', 'nen_dat.quyetdinh', $this->quyetdinh])
            ->andFilterWhere(['ilike', 'nen_dat.geom', $this->geom])
            ->andFilterWhere(['ilike', 'nen_dat.dv_bangiao', $this->dv_bangiao])
            ->andFilterWhere(['or',
                ['ilike', 'nen_dat.nd_madinhdanh', $this->nd_madinhdanh ?: $this->ma_dinhdanh],
            ])
            ->andFilterWhere(['ilike', 'khu_tdc.ma_dinhdanh', $this->nendat_ma_dinhdanh])
            ->andFilterWhere(['ilike', 'nen_dat.phap_ly_giao_quan_ly', $this->phap_ly_giao_quan_ly])
            ->andFilterWhere(['ilike', 'nen_dat.don_vi_duoc_giao_quan_ly', $this->don_vi_duoc_giao_quan_ly])
            ->andFilterWhere(['ilike', 'nen_dat.ma_qd_botri', $this->ma_qd_botri])
            ->andFilterWhere(['ilike', 'nen_dat.da_boithuong', $this->da_boithuong])
            ->andFilterWhere(['ilike', 'nen_dat.soqd_botri_bandau', $this->soqd_botri_bandau])
            ->andFilterWhere(['ilike', 'nen_dat.noiqd_botri_bandau', $this->noiqd_botri_bandau])
            ->andFilterWhere(['ilike', 'nen_dat.soqd_botri_dieuchinh', $this->soqd_botri_dieuchinh])
            ->andFilterWhere(['ilike', 'nen_dat.noiqd_botri_dieuchinh', $this->noiqd_botri_dieuchinh])
            ->andFilterWhere(['ilike', 'nen_dat.thoihan_sudung', $this->thoihan_sudung])
            ->andFilterWhere(['ilike', 'nen_dat.hinhthuc_botri', $this->hinhthuc_botri])
            ->andFilterWhere(['ilike', 'nen_dat.so_hd', $this->so_hd])
            ->andFilterWhere(['ilike', 'nen_dat.nguoi_uyquyen', $this->nguoi_uyquyen])
            ->andFilterWhere(['ilike', 'nen_dat.sdt_uyquyen', $this->sdt_uyquyen])
            ->andFilterWhere(['ilike', 'nen_dat.so_plhd', $this->so_plhd])
            ->andFilterWhere(['ilike', 'nen_dat.so_bbtl', $this->so_bbtl])
            ->andFilterWhere(['ilike', 'nen_dat.cv_thuly', $this->cv_thuly])
            ->andFilterWhere(['ilike', 'nen_dat.cv_giu_hs', $this->cv_giu_hs])
            ->andFilterWhere(['ilike', 'nen_dat.tinhtrang_hs', $this->tinhtrang_hs])
            ->andFilterWhere(['ilike', 'nen_dat.so_hd_huy', $this->so_hd_huy])
            ->andFilterWhere(['ilike', 'nen_dat.so_bbtl_huy', $this->so_bbtl_huy])
            ->andFilterWhere(['ilike', 'nen_dat.so_bbbg', $this->so_bbbg]);

        // Lọc theo tên trong bảng chuho (kết hợp hỗ trợ dữ liệu cũ nếu có)
        if (!empty($this->chuho)) {
            $subQuery = (new \yii\db\Query())
                ->select('nendat_id')
                ->from('chuho')
                ->where(['status' => 1])
                ->andWhere(['ilike', 'hoten', trim($this->chuho)]);
            $query->andWhere([
                'or',
                ['nen_dat.id' => $subQuery],
                ['ilike', 'nen_dat.chuho_1', trim($this->chuho)],
                ['ilike', 'nen_dat.chuho_2', trim($this->chuho)],
            ]);
        }

        // Lọc Mục 2 & Mục 3 (Dashboard drill-down + Tìm kiếm nâng cao)
        if ($this->trong_only === '1' || $this->trong_only === 1) {
            $query->andWhere(['in', 'nen_dat.tiendo_id', [1, 3]]);
        }
        if ($this->da_tiepnhan === '1' || $this->da_tiepnhan === 1) {
            $query->andWhere(['nen_dat.da_tiepnhan' => true]);
        } elseif ($this->da_tiepnhan === '0' || $this->da_tiepnhan === 0) {
            $query->andWhere(['or', ['nen_dat.da_tiepnhan' => false], ['nen_dat.da_tiepnhan' => null]]);
        }
        if ($this->qd_khong_sudung === '1' || $this->qd_khong_sudung === 1) {
            $query->andWhere(['nen_dat.qd_khong_sudung' => true]);
        } elseif ($this->qd_khong_sudung === '0' || $this->qd_khong_sudung === 0) {
            $query->andWhere(['or', ['nen_dat.qd_khong_sudung' => false], ['nen_dat.qd_khong_sudung' => null]]);
        }
        if ($this->da_chon === '1' || $this->da_chon === 1) {
            $query->andWhere(['exists', (new \yii\db\Query())
                ->from('dot_nendat')
                ->innerJoin('dot_dangky', 'dot_dangky.id = dot_nendat.dot_id AND dot_dangky.status = 1')
                ->where('dot_nendat.nendat_id = nen_dat.id')]);
        } elseif ($this->da_chon === '0' || $this->da_chon === 0) {
            $query->andWhere(['not exists', (new \yii\db\Query())
                ->from('dot_nendat')
                ->innerJoin('dot_dangky', 'dot_dangky.id = dot_nendat.dot_id AND dot_dangky.status = 1')
                ->where('dot_nendat.nendat_id = nen_dat.id')]);
        }

        return $dataProvider;
    }

    public function getExportColumns()
    {
        return [
            [
                'class' => 'kartik\grid\SerialColumn',
            ],
            'id',
            // 1. Thông tin cơ bản & Vị trí
            [
                'attribute' => 'nd_madinhdanh',
                'label' => 'Mã định danh nền đất',
            ],
            [
                'attribute' => 'khuTdc.ma_dinhdanh',
                'label' => 'Mã định danh khu TĐC',
            ],
            [
                'attribute' => 'khuTdc.phuongxa.ten',
                'label' => 'Phường/Xã',
            ],
            [
                'attribute' => 'khuTdc.ten_khu',
                'label' => 'Khu hạ tầng kỹ thuật',
            ],
            [
                'attribute' => 'duan_dtc_ten',
                'label' => 'Dự án tái định cư',
                'value' => function($model) {
                    return !empty($model->da_boithuong) 
                        ? $model->da_boithuong 
                        : (($model->khuTdc && $model->khuTdc->duan) ? $model->khuTdc->duan->ten : '');
                }
            ],
            [
                'attribute' => 'khuTdc.diachi',
                'label' => 'Địa chỉ khu TĐC',
            ],
            [
                'attribute' => 'sohieu_can',
                'label' => 'Mã nền đất',
            ],
            [
                'attribute' => 'diachi',
                'label' => 'Địa chỉ nền đất',
            ],
            [
                'attribute' => 'soto_bando',
                'label' => 'Số tờ bản đồ',
            ],
            [
                'attribute' => 'sothua',
                'label' => 'Số thửa đất',
            ],
            [
                'attribute' => 'dientich',
                'label' => 'Diện tích (m²)',
            ],
            [
                'attribute' => 'dai',
                'label' => 'Chiều dài (m)',
            ],
            [
                'attribute' => 'rong',
                'label' => 'Chiều rộng (m)',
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
                'attribute' => 'hientrang',
                'label' => 'Hiện trạng HTKT',
            ],
            [
                'attribute' => 'trangthai_dacbiet',
                'label' => 'Trường hợp đặc biệt',
                'value' => function($model) {
                    return $model->trangthai_dacbiet ? 'Có' : 'Không';
                }
            ],
            [
                'attribute' => 'trangthai_boctham',
                'label' => 'Tình trạng bốc thăm',
                'value' => function($model) {
                    return ($model->trangthai_boctham == 1 || $model->trangthai_boctham === 't' || $model->trangthai_boctham === true) ? 'Đã bốc thăm' : 'Chưa bốc thăm';
                }
            ],
            [
                'attribute' => 'trangthaiphaply.ten',
                'label' => 'Trạng thái pháp lý',
            ],
            [
                'attribute' => 'trangthaisudung.ten',
                'label' => 'Trạng thái sử dụng',
            ],
            [
                'attribute' => 'tiendo.ten',
                'label' => 'Tiến độ bố trí',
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
                'attribute' => 'ngay_tiepnhan',
                'label' => 'Ngày tiếp nhận',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_tiepnhan);
                }
            ],
            [
                'attribute' => 'dv_quanly',
                'label' => 'Đơn vị hiện đang quản lý',
            ],
            [
                'attribute' => 'ngay_bangiao',
                'label' => 'Ngày bàn giao',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_bangiao);
                }
            ],
            [
                'attribute' => 'dv_bangiao',
                'label' => 'Đơn vị bàn giao',
            ],
            [
                'attribute' => 'quyetdinh',
                'label' => 'Quyết định bố trí TĐC',
            ],
            [
                'attribute' => 'trangthai_capgiay',
                'label' => 'Cấp giấy CNQSDĐ',
                'value' => function($model) {
                    return $model->trangthai_capgiay ? 'Đã cấp' : 'Chưa cấp';
                }
            ],
            [
                'attribute' => 'trangthai_noptien',
                'label' => 'Tình trạng nộp tiền',
                'value' => function($model) {
                    return $model->trangthai_noptien ? 'Đã nộp' : 'Chưa nộp';
                }
            ],

            // 2. Quyết định bố trí
            [
                'attribute' => 'ma_qd_botri',
                'label' => 'Mã nền đất theo QĐ bố trí',
            ],
            [
                'attribute' => 'da_boithuong',
                'label' => 'Dự án tái định cư',
            ],
            [
                'attribute' => 'hinhthuc_botri',
                'label' => 'Hình thức bố trí',
            ],
            [
                'attribute' => 'thoihan_sudung',
                'label' => 'Thời hạn sử dụng/tạm cư',
            ],
            [
                'attribute' => 'ngay_hethan_botri',
                'label' => 'Ngày hết hạn bố trí',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_hethan_botri);
                }
            ],
            [
                'attribute' => 'soqd_botri_bandau',
                'label' => 'Số QĐ bố trí ban đầu',
            ],
            [
                'attribute' => 'ngayqd_botri_bandau',
                'label' => 'Ngày QĐ bố trí ban đầu',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngayqd_botri_bandau);
                }
            ],
            [
                'attribute' => 'noiqd_botri_bandau',
                'label' => 'Nơi cấp QĐ ban đầu',
            ],
            [
                'attribute' => 'soqd_botri_dieuchinh',
                'label' => 'Số QĐ bố trí điều chỉnh',
            ],
            [
                'attribute' => 'ngayqd_botri_dieuchinh',
                'label' => 'Ngày QĐ bố trí điều chỉnh',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngayqd_botri_dieuchinh);
                }
            ],
            [
                'attribute' => 'noiqd_botri_dieuchinh',
                'label' => 'Nơi cấp QĐ điều chỉnh',
            ],

            // 3. Hợp đồng & Bàn giao
            [
                'attribute' => 'so_hd',
                'label' => 'Số Hợp đồng',
            ],
            [
                'attribute' => 'ngay_hd',
                'label' => 'Ngày ký Hợp đồng',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_hd);
                }
            ],
            [
                'attribute' => 'giatri_hd',
                'label' => 'Giá trị Hợp đồng',
            ],
            [
                'attribute' => 'tong_hd_bandau',
                'label' => 'Tổng HĐ ban đầu',
            ],
            [
                'attribute' => 'tong_hd_dieuchinh_goc',
                'label' => 'Tổng HĐ điều chỉnh theo giá gốc',
            ],
            [
                'attribute' => 'tong_hd_dieuchinh_lai',
                'label' => 'Tổng HĐ điều chỉnh có lãi',
            ],
            [
                'attribute' => 'd_sotien_thu',
                'label' => 'Số tiền đã thu',
            ],
            [
                'attribute' => 'd_sotien_conlai',
                'label' => 'Số tiền còn lại',
            ],
            [
                'attribute' => 'tien_hd_landau',
                'label' => 'Đã thu lần đầu theo HĐ',
            ],
            [
                'attribute' => 'tien_hd_conlai',
                'label' => 'Còn lại theo HĐ',
            ],
            [
                'attribute' => 'banve_raso',
                'label' => 'Bản vẽ ra sổ',
                'value' => function($model) {
                    return $model->banve_raso ? 'Đã nộp' : 'Chưa nộp';
                }
            ],
            [
                'attribute' => 'hd_tragop',
                'label' => 'HĐ tạm cư sang trả góp',
                'value' => function($model) {
                    return $model->hd_tragop ? 'Có' : 'Không';
                }
            ],
            [
                'attribute' => 'so_plhd',
                'label' => 'Số phụ lục HĐ',
            ],
            [
                'attribute' => 'ngay_plhd',
                'label' => 'Ngày ký phụ lục HĐ',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_plhd);
                }
            ],
            [
                'attribute' => 'so_bbbg',
                'label' => 'Số biên bản bàn giao',
            ],
            [
                'attribute' => 'ngay_bbbg',
                'label' => 'Ngày ký biên bản bàn giao',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_bbbg);
                }
            ],
            [
                'attribute' => 'so_bbtl',
                'label' => 'Số biên bản thanh lý',
            ],
            [
                'attribute' => 'ngay_bbtl',
                'label' => 'Ngày ký biên bản thanh lý',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_bbtl);
                }
            ],
            [
                'attribute' => 'so_hd_huy',
                'label' => 'Số HĐ đã hủy',
            ],
            [
                'attribute' => 'ngay_hd_huy',
                'label' => 'Ngày ký HĐ đã hủy',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_hd_huy);
                }
            ],
            [
                'attribute' => 'so_bbtl_huy',
                'label' => 'Số BBTL đã hủy',
            ],
            [
                'attribute' => 'ngay_bbtl_huy',
                'label' => 'Ngày ký BBTL đã hủy',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngay_bbtl_huy);
                }
            ],

            // 4. Chủ hộ & Ủy quyền
            [
                'attribute' => 'chuho_1',
                'label' => 'Họ tên Chủ hộ 1',
            ],
            [
                'attribute' => 'sdt_ch1',
                'label' => 'SĐT Chủ hộ 1',
            ],
            [
                'attribute' => 'ngaysinh_ch1',
                'label' => 'Ngày sinh CH1',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngaysinh_ch1);
                }
            ],
            [
                'attribute' => 'cccd_ch1',
                'label' => 'Số CCCD CH1',
            ],
            [
                'attribute' => 'cccd_ngaycap_ch1',
                'label' => 'Ngày cấp CCCD CH1',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->cccd_ngaycap_ch1);
                }
            ],
            [
                'attribute' => 'cccd_noicap_ch1',
                'label' => 'Nơi cấp CCCD CH1',
            ],
            [
                'attribute' => 'chuho_2',
                'label' => 'Họ tên Chủ hộ 2',
            ],
            [
                'attribute' => 'ngaysinh_ch2',
                'label' => 'Ngày sinh CH2',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->ngaysinh_ch2);
                }
            ],
            [
                'attribute' => 'cccd_ch2',
                'label' => 'Số CCCD CH2',
            ],
            [
                'attribute' => 'cccd_ngaycap_ch2',
                'label' => 'Ngày cấp CCCD CH2',
                'value' => function($model) {
                    return NenDat::formatDateDisplay($model->cccd_ngaycap_ch2);
                }
            ],
            [
                'attribute' => 'cccd_noicap_ch2',
                'label' => 'Nơi cấp CCCD CH2',
            ],
            [
                'attribute' => 'nguoi_uyquyen',
                'label' => 'Người được ủy quyền',
            ],
            [
                'attribute' => 'sdt_uyquyen',
                'label' => 'SĐT người ủy quyền',
            ],

            // 5. Hồ sơ & Thụ lý
            [
                'attribute' => 'cv_thuly',
                'label' => 'Chuyên viên thụ lý',
            ],
            [
                'attribute' => 'cv_giu_hs',
                'label' => 'Chuyên viên giữ hồ sơ',
            ],
            [
                'attribute' => 'tinhtrang_hs',
                'label' => 'Tình trạng hồ sơ',
            ],
            [
                'attribute' => 'ghichu',
                'label' => 'Ghi chú',
            ],
        ];
    }
}
