<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\ResettlementProcess;
use app\modules\danhmuc\models\DmDuanDacbiet;
use app\modules\danhmuc\models\DmHinhthucbotri;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTiendobotri;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\danhmuc\models\DmTrangthaisudung;
use app\modules\auth\models\AuthUser;
use Yii;

/**
 * This is the model class for table "can_ho".
 *
 * @property int $id
 * @property int|null $chungcu_id Chung cư
 * @property string|null $sohieu_can Số phòng/mã căn hộ
 * @property string|null $tang Số tầng
 * @property float|null $dientich Diện tích căn hộ (m²)
 * @property int|null $sophong_ngu Số phòng ngủ
 * @property int|null $trangthaisudung_id Hình thức bố trí
 * @property int|null $trangthaiphaply_id Trạng thái pháp lý
 * @property float|null $giatri_hd Giá trị hợp đồng
 * @property int|null $nguoidan_id Người dân được bố trí
 * @property string|null $hinhanh Ảnh thực tế căn hộ
 * @property string|null $ghichu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 * @property int|null $tinhtrangvatly_id Tình trạng căn hộ
 * @property string|null $khoi Block/ Khối
 * @property string|null $ngay_tiepnhan Ngày đơn vị đang quản lý tiếp nhận
 * @property string|null $ngay_bangiao Ngày bàn giao cho người dân
 * @property string|null $dv_quanly Đơn vị hiện đang quản lý
 * @property string|null $quyetdinh Quyết định bố trí tái định cư
 * @property string|null $geom
 * @property string|null $dv_bangiao Đơn vị bàn giao
 * @property string|null $ch_madinhdanh Mã định danh căn hộ
 * @property string|null $dai Chiều dài
 * @property string|null $rong Chiều rộng
 * @property float|null $d_sotien_thu Số tiền đã thu
 * @property float|null $d_sotien_conlai Số tiền còn lại
 * @property bool|null $trangthai_capgiay Cấp giấy CNQSDĐ (Đã cấp/ Chưa cấp)
 * @property bool|null $trangthai_noptien Nộp tiền (Chưa nộp/ Đã nộp)
 * @property string|null $phap_ly_giao_quan_ly Pháp lý giao quản lý
 * @property string|null $don_vi_duoc_giao_quan_ly Đơn vị được giao quản lý
 * @property string|null $thoi_han_su_dung Thời hạn sử dụng
 * @property int|null $trangthai_loai Loại nhà ở (0: Tái định cư, 1: Đấu giá, 2: Nhà ở xã hội)
 * @property bool|null $trangthai_dacbiet Căn hộ thuộc dự án đặc biệt
 * @property bool|null $trangthai_boctham Bốc thăm
 * @property int|null $dacbiet_id Dự án đặc biệt (dm_duan_dacbiet)
 * @property string|null $ma_qd_botri Mã căn hộ theo QĐ bố trí
 * @property string|null $da_boithuong Dự án bồi thường
 * @property int|null $da_boithuong_id Dự án bồi thường (duan_dtc.id)
 * @property string|null $soqd_botri_bandau Số Quyết định bố trí ban đầu
 * @property string|null $ngayqd_botri_bandau Ngày Quyết định bố trí ban đầu
 * @property string|null $noiqd_botri_bandau Ủy ban Quận/phường bố trí ban đầu
 * @property string|null $soqd_botri_dieuchinh Số Quyết định bố trí điều chỉnh
 * @property string|null $ngayqd_botri_dieuchinh Ngày Quyết định bố trí điều chỉnh
 * @property string|null $noiqd_botri_dieuchinh Ủy ban Quận/phường bố trí điều chỉnh
 * @property string|null $thoihan_sudung Thời hạn sử dụng/ trả góp/tạm cư
 * @property string|null $ngay_hethan_botri Ngày hết hạn bố trí
 * @property string|null $hinhthuc_botri Hình thức bố trí
 * @property string|null $so_hd Số Hợp đồng
 * @property string|null $ngay_hd Ngày ký Hợp đồng
 * @property float|null $tong_hd_bandau Tổng giá trị Hợp đồng ban đầu
 * @property float|null $tong_hd_dieuchinh_goc Tổng giá trị Hợp đồng điều chỉnh theo giá gốc (nếu có)
 * @property float|null $tong_hd_dieuchinh_lai Tổng giá trị Hợp đồng điều chỉnh đã bao gồm tiền lãi (nếu có)
 * @property float|null $tien_hd_landau Đã thu lần đầu theo Hợp đồng (ban đầu)
 * @property float|null $tien_hd_conlai Số tiền còn lại theo hợp đồng (ban đầu)
 * @property bool|null $banve_raso Đã có/Người dân đã nộp bản vẽ để ra sổ
 * @property bool|null $hd_tragop HĐ chuyển từ hình thức tạm cư sang trả góp
 * @property string|null $chuho_1 Chủ hộ 1
 * @property string|null $sdt_ch1 Số điện thoại
 * @property string|null $ngaysinh_ch1 Ngày sinh
 * @property string|null $cccd_ch1 Số CCCD
 * @property string|null $cccd_ngaycap_ch1 Ngày cấp CCCD
 * @property string|null $cccd_noicap_ch1 Nơi cấp CCCD
 * @property string|null $chuho_2 Chủ hộ 2
 * @property string|null $ngaysinh_ch2 Ngày sinh
 * @property string|null $cccd_ch2 Số CCCD
 * @property string|null $cccd_ngaycap_ch2 Ngày cấp CCCD
 * @property string|null $cccd_noicap_ch2 Nơi cấp CCCD
 * @property string|null $nguoi_uyquyen Người được Ủy Quyền
 * @property string|null $sdt_uyquyen Số điện thoại người được Ủy quyền
 * @property string|null $so_plhd Số phụ lục HĐ
 * @property string|null $ngay_plhd Ngày ký phụ lục HĐ
 * @property string|null $so_bbtl Số biên bản thanh lý
 * @property string|null $ngay_bbtl Ngày ký biên bản thanh lý
 * @property string|null $cv_thuly Chuyên viên thụ lý
 * @property string|null $cv_giu_hs Chuyên viên giữ hồ sơ
 * @property string|null $tinhtrang_hs Tình Trạng hồ sơ
 * @property string|null $so_hd_huy Số Hợp đồng đã hủy/bị thay thế
 * @property string|null $ngay_hd_huy Ngày ký Hợp đồng đã hủy/bị thay thế
 * @property string|null $so_bbtl_huy Số BBTL đã hủy/bị thay thế
 * @property string|null $ngay_bbtl_huy Ngày ký BBTL đã hủy/bị thay thế
 * @property string|null $so_bbbg Số biên bản bàn giao
 * @property string|null $ngay_bbbg Ngày ký biên bản bàn giao
 *
 * @property ChungCu $chungcu
 * @property HoDan $nguoidan
 * @property ResettlementProcess[] $resettlementProcesses
 * @property DmTiendobotri $tiendo
 * @property DmTinhtrangVatly $tinhtrangvatly
 * @property DmPhaply $trangthaiphaply
 * @property DmTrangthaisudung $trangthaisudung
 * @property DmDuanDacbiet $duanDacbiet
 * @property DuanDtc $duanBoithuong
 */
class CanHo extends \app\modules\base\BaseModel
{

    public $file_attach;
    public $doc_file_attach;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'can_ho';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file_attach'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, gif, webp, bmp, svg', 'mimeTypes' => 'image/*', 'maxFiles' => 20, 'wrongExtension' => 'Chỉ cho phép tải lên file hình ảnh (png, jpg, jpeg, gif, webp).', 'wrongMimeType' => 'File không đúng định dạng hình ảnh.'],
            [['doc_file_attach'], 'file', 'skipOnEmpty' => true, 'extensions' => 'pdf, doc, docx, xls, xlsx, ppt, pptx, txt, zip, rar, 7z, png, jpg, jpeg, webp', 'maxFiles' => 20],
            [['chungcu_id'], 'required', 'when' => function($model) { return $model->isNewRecord; }, 'message' => 'Vui lòng chọn Chung cư.'],
            [['sohieu_can', 'tiendo_id'], 'required', 'message' => 'Vui lòng chọn {attribute}.'],
            [['tiendo_id'], 'default', 'value' => 1],
            [['chungcu_id', 'sohieu_can', 'tang', 'dientich', 'sophong_ngu', 'trangthaisudung_id','hinhthucbotri_id','trangthaiphaply_id', 'giatri_hd', 'nguoidan_id', 'hinhanh', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'tinhtrangvatly_id', 'khoi', 'ngay_tiepnhan', 'ngay_bangiao', 'dv_quanly', 'quyetdinh', 'geom', 'dv_bangiao', 'ch_madinhdanh', 'dai', 'rong', 'd_sotien_thu', 'd_sotien_conlai', 'trangthai_capgiay', 'trangthai_noptien', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'thoi_han_su_dung', 'tiendo_id', 'trangthai_loai', 'trangthai_dacbiet', 'dacbiet_id','trangthai_boctham', 'ma_qd_botri', 'da_boithuong', 'soqd_botri_bandau', 'ngayqd_botri_bandau', 'noiqd_botri_bandau', 'soqd_botri_dieuchinh', 'ngayqd_botri_dieuchinh', 'noiqd_botri_dieuchinh', 'thoihan_sudung', 'ngay_hethan_botri', 'hinhthuc_botri', 'so_hd', 'ngay_hd', 'tong_hd_bandau', 'tong_hd_dieuchinh_goc', 'tong_hd_dieuchinh_lai', 'tien_hd_landau', 'tien_hd_conlai', 'banve_raso', 'hd_tragop', 'chuho_1', 'sdt_ch1', 'ngaysinh_ch1', 'cccd_ch1', 'cccd_ngaycap_ch1', 'cccd_noicap_ch1', 'chuho_2', 'ngaysinh_ch2', 'cccd_ch2', 'cccd_ngaycap_ch2', 'cccd_noicap_ch2', 'nguoi_uyquyen', 'sdt_uyquyen', 'so_plhd', 'ngay_plhd', 'so_bbtl', 'ngay_bbtl', 'cv_thuly', 'cv_giu_hs', 'tinhtrang_hs', 'so_hd_huy', 'ngay_hd_huy', 'so_bbtl_huy', 'ngay_bbtl_huy', 'so_bbbg', 'ngay_bbbg'], 'default', 'value' => null],
            [['chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'hinhthucbotri_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'tiendo_id', 'dacbiet_id', 'trangthai_loai', 'da_boithuong_id'], 'default', 'value' => null],
            [['chungcu_id', 'sophong_ngu', 'trangthaisudung_id', 'hinhthucbotri_id', 'trangthaiphaply_id', 'nguoidan_id', 'status', 'created_by', 'updated_by', 'tinhtrangvatly_id', 'tiendo_id', 'dacbiet_id', 'trangthai_loai', 'da_boithuong_id'], 'integer'],
            [['dientich', 'giatri_hd', 'd_sotien_thu', 'd_sotien_conlai', 'tong_hd_bandau', 'tong_hd_dieuchinh_goc', 'tong_hd_dieuchinh_lai', 'tien_hd_landau', 'tien_hd_conlai'], 'number'],
            [['hinhanh', 'ghichu', 'geom', 'dv_bangiao'], 'string'],
            [['created_at', 'updated_at', 'ngay_boctham', 'huy_qd_at', 'huy_qd_by', 'chuyen_hd_at', 'chuyen_hd_by', 'qd_banhanh_px_id', 'qd_banhanh_by', 'qd_banhanh_at', 'ban_giao_at', 'ban_giao_by'], 'safe'],
            [[
                'ngay_tiepnhan',
                'ngay_bangiao',
                'ngayqd_botri_bandau',
                'ngayqd_botri_dieuchinh',
                'ngay_hethan_botri',
                'ngay_hd',
                'ngaysinh_ch1',
                'cccd_ngaycap_ch1',
                'ngaysinh_ch2',
                'cccd_ngaycap_ch2',
                'ngay_plhd',
                'ngay_bbtl',
                'ngay_hd_huy',
                'ngay_bbtl_huy',
                'ngay_bbbg',
                'ngay_qd_huy_botri'
            ], 'validateDateAttribute'],
            [['trangthai_capgiay', 'trangthai_noptien', 'trangthai_dacbiet','trangthai_boctham', 'banve_raso', 'hd_tragop', 'da_tiepnhan', 'qd_khong_sudung', 'da_chuyen_hd'], 'boolean'],
            [['so_qd_huy_botri'], 'string', 'max' => 255],
            [['lydo_huy_botri'], 'string'],
            [['sohieu_can', 'tang', 'khoi', 'dv_quanly', 'quyetdinh', 'ch_madinhdanh', 'dai', 'rong', 'phap_ly_giao_quan_ly', 'don_vi_duoc_giao_quan_ly', 'thoi_han_su_dung', 'ma_qd_botri', 'da_boithuong', 'soqd_botri_bandau', 'noiqd_botri_bandau', 'soqd_botri_dieuchinh', 'ngayqd_botri_dieuchinh', 'noiqd_botri_dieuchinh', 'thoihan_sudung', 'hinhthuc_botri', 'so_hd', 'chuho_1', 'sdt_ch1', 'cccd_ch1', 'cccd_noicap_ch1', 'chuho_2', 'cccd_ch2', 'cccd_ngaycap_ch2', 'cccd_noicap_ch2', 'nguoi_uyquyen', 'sdt_uyquyen', 'so_plhd', 'ngay_plhd', 'so_bbtl', 'ngay_bbtl', 'cv_thuly', 'cv_giu_hs', 'tinhtrang_hs', 'so_hd_huy', 'ngay_hd_huy', 'so_bbtl_huy', 'ngay_bbtl_huy', 'so_bbbg', 'ngay_bbbg'], 'string', 'max' => 255],
            [['ch_madinhdanh'], 'unique', 'skipOnEmpty' => true, 'message' => 'Mã định danh căn hộ đã tồn tại.'],
            [['chungcu_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChungCu::class, 'targetAttribute' => ['chungcu_id' => 'id']],
            [['trangthaiphaply_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmPhaply::class, 'targetAttribute' => ['trangthaiphaply_id' => 'id']],
            [['tiendo_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTiendobotri::class, 'targetAttribute' => ['tiendo_id' => 'id']],
            [['tinhtrangvatly_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTinhtrangVatly::class, 'targetAttribute' => ['tinhtrangvatly_id' => 'id']],
            [['trangthaisudung_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTrangthaisudung::class, 'targetAttribute' => ['trangthaisudung_id' => 'id']],
            [['hinhthucbotri_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmHinhthucbotri::class, 'targetAttribute' => ['hinhthucbotri_id' => 'id']],
            [['nguoidan_id'], 'exist', 'skipOnError' => true, 'targetClass' => HoDan::class, 'targetAttribute' => ['nguoidan_id' => 'id']],
            [['dacbiet_id'], 'exist', 'skipOnError' => true, 'skipOnEmpty' => true, 'targetClass' => DmDuanDacbiet::class, 'targetAttribute' => ['dacbiet_id' => 'id']],
            [['da_boithuong_id'], 'exist', 'skipOnError' => true, 'skipOnEmpty' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['da_boithuong_id' => 'id']],
        ];
    }

    /**
     * Validates date attributes in dd/mm/yyyy or yyyy-mm-dd format.
     */
    public function validateDateAttribute($attribute, $params)
    {
        $value = $this->$attribute;
        if ($value === null || $value === '') {
            return;
        }

        if (is_string($value) && preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $value)) {
            $parts = explode('/', $value);
            if (!checkdate((int)$parts[1], (int)$parts[0], (int)$parts[2])) {
                $this->addError($attribute, $this->getAttributeLabel($attribute) . ' không hợp lệ (ngày/tháng không tồn tại).');
            }
        } elseif (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $parts = explode('-', $value);
            if (!checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                $this->addError($attribute, $this->getAttributeLabel($attribute) . ' không hợp lệ.');
            }
        } else {
            $this->addError($attribute, $this->getAttributeLabel($attribute) . ' phải có định dạng dd/mm/yyyy.');
        }
    }

    /**
     * Safely formats date string for form field display without throwing exceptions on invalid inputs.
     * @param string|null $value
     * @return string
     */
    public static function formatDateDisplay($value)
    {
        if ($value === null || $value === '') {
            return '';
        }
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $parts = explode('-', $value);
            if (checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                return sprintf('%02d/%02d/%04d', (int)$parts[2], (int)$parts[1], (int)$parts[0]);
            }
        }
        return (string)$value;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'chungcu_id' => 'Chung cư',
            'sohieu_can' => 'Mã căn',
            'tang' => 'Tầng',
            'dientich' => 'Diện tích (m²)',
            'sophong_ngu' => 'Số phòng ngủ',
            'trangthaisudung_id' => 'Trạng thái sử dụng',
            'trangthaiphaply_id' => 'Trạng thái pháp lý',
            'giatri_hd' => 'Giá trị HĐ',
            'nguoidan_id' => 'Người dân được bố trí',
            'hinhanh' => 'Ảnh thực tế căn hộ',
            'ghichu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'tinhtrangvatly_id' => 'Tình trạng kỹ thuật',
            'khoi' => 'Khối',
            'ngay_tiepnhan' => 'Ngày đơn vị đang quản lý tiếp nhận',
            'ngay_bangiao' => 'Ngày bàn giao cho người dân',
            'dv_quanly' => 'Đơn vị hiện đang quản lý',
            'quyetdinh' => 'Quyết định bố trí TĐC/tạm cư',
            'geom' => 'Geom',
            'dv_bangiao' => 'Đơn vị bàn giao cho người dân',
            'ch_madinhdanh' => 'Mã định danh căn hộ',
            'dai' => 'Chiều dài',
            'rong' => 'Chiều rộng',
            'd_sotien_thu' => 'Đã thu lần đầu theo HĐ',
            'd_sotien_conlai' => 'Còn lại theo HĐ',
            'trangthai_capgiay' => 'Cấp giấy CNQSDĐ (Đã cấp/ Chưa cấp)',
            'trangthai_noptien' => 'Nộp tiền (Chưa nộp/ Đã nộp)',
            'phap_ly_giao_quan_ly' => 'Pháp lý giao quản lý',
            'don_vi_duoc_giao_quan_ly' => 'Đơn vị được giao quản lý',
            'thoi_han_su_dung' => 'Thời hạn sử dụng/ trả góp/tạm cư',
            'tiendo_id' => 'Tiến độ bố trí',
            'trangthai_loai' => 'Loại hình',
            'hinhthucbotri_id' => 'Hình thức bố trí',
            'trangthai_dacbiet' => 'Trường hợp đặc biệt',
            'trangthai_boctham' => 'Tình trạng bốc thăm',
            'dacbiet_id' => 'Dự án đặc thù',
            'ma_qd_botri' => 'Mã căn hộ theo QĐ bố trí',
            'da_boithuong' => 'Dự án bồi thường',
            'da_boithuong_id' => 'Dự án bồi thường',
            'soqd_botri_bandau' => 'Số Quyết định bố trí ban đầu',
            'ngayqd_botri_bandau' => 'Ngày Quyết định bố trí ban đầu',
            'noiqd_botri_bandau' => 'Ủy ban Quận/phường bố trí ban đầu',
            'soqd_botri_dieuchinh' => 'Số Quyết định bố trí điều chỉnh',
            'ngayqd_botri_dieuchinh' => 'Ngày Quyết định bố trí điều chỉnh',
            'noiqd_botri_dieuchinh' => 'Ủy ban Quận/phường bố trí điều chỉnh',
            'thoihan_sudung' => 'Thời hạn sử dụng/ trả góp/tạm cư',
            'ngay_hethan_botri' => 'Ngày hết hạn bố trí',
            'hinhthuc_botri' => 'Hình thức bố trí',
            'so_hd' => 'Số Hợp đồng',
            'ngay_hd' => 'Ngày ký Hợp đồng',
            'tong_hd_bandau' => 'Tổng giá trị Hợp đồng ban đầu',
            'tong_hd_dieuchinh_goc' => 'Tổng giá trị Hợp đồng điều chỉnh theo giá gốc (nếu có)',
            'tong_hd_dieuchinh_lai' => 'Tổng giá trị Hợp đồng điều chỉnh đã bao gồm tiền lãi (nếu có)',
            'tien_hd_landau' => 'Đã thu lần đầu theo Hợp đồng (ban đầu)',
            'tien_hd_conlai' => 'Số tiền còn lại theo hợp đồng (ban đầu)',
            'banve_raso' => 'Đã có/Người dân đã nộp bản vẽ để ra sổ',
            'hd_tragop' => 'Thay đổi hình thức bố trí',
            'chuho_1' => 'Chủ hộ 1',
            'sdt_ch1' => 'Số điện thoại',
            'ngaysinh_ch1' => 'Ngày sinh',
            'cccd_ch1' => 'Số CCCD',
            'cccd_ngaycap_ch1' => 'Ngày cấp CCCD',
            'cccd_noicap_ch1' => 'Nơi cấp CCCD',
            'chuho_2' => 'Chủ hộ 2',
            'ngaysinh_ch2' => 'Ngày sinh',
            'cccd_ch2' => 'Số CCCD',
            'cccd_ngaycap_ch2' => 'Ngày cấp CCCD',
            'cccd_noicap_ch2' => 'Nơi cấp CCCD',
            'nguoi_uyquyen' => 'Người được Ủy Quyền',
            'sdt_uyquyen' => 'Số điện thoại người được Ủy quyền',
            'so_plhd' => 'Số phụ lục HĐ',
            'ngay_plhd' => 'Ngày ký phụ lục HĐ',
            'so_bbtl' => 'Số biên bản thanh lý',
            'ngay_bbtl' => 'Ngày ký biên bản thanh lý',
            'cv_thuly' => 'Chuyên viên thụ lý',
            'cv_giu_hs' => 'Chuyên viên giữ hồ sơ',
            'tinhtrang_hs' => 'Tình Trạng hồ sơ',
            'so_hd_huy' => 'Số Hợp đồng đã hủy/bị thay thế',
            'ngay_hd_huy' => 'Ngày ký Hợp đồng đã hủy/bị thay thế',
            'so_bbtl_huy' => 'Số BBTL đã hủy/bị thay thế',
            'ngay_bbtl_huy' => 'Ngày ký BBTL đã hủy/bị thay thế',
            'so_bbbg' => 'Số biên bản bàn giao',
            'ngay_bbbg' => 'Ngày ký biên bản bàn giao',
            'da_tiepnhan' => 'TT QLN&GĐXD đã tiếp nhận',
            'ngay_boctham' => 'Thời điểm bốc thăm',
            'qd_khong_sudung' => 'QĐ bố trí không sử dụng nữa',
            'so_qd_huy_botri' => 'Số QĐ/VB không sử dụng bố trí',
            'ngay_qd_huy_botri' => 'Ngày QĐ/VB hủy bố trí',
            'lydo_huy_botri' => 'Lý do không sử dụng nữa',
        ];
    }

     /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $dateAttributes = [
                'ngay_tiepnhan',
                'ngay_bangiao',
                'ngayqd_botri_bandau',
                'ngayqd_botri_dieuchinh',
                'ngay_hethan_botri',
                'ngay_hd',
                'ngaysinh_ch1',
                'cccd_ngaycap_ch1',
                'ngaysinh_ch2',
                'cccd_ngaycap_ch2',
                'ngay_plhd',
                'ngay_bbtl',
                'ngay_hd_huy',
                'ngay_bbtl_huy',
                'ngay_bbbg',
                'ngay_qd_huy_botri'
            ];
            foreach ($dateAttributes as $attr) {
                if (isset($this->$attr) && $this->$attr !== '' && $this->$attr !== null) {
                    if (is_string($this->$attr) && strpos($this->$attr, '/') !== false) {
                        $parts = explode('/', $this->$attr);
                        if (count($parts) === 3 && checkdate((int)$parts[1], (int)$parts[0], (int)$parts[2])) {
                            $this->$attr = sprintf('%04d-%02d-%02d', (int)$parts[2], (int)$parts[1], (int)$parts[0]);
                        } else {
                            $this->$attr = null;
                        }
                    } elseif (is_string($this->$attr) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->$attr)) {
                        $parts = explode('-', $this->$attr);
                        if (!checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                            $this->$attr = null;
                        }
                    } else {
                        $this->$attr = null;
                    }
                } else {
                    $this->$attr = null;
                }
            }
            if (isset($this->trangthai_dacbiet) && !$this->trangthai_dacbiet) {
                $this->dacbiet_id = null;
            }
            if (!empty($this->ngay_tiepnhan)) {
                $this->da_tiepnhan = true;
            } else {
                $this->da_tiepnhan = in_array($this->da_tiepnhan, [true, 't', 1, '1'], true);
            }
            $this->qd_khong_sudung = in_array($this->qd_khong_sudung, [true, 't', 1, '1'], true);
            return true;
        }
        return false;
    }

    /**
     * Gets query for [[Chungcu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChungcu()
    {
        return $this->hasOne(ChungCu::class, ['id' => 'chungcu_id']);
    }

    /**
     * Gets query for [[Nguoidan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNguoidan()
    {
        return $this->hasOne(HoDan::class, ['id' => 'nguoidan_id']);
    }

    /**
     * Gets query for [[ResettlementProcesses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResettlementProcesses()
    {
        return $this->hasMany(ResettlementProcess::class, ['canho_id' => 'id']);
    }

    /**
     * Gets query for [[Tiendo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChuHos()
    {
        return $this->hasMany(ChuHo::class, ['canho_id' => 'id'])->where(['status' => 1])->orderBy(['id' => SORT_ASC]);
    }

    public function getTiendo()
    {
        return $this->hasOne(DmTiendobotri::class, ['id' => 'tiendo_id']);
    }

    /**
     * Gets query for [[Tinhtrangvatly]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTinhtrangvatly()
    {
        return $this->hasOne(DmTinhtrangVatly::class, ['id' => 'tinhtrangvatly_id']);
    }

    /**
     * Gets query for [[Trangthaiphaply]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrangthaiphaply()
    {
        return $this->hasOne(DmPhaply::class, ['id' => 'trangthaiphaply_id']);
    }

    /**
     * Gets query for [[Trangthaisudung]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrangthaisudung()
    {
        return $this->hasOne(DmTrangthaisudung::class, ['id' => 'trangthaisudung_id']);
    }

    /**
     * Gets query for [[Hinhthucbotri]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHinhthucbotri()
    {
        return $this->hasOne(DmHinhthucbotri::class, ['id' => 'hinhthucbotri_id']);
    }

    /**
     * Gets query for [[DuanDacbiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuanDacbiet()
    {
        return $this->hasOne(DmDuanDacbiet::class, ['id' => 'dacbiet_id']);
    }

    /**
     * Gets query for [[DuanBoithuong]] (duan_dtc).
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuanBoithuong()
    {
        return $this->hasOne(DuanDtc::class, ['id' => 'da_boithuong_id']);
    }

    /**
     * Gets query for [[CreatedUser]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedUser()
    {
        return $this->hasOne(AuthUser::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[UpdatedUser]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedUser()
    {
        return $this->hasOne(AuthUser::class, ['id' => 'updated_by']);
    }

    /**
     * Alias getter for [[ch_madinhdanh]]
     */
    public function getMa_dinhdanh()
    {
        return $this->ch_madinhdanh;
    }

    /**
     * Alias setter for [[ch_madinhdanh]]
     */
    public function setMa_dinhdanh($value)
    {
        $this->ch_madinhdanh = $value;
    }

    /**
     * Danh sách Quyết định bố trí tái định cư (ban đầu và điều chỉnh/bổ sung).
     */
    public function getQdDieuChinhs()
    {
        return $this->hasMany(QdBotriDieuchinh::class, ['object_id' => 'id'])
            ->andOnCondition(['object_type' => QdBotriDieuchinh::TYPE_CAN_HO, 'status' => 1])
            ->with(['files'])
            ->orderBy(['is_bandau' => SORT_DESC, 'id' => SORT_ASC]);
    }

    /**
     * Danh sách file QĐ hủy / không sử dụng bố trí (Mục 3).
     */
    public function getQdHuyFiles()
    {
        return \app\modules\commons\models\SysFiles::find()
            ->where(['object_id' => $this->id])
            ->andWhere(['object_type' => [static::class, 'app\modules\quanly\models\CanHo', 'CanHo']])
            ->andWhere(['group_code' => 'QD_HUY_BOTRI'])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    /**
     * Danh sách file minh chứng bốc thăm.
     */
    public function getBocThamFiles()
    {
        return \app\modules\commons\models\SysFiles::find()
            ->where(['object_id' => $this->id])
            ->andWhere(['object_type' => [static::class, 'app\modules\quanly\models\CanHo', 'CanHo']])
            ->andWhere(['group_code' => 'BOCTHAM_FILE'])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    /**
     * Danh sách file Hợp đồng & Bàn giao.
     */
    public function getHopDongFiles()
    {
        return \app\modules\commons\models\SysFiles::find()
            ->where(['object_id' => $this->id])
            ->andWhere(['object_type' => [static::class, 'app\modules\quanly\models\CanHo', 'CanHo']])
            ->andWhere(['group_code' => 'HOP_DONG_FILE'])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    /**
     * Phường/Xã đã ban hành QĐ bố trí.
     */
    public function getQdBanHanhPhuongXa()
    {
        return $this->hasOne(\app\modules\commons\models\Phuongxa::class, ['id' => 'qd_banhanh_px_id']);
    }

}
