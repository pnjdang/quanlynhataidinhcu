<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;

use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\DotDangky;

class GeminiController extends Controller
{
    /**
     * Tắt kiểm tra CSRF cho Action này vì gọi từ fetch API bên ngoài form Yii2
     * (Hoặc bạn có thể truyền CSRF token trong header của fetch request)
     */
    public $enableCsrfValidation = false;

    /**
     * Cấu hình chỉ cho phép phương thức POST
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'proxy' => ['POST'],
                ],
            ],
        ];
    }

    public function actionProxy()
    {
        // Thiết lập format trả về là JSON
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Lấy dữ liệu JSON raw từ body request
        $input = json_decode(Yii::$app->request->getRawBody(), true);
        $prompt = $input['prompt'] ?? '';
        $systemInstructionParam = $input['systemInstruction'] ?? '';

        // Lấy cấu hình Gemini từ params.php
        $geminiConfig = Yii::$app->params['gemini'] ?? [];
        $apiKey = $geminiConfig['apiKey'] ?? '';

        if (empty($apiKey)) {
            return [
                'error' => true,
                'message' => 'Hệ thống chưa cấu hình Gemini API Key trong config/params.php'
            ];
        }

        // Lấy dữ liệu thống kê thời gian thực từ Database
        $statsInfo = "";
        try {
            $countChungCu = (new \yii\db\Query())->from('chung_cu')->where(['status' => 1])->count();
            $countCanHo = (new \yii\db\Query())->from('can_ho')->where(['status' => 1])->count();
            
            // Nếu bảng can_ho rỗng, dùng tổng tongso_can từ chung_cu
            if ($countCanHo == 0) {
                $countCanHo = (new \yii\db\Query())->from('chung_cu')->where(['status' => 1])->sum('tongso_can') ?? 0;
            }

            $countCanHoDaBanGiao = (new \yii\db\Query())->from('can_ho')->where(['status' => 1, 'tiendo_id' => 2])->count();
            $countCanHoDaBoTri = (new \yii\db\Query())->from('can_ho')->where(['status' => 1, 'tiendo_id' => 3])->count();
            $countCanHoChuaBoTri = max(0, $countCanHo - ($countCanHoDaBanGiao + $countCanHoDaBoTri));

            $countKhuTdc = (new \yii\db\Query())->from('khu_tdc')->where(['status' => 1])->count();
            $countNenDat = (new \yii\db\Query())->from('nen_dat')->where(['status' => 1])->count();
            $countNenDatDaBanGiao = (new \yii\db\Query())->from('nen_dat')->where(['status' => 1, 'tiendo_id' => 2])->count();
            $countNenDatDaBoTri = (new \yii\db\Query())->from('nen_dat')->where(['status' => 1, 'tiendo_id' => 3])->count();
            $countNenDatChuaBoTri = max(0, $countNenDat - ($countNenDatDaBanGiao + $countNenDatDaBoTri));

            $countDuanDtc = (new \yii\db\Query())->from('duan_dtc')->where(['status' => 1])->count();
            $sumSoHoAnhHuong = (new \yii\db\Query())->from('duan_dtc')->where(['status' => 1])->sum('soho_anhhuong') ?? 0;
            $sumNhuCauCanHo = (new \yii\db\Query())->from('dot_dangky')->where(['status' => 1])->sum('nhucau_canho') ?? 0;
            $sumNhuCauNenDat = (new \yii\db\Query())->from('dot_dangky')->where(['status' => 1])->sum('nhucau_nendat') ?? 0;

            $countHoSoDangKy = (new \yii\db\Query())->from('resettlement_process')->where(['status' => 'awaitingApproval'])->count();
            $countHoSoDaPheDuyet = (new \yii\db\Query())->from('resettlement_process')->where(['status' => 'approved'])->count();
            $countHoSoDangXuLy = (new \yii\db\Query())->from('resettlement_process')->where(['status' => 'inProgress'])->count();
            $countHoSoTuChoi = (new \yii\db\Query())->from('resettlement_process')->where(['status' => 'Cancelled'])->count();

            // Thống kê chi tiết từng chung cư kèm mã định danh và danh sách căn hộ
            $chungCuStatsList = "";
            try {
                $chungCuList = (new \yii\db\Query())
                    ->select([
                        'cc.id',
                        'cc.ten_chungcu',
                        'cc.ma_dinhdanh',
                        'COUNT(ch.id) AS tong_can',
                        'SUM(CASE WHEN ch.tiendo_id = 2 THEN 1 ELSE 0 END) AS da_bangiao',
                        'SUM(CASE WHEN ch.tiendo_id = 3 THEN 1 ELSE 0 END) AS da_botri',
                        'SUM(CASE WHEN ch.tiendo_id IN (1,4) OR ch.tiendo_id IS NULL THEN 1 ELSE 0 END) AS chua_ky_chua_botri'
                    ])
                    ->from('chung_cu cc')
                    ->leftJoin('can_ho ch', 'ch.chungcu_id = cc.id AND ch.status = 1')
                    ->where(['cc.status' => 1])
                    ->groupBy(['cc.id', 'cc.ten_chungcu', 'cc.ma_dinhdanh'])
                    ->all();

                foreach ($chungCuList as $item) {
                    $maDinhDanhStr = !empty($item['ma_dinhdanh']) ? " (Mã định danh: {$item['ma_dinhdanh']})" : "";
                    
                    // Lấy danh sách chi tiết tất cả căn hộ của chung cư này từ DB kèm trạng thái (chỉ lấy status = 1)
                    $allCanHoList = (new \yii\db\Query())
                        ->select(['id', 'sohieu_can', 'ch_madinhdanh', 'ma_qd_botri', 'khoi', 'tang', 'dientich', 'tiendo_id'])
                        ->from('can_ho')
                        ->where(['chungcu_id' => $item['id'], 'status' => 1])
                        ->limit(50)
                        ->all();
                    
                    $canHoDetailsStr = "";
                    if (!empty($allCanHoList)) {
                        $canHoArr = [];
                        foreach ($allCanHoList as $can) {
                            $tenCan = !empty($can['sohieu_can']) ? $can['sohieu_can'] 
                                    : (!empty($can['ch_madinhdanh']) ? $can['ch_madinhdanh'] 
                                    : (!empty($can['ma_qd_botri']) ? $can['ma_qd_botri'] : "Căn #" . $can['id']));

                            $blockInfo = !empty($can['khoi']) ? "Block {$can['khoi']}" : "";
                            $tangInfo = !empty($can['tang']) ? "Tầng {$can['tang']}" : "";
                            $dtInfo = !empty($can['dientich']) ? "{$can['dientich']}m²" : "";
                            
                            $trangThaiStr = "Chưa ký HĐ/Trống";
                            if (isset($can['tiendo_id'])) {
                                if ($can['tiendo_id'] == 2) $trangThaiStr = "Đã bàn giao";
                                elseif ($can['tiendo_id'] == 3) $trangThaiStr = "Đã bố trí";
                            }

                            $locationStr = implode(' - ', array_filter([$blockInfo, $tangInfo]));
                            $extraStr = implode(', ', array_filter([$locationStr, $dtInfo, "TT: $trangThaiStr"]));
                            $canHoArr[] = $tenCan . (!empty($extraStr) ? " ($extraStr)" : "");
                        }

                        $canHoDetailsStr = "\n  + DANH SÁCH CĂN HỘ TRONG DB (" . count($canHoArr) . " căn): " . implode('; ', $canHoArr);
                    } else {
                        $canHoDetailsStr = "\n  + Chưa có dữ liệu bảng căn hộ (can_ho) được liên kết với chung cư này trong cơ sở dữ liệu.";
                    }

                    $chungCuStatsList .= "- Chung cư {$item['ten_chungcu']}{$maDinhDanhStr}: Tổng {$item['tong_can']} căn (Đã bàn giao: {$item['da_bangiao']}, Đã bố trí: {$item['da_botri']}, Chưa ký HĐ/Trống: {$item['chua_ky_chua_botri']}){$canHoDetailsStr}\n";
                }
            } catch (\Throwable $eCc) {
                Yii::error("ChungCuStats query error: " . $eCc->getMessage());
            }

            // Thống kê Hợp đồng / Hồ sơ theo Quý / Năm (Tương thích PostgreSQL & MySQL)
            $hopDongStatsList = "";
            try {
                $hopDongStats = (new \yii\db\Query())
                    ->select([
                        'EXTRACT(YEAR FROM updated_at) AS nam',
                        'EXTRACT(QUARTER FROM updated_at) AS quy',
                        'COUNT(*) AS so_luong'
                    ])
                    ->from('resettlement_process')
                    ->where(['status' => ['contractSigning', 'completed', 'approved']])
                    ->andWhere(['IS NOT', 'updated_at', null])
                    ->groupBy([new \yii\db\Expression('EXTRACT(YEAR FROM updated_at)'), new \yii\db\Expression('EXTRACT(QUARTER FROM updated_at)')])
                    ->orderBy(['nam' => SORT_DESC, 'quy' => SORT_DESC])
                    ->all();

                foreach ($hopDongStats as $item) {
                    $hopDongStatsList .= "- Quý {$item['quy']} năm {$item['nam']}: Đã ký {$item['so_luong']} Hợp đồng\n";
                }
            } catch (\Throwable $eHd) {
                Yii::error("HopDongStats query error: " . $eHd->getMessage());
            }

            $statsInfo = "
DỮ LIỆU THỐNG KÊ CHÍNH THỨC CỦA HỆ THỐNG TÁI ĐỊNH CƯ (DÙNG ĐỂ TRẢ LỜI CÂU HỎI):
1. Quỹ Căn Hộ Chung Cư Tổng Quan:
- TỔNG SỐ CHUNG CƯ (Tòa nhà / Dự án chung cư): {$countChungCu} chung cư.
- TỔNG SỐ CĂN HỘ (Tổng số phòng/căn hộ): {$countCanHo} căn hộ.
  + Số căn hộ đã bàn giao: {$countCanHoDaBanGiao} căn.
  + Số căn hộ đã có quyết định bố trí: {$countCanHoDaBoTri} căn.
  + Số căn hộ chưa bố trí / còn trống / chưa ký HĐ: {$countCanHoChuaBoTri} căn.

2. Chi Tiết Từng Chung Cư (Dữ Liệu Thực Tế Mã Căn Hộ Chưa Ký HĐ / Trống / Đã bàn giao):
{$chungCuStatsList}

3. Quỹ Nền Đất Tái Định Cư:
- Tổng số khu TĐC: {$countKhuTdc}
- Tổng số nền đất: {$countNenDat} (Đã bàn giao: {$countNenDatDaBanGiao}, Đã có QĐ bố trí: {$countNenDatDaBoTri}, Trống/Chưa bố trí: {$countNenDatChuaBoTri})

4. Dự Án & Nhu Cầu TĐC:
- Số dự án ĐTC / Giải tỏa: {$countDuanDtc}
- Số hộ dân bị ảnh hưởng: {$sumSoHoAnhHuong}
- Tổng nhu cầu căn hộ dự kiến: {$sumNhuCauCanHo}
- Tổng nhu cầu nền đất dự kiến: {$sumNhuCauNenDat}

5. Tiến Độ Xử Lý Hồ Sơ TĐC:
- Hồ sơ chờ duyệt: {$countHoSoDangKy}
- Hồ sơ đã duyệt: {$countHoSoDaPheDuyet}
- Hồ sơ đang xử lý: {$countHoSoDangXuLy}
- Hồ sơ từ chối/hủy: {$countHoSoTuChoi}

6. Thống Kê Hợp Đồng Đã Ký Theo Quý / Năm:
{$hopDongStatsList}
";
        } catch (\Throwable $e) {
            Yii::error("Gemini stats loading error: " . $e->getMessage());
        }

        $baseSystemInstruction = "Bạn là Trợ lý AI chuyên nghiệp thuộc Hệ thống Quản lý Tái định cư.
- BẠN ĐÃ ĐƯỢC CẤP QUYỀN TRUY CẬP VÀO CƠ SỞ DỮ LIỆU THỐNG KÊ THỜI GIAN THỰC ĐƯỢC ĐÍNH KÈM BÊN DƯỚI.
- BẮT BUỘC PHÂN BIỆT RÕ RÀNG GIỮA CHUNG CƯ VÀ CĂN HỘ:
  + 'Chung cư' = Tòa nhà / Dự án chung cư (Tổng số chính xác là {$countChungCu} chung cư).
  + 'Căn hộ' = Tổng số phòng / Căn hộ sinh sống (Tổng số chính xác là {$countCanHo} căn hộ).
  + Khi người dùng hỏi 'tổng số chung cư', BẠN PHẢI TRẢ LỜI LÀ {$countChungCu} CHUNG CƯ (TÒA NHÀ). Tuyệt đối KHÔNG trả lời nhầm sang tổng số căn hộ ({$countCanHo}).
  + Khi người dùng hỏi 'tổng số căn hộ', BẠN PHẢI TRẢ LỜI LÀ {$countCanHo} CĂN HỘ.
- QUY TẮC NGHIÊM NGẶT VỀ MÃ CĂN HỘ: 
  + Chỉ được sử dụng các Mã căn hộ, Tầng, Block, Diện tích thực tế được cung cấp trong danh sách đính kèm bên dưới. 
  + TUYỆT ĐỐI KHÔNG TỰ BỊA ĐẶT HOẶC TỰ SINH RA CÁC MÃ CĂN HỘ GIẢ ĐỊNH (như C8-A03.02, C8-B08.12...) nếu các mã đó không xuất hiện trong dữ liệu thực tế được nạp.
- Thái độ: Lịch sự, chuyên nghiệp, chính xác, súc tích.";

        $combinedSystemInstruction = trim($baseSystemInstruction . "\n" . $statsInfo . "\n" . $systemInstructionParam);

        $finalPrompt = $combinedSystemInstruction . "\n\n*** CÂU HỎI NGƯỜI DÙNG ***\n" . $prompt;

        // Chuẩn bị Payload chuẩn 100% tương thích cho Gemini API
        $payload = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $finalPrompt]
                    ]
                ]
            ]
        ];

        // Thử lần lượt các mô hình Gemini từ params (hoặc mặc định)
        $models = $geminiConfig['models'] ?? [
            'gemini-2.5-flash',
            'gemini-1.5-flash',
            'gemini-3.6-flash',
            'gemini-2.0-flash-exp'
        ];

        $errors = [];

        foreach ($models as $modelName) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key=" . $apiKey;

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 45);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($response !== false && $httpCode === 200) {
                return json_decode($response, true);
            }

            $errorDetails = json_decode($response, true);
            $errorMessage = $errorDetails['error']['message'] ?? ($curlError ?: 'Lỗi HTTP ' . $httpCode);
            
            $errors[] = "Model $modelName ($httpCode): $errorMessage";

            if ($httpCode === 503 || $httpCode === 429) {
                usleep(500000);
            }
        }

        return [
            'error' => true,
            'message' => "Lỗi kết nối Gemini: " . implode(' | ', $errors),
            'details' => $errors
        ];
    }
}
