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
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'tang', 'sophong_ngu', 'trangthaisudung_id', 'hinhthucbotri_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'is_selected', 'dacbiet_id', 'phuongxa_id', 'trangthai_loai', 'ngay_hd_type', 'ngay_hd_quarter', 'ngay_hd_quarter_year', 'ngay_hd_year_from', 'ngay_hd_year_to', 'da_boithuong_id'], 'integer'],
            [['sohieu_can', 'hinhanh', 'ghichu', 'created_at', 'updated_at', 'chungcu_id', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dv_bangiao', 'ch_madinhdanh', 'dai', 'rong', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'thoi_han_su_dung', 'tiendo_id', 'chungcu_ma_dinhdanh', 'ma_qd_botri', 'da_boithuong', 'soqd_botri_bandau', 'ngayqd_botri_bandau', 'noiqd_botri_bandau', 'soqd_botri_dieuchinh', 'ngayqd_botri_dieuchinh', 'noiqd_botri_dieuchinh', 'thoihan_sudung', 'ngay_hethan_botri', 'hinhthuc_botri', 'so_hd', 'ngay_hd', 'ngay_hd_from', 'ngay_hd_to', 'chuho', 'chuho_1', 'sdt_ch1', 'ngaysinh_ch1', 'cccd_ch1', 'cccd_ngaycap_ch1', 'cccd_noicap_ch1', 'chuho_2', 'ngaysinh_ch2', 'cccd_ch2', 'cccd_ngaycap_ch2', 'cccd_noicap_ch2', 'nguoi_uyquyen', 'sdt_uyquyen', 'so_plhd', 'ngay_plhd', 'so_bbtl', 'ngay_bbtl', 'cv_thuly', 'cv_giu_hs', 'tinhtrang_hs', 'so_hd_huy', 'ngay_hd_huy', 'so_bbtl_huy', 'ngay_bbtl_huy', 'so_bbbg', 'ngay_bbbg', 'duan_dtc_ids', 'da_tiepnhan', 'da_chon', 'trong_only', 'qd_khong_sudung'], 'safe'],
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
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'duan_dtc_ids' => 'Dự án có nhu cầu tái định cư',
            'chungcu_ma_dinhdanh' => 'Mã định danh chung cư',
            'phuongxa_id' => 'Phường/Xã',
            'chuho' => 'Chủ hộ / Thành viên',
            'dientich_from' => 'Diện tích từ',
            'dientich_to' => 'Diện tích đến',
            'da_tiepnhan' => 'TT QLN&GĐXD tiếp nhận',
            'da_chon' => 'UBND P-X chọn vào Đợt',
            'trong_only' => 'Chỉ căn hộ trống',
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
        $query = CanHo::find()->where(['can_ho.status' => 1]);
        $query->joinWith(['chungcu']);
        $query->with(['chungcu.phuongxa', 'trangthaiphaply', 'trangthaisudung', 'tiendo', 'tinhtrangvatly', 'duanDacbiet', 'hinhthucbotri', 'duanBoithuong']);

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
            'can_ho.ngay_tiepnhan' => $parsedDates['ngay_tiepnhan'],
            'can_ho.ngay_bangiao' => $parsedDates['ngay_bangiao'],
            'can_ho.d_sotien_thu' => $this->d_sotien_thu,
            'can_ho.d_sotien_conlai' => $this->d_sotien_conlai,
            'can_ho.trangthai_capgiay' => $this->trangthai_capgiay,
            'can_ho.trangthai_noptien' => $this->trangthai_noptien,
            'can_ho.trangthai_boctham' => $this->trangthai_boctham,
            'can_ho.trangthai_loai' => $this->trangthai_loai,
            'can_ho.trangthai_dacbiet' => $this->trangthai_dacbiet,
            'can_ho.dacbiet_id' => $this->dacbiet_id,
            'can_ho.da_boithuong_id' => $this->da_boithuong_id,
            'chung_cu.phuongxa_id' => $this->phuongxa_id,
            'can_ho.tong_hd_bandau' => $this->tong_hd_bandau,
            'can_ho.tong_hd_dieuchinh_goc' => $this->tong_hd_dieuchinh_goc,
            'can_ho.tong_hd_dieuchinh_lai' => $this->tong_hd_dieuchinh_lai,
            'can_ho.tien_hd_landau' => $this->tien_hd_landau,
            'can_ho.tien_hd_conlai' => $this->tien_hd_conlai,
            'can_ho.banve_raso' => $this->banve_raso,
            'can_ho.hd_tragop' => $this->hd_tragop,
            'can_ho.ngayqd_botri_bandau' => $parsedDates['ngayqd_botri_bandau'],
            'can_ho.ngayqd_botri_dieuchinh' => $parsedDates['ngayqd_botri_dieuchinh'],
            'can_ho.ngay_hethan_botri' => $parsedDates['ngay_hethan_botri'],
            'can_ho.ngaysinh_ch1' => $parsedDates['ngaysinh_ch1'],
            'can_ho.cccd_ngaycap_ch1' => $parsedDates['cccd_ngaycap_ch1'],
            'can_ho.ngaysinh_ch2' => $parsedDates['ngaysinh_ch2'],
            'can_ho.cccd_ngaycap_ch2' => $parsedDates['cccd_ngaycap_ch2'],
            'can_ho.ngay_plhd' => $parsedDates['ngay_plhd'],
            'can_ho.ngay_bbtl' => $parsedDates['ngay_bbtl'],
            'can_ho.ngay_hd_huy' => $parsedDates['ngay_hd_huy'],
            'can_ho.ngay_bbtl_huy' => $parsedDates['ngay_bbtl_huy'],
            'can_ho.ngay_bbbg' => $parsedDates['ngay_bbbg'],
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
                $query->andFilterWhere(['>=', 'can_ho.ngay_hd', $qFrom])
                      ->andFilterWhere(['<=', 'can_ho.ngay_hd', $qTo]);
            }
        } elseif ($this->ngay_hd_type == 3 || (!empty($this->ngay_hd_year_from) || !empty($this->ngay_hd_year_to))) {
            // Mode 3: Theo năm
            if (!empty($this->ngay_hd_year_from)) {
                $query->andFilterWhere(['>=', 'can_ho.ngay_hd', $this->ngay_hd_year_from . '-01-01']);
            }
            if (!empty($this->ngay_hd_year_to)) {
                $query->andFilterWhere(['<=', 'can_ho.ngay_hd', $this->ngay_hd_year_to . '-12-31']);
            }
        } else {
            // Mode 1: Theo ngày (từ dd/mm/yyyy đến dd/mm/yyyy)
            $dateFrom = $parsedDates['ngay_hd_from'] ?? $parsedDates['ngay_hd'];
            $dateTo = $parsedDates['ngay_hd_to'] ?? null;
            if (!empty($dateFrom)) {
                $query->andFilterWhere(['>=', 'can_ho.ngay_hd', $dateFrom]);
            }
            if (!empty($dateTo)) {
                $query->andFilterWhere(['<=', 'can_ho.ngay_hd', $dateTo]);
            }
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

                // 2. Tìm ID tương ứng trong bảng du_an theo tên dự án (nếu chung_cu liên kết qua bảng du_an)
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

                // 3. Tìm danh sách ID căn hộ trong các đợt đăng ký thuộc dự án này (dot_dangky -> dot_canho)
                $canHoIdsFromDot = (new \yii\db\Query())
                    ->select('dc.canho_id')
                    ->from('dot_canho dc')
                    ->innerJoin('dot_dangky dd', 'dd.id = dc.dot_id AND dd.status = 1')
                    ->innerJoin('duan_dtc da', 'da.id = dd.duan_id AND da.status = 1')
                    ->where(['dd.duan_id' => $selectedIds])
                    ->andWhere(['or', ['dc.status' => 1], ['dc.status' => null]])
                    ->column();

                $allBuildingDuanIds = array_unique(array_merge($selectedIds, $duAnIds));

                // 4. Tổng hợp tất cả điều kiện kết nối
                $orConditions = ['OR'];
                
                // a. Chung cư thuộc dự án (chung_cu.duan_id)
                if (!empty($allBuildingDuanIds)) {
                    $orConditions[] = ['in', 'chung_cu.duan_id', $allBuildingDuanIds];
                }

                // b. Căn hộ được phân bổ theo Đợt đăng ký của Dự án này
                if (!empty($canHoIdsFromDot)) {
                    $orConditions[] = ['in', 'can_ho.id', $canHoIdsFromDot];
                }

                // c. Tên dự án bồi thường / Tên chung cư chứa tên dự án
                // c0. Căn hộ liên kết trực tiếp dự án bồi thường (can_ho.da_boithuong_id)
                $orConditions[] = ['in', 'can_ho.da_boithuong_id', $selectedIds];

                if (!empty($projectNames)) {
                    foreach ($projectNames as $pName) {
                        $orConditions[] = ['ilike', 'can_ho.da_boithuong', $pName];
                        $orConditions[] = ['ilike', 'chung_cu.ten_chungcu', $pName];
                    }
                }

                $query->andWhere($orConditions);
            }
        }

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
            ->andFilterWhere(['ilike', 'can_ho.so_hd', $this->so_hd])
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

        // Lọc theo hình thức bố trí (danh mục DmHinhthucbotri hoặc text cũ)
        if (!empty($this->hinhthucbotri_id)) {
            $dm = \app\modules\danhmuc\models\DmHinhthucbotri::findOne($this->hinhthucbotri_id);
            if ($dm) {
                $query->andWhere([
                    'or',
                    ['can_ho.hinhthucbotri_id' => $this->hinhthucbotri_id],
                    ['ilike', 'can_ho.hinhthuc_botri', $dm->ten]
                ]);
            } else {
                $query->andWhere(['can_ho.hinhthucbotri_id' => $this->hinhthucbotri_id]);
            }
        } elseif (!empty($this->hinhthuc_botri)) {
            $query->andFilterWhere(['ilike', 'can_ho.hinhthuc_botri', $this->hinhthuc_botri]);
        }

        // Lọc theo tên trong bảng chuho (kết hợp hỗ trợ dữ liệu cũ nếu có)
        if (!empty($this->chuho)) {
            $subQuery = (new \yii\db\Query())
                ->select('canho_id')
                ->from('chuho')
                ->where(['status' => 1])
                ->andWhere(['ilike', 'hoten', trim($this->chuho)]);
            $query->andWhere([
                'or',
                ['can_ho.id' => $subQuery],
                ['ilike', 'can_ho.chuho_1', trim($this->chuho)],
                ['ilike', 'can_ho.chuho_2', trim($this->chuho)],
            ]);
        }

        // Lọc Mục 2 & Mục 3 (Dashboard drill-down + Tìm kiếm nâng cao)
        if ($this->trong_only === '1' || $this->trong_only === 1) {
            $query->andWhere(['in', 'can_ho.tiendo_id', [1, 3]]);
        }
        if ($this->da_tiepnhan === '1' || $this->da_tiepnhan === 1) {
            $query->andWhere(['can_ho.da_tiepnhan' => true]);
        } elseif ($this->da_tiepnhan === '0' || $this->da_tiepnhan === 0) {
            $query->andWhere(['or', ['can_ho.da_tiepnhan' => false], ['can_ho.da_tiepnhan' => null]]);
        }
        if ($this->qd_khong_sudung === '1' || $this->qd_khong_sudung === 1) {
            $query->andWhere(['can_ho.qd_khong_sudung' => true]);
        } elseif ($this->qd_khong_sudung === '0' || $this->qd_khong_sudung === 0) {
            $query->andWhere(['or', ['can_ho.qd_khong_sudung' => false], ['can_ho.qd_khong_sudung' => null]]);
        }
        if ($this->da_chon === '1' || $this->da_chon === 1) {
            $query->andWhere(['exists', (new \yii\db\Query())
                ->from('dot_canho')
                ->innerJoin('dot_dangky', 'dot_dangky.id = dot_canho.dot_id AND dot_dangky.status = 1')
                ->where('dot_canho.canho_id = can_ho.id')]);
        } elseif ($this->da_chon === '0' || $this->da_chon === 0) {
            $query->andWhere(['not exists', (new \yii\db\Query())
                ->from('dot_canho')
                ->innerJoin('dot_dangky', 'dot_dangky.id = dot_canho.dot_id AND dot_dangky.status = 1')
                ->where('dot_canho.canho_id = can_ho.id')]);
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
                'attribute' => 'ch_madinhdanh',
                'label' => 'Mã định danh căn hộ',
            ],
            [
                'attribute' => 'chungcu.ma_dinhdanh',
                'label' => 'Mã định danh chung cư',
            ],
            [
                'attribute' => 'chungcu.phuongxa.ten',
                'label' => 'Phường/Xã',
            ],
            [
                'attribute' => 'chungcu.ten_chungcu',
                'label' => 'Tên chung cư',
            ],
            [
                'attribute' => 'duan_dtc_ten',
                'label' => 'Dự án tái định cư',
                'value' => function($model) {
                    if ($model->duanBoithuong) {
                        return $model->duanBoithuong->ten;
                    }
                    return !empty($model->da_boithuong) 
                        ? $model->da_boithuong 
                        : (($model->chungcu && $model->chungcu->duan) ? $model->chungcu->duan->ten : '');
                }
            ],
            [
                'attribute' => 'chungcu.diachi',
                'label' => 'Địa chỉ chung cư',
            ],
            [
                'attribute' => 'khoi',
                'label' => 'Khối',
            ],
            [
                'attribute' => 'tang',
                'label' => 'Tầng',
            ],
            [
                'attribute' => 'sohieu_can',
                'label' => 'Mã căn hộ',
            ],
            [
                'attribute' => 'sophong_ngu',
                'label' => 'Số phòng ngủ',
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
                'attribute' => 'trangthai_loai',
                'label' => 'Hình thức HĐ',
                'value' => function($model) {
                    if ($model->trangthai_loai === 0 || $model->trangthai_loai === '0' || $model->trangthai_loai === null || $model->trangthai_loai === '') return 'Nhà ở Tái định cư';
                    if ($model->trangthai_loai == 1) return 'Đấu giá';
                    if ($model->trangthai_loai == 2) return 'Nhà ở xã hội';
                    return '';
                }
            ],
            [
                'attribute' => 'trangthai_dacbiet',
                'label' => 'Trường hợp đặc biệt',
                'value' => function($model) {
                    return $model->trangthai_dacbiet ? 'Có' : 'Không';
                }
            ],
            [
                'attribute' => 'duanDacbiet.ten',
                'label' => 'Dự án đặc thù',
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
                'attribute' => 'hinhthucbotri_id',
                'label' => 'Hình thức bố trí',
                'value' => function($model) {
                    return $model->hinhthucbotri ? $model->hinhthucbotri->ten : ($model->hinhthuc_botri ?: '');
                }
            ],
            [
                'attribute' => 'tiendo.ten',
                'label' => 'Tiến độ bố trí',
            ],
            [
                'attribute' => 'tinhtrangvatly.ten',
                'label' => 'Tình trạng căn hộ',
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
                    return CanHo::formatDateDisplay($model->ngay_tiepnhan);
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
                    return CanHo::formatDateDisplay($model->ngay_bangiao);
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
                'attribute' => 'thoi_han_su_dung',
                'label' => 'Thời hạn sử dụng',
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
                'label' => 'Mã căn hộ theo QĐ bố trí',
            ],
            [
                'attribute' => 'da_boithuong_id',
                'label' => 'Dự án bồi thường',
                'value' => function($model) {
                    return $model->duanBoithuong ? $model->duanBoithuong->ten : $model->da_boithuong;
                }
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
                    return CanHo::formatDateDisplay($model->ngay_hethan_botri);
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
                    return CanHo::formatDateDisplay($model->ngayqd_botri_bandau);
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
                    return CanHo::formatDateDisplay($model->ngayqd_botri_dieuchinh);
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
                    return CanHo::formatDateDisplay($model->ngay_hd);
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
                    return CanHo::formatDateDisplay($model->ngay_plhd);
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
                    return CanHo::formatDateDisplay($model->ngay_bbbg);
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
                    return CanHo::formatDateDisplay($model->ngay_bbtl);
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
                    return CanHo::formatDateDisplay($model->ngay_hd_huy);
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
                    return CanHo::formatDateDisplay($model->ngay_bbtl_huy);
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
                    return CanHo::formatDateDisplay($model->ngaysinh_ch1);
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
                    return CanHo::formatDateDisplay($model->cccd_ngaycap_ch1);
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
                    return CanHo::formatDateDisplay($model->ngaysinh_ch2);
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
                    return CanHo::formatDateDisplay($model->cccd_ngaycap_ch2);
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