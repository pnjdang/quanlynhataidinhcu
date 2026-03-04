<?php

namespace app\modules\services;

use yii\base\BaseObject;
use yii\httpclient\Client;
use app\modules\quanly\models\DotHodan;
use app\modules\quanly\models\DotCanho;
use Exception;
use app\modules\Constant;

class QuytrinhService
{
    private static $apiKey = 'hcm-resettlement-secret-key-2026';
    private static $baseUrl = 'https://taidinhcu.hcmgis.vn/bando/api/resettlement';

    /**
     * Helper gửi request POST chung
     */
    private static function sendPost($endpoint, $data)
    {
        $client = new Client(['requestConfig' => ['format' => Client::FORMAT_JSON]]);

        $response = $client->createRequest()
            ->setMethod('POST')
            ->setUrl(self::$baseUrl . '/' . $endpoint)
            ->setHeaders(['X-API-KEY' => self::$apiKey])
            ->setData($data)
            ->send();
        if ($response->isOk) {
            return $response->data;
        }
        $error = $response->data['error'] ?? 'Lỗi không xác định';
        throw new Exception("Lỗi API [$endpoint]: " . $error);
    }


    /**
     * Gọi API cấp mã định danh và khởi tạo hồ sơ
     * 
     * @param int $dotDangKyId ID của đợt đăng ký (tương ứng với bảng dot_dangky)
     * @param array $hoDanIds Danh sách ID các hộ dân (tương ứng với bảng ho_dan)
     * @param array $apartmentIds Danh sách ID căn hộ (tùy chọn)
     * @return array
     * @throws Exception
     */
    public static function capMadinhdanh($dotDangKyId)
    {
        // Get hodanIds from dot_hodan
        $hoDanIds = DotHodan::find()
            ->where(['dot_id' => $dotDangKyId])
            ->select('hodan_id')
            ->column();

        // Get apartmentIds from dot_canho
        $apartmentIds = DotCanho::find()
            ->where(['dot_id' => $dotDangKyId])
            ->select('canho_id')
            ->column();

        return self::sendPost('issue-identifiers', [
            'dotDangKyId' => (int) $dotDangKyId,
            'hoDanIds' => array_map('intval', $hoDanIds),
            'apartmentIds' => array_map('intval', $apartmentIds)
        ]);
    }

    /**
     * 2. Phê duyệt hồ sơ
     */
    public static function approve($processId)
    {
        return self::sendPost('approve', ['processId' => $processId]);
    }
    /**
     * 3. Từ chối hồ sơ
     */
    public static function reject($processId)
    {
        return self::sendPost('reject', ['processId' => $processId]);
    }
    /**
     * 4. Ký hợp đồng
     */
    public static function signContract($processId)
    {
        return self::sendPost('sign-contract', ['processId' => $processId]);
    }
    /**
     * 5. Hủy hồ sơ
     */
    public static function cancel($processId)
    {
        return self::sendPost('cancel', ['processId' => $processId]);
    }

    /**
     * 6. Phân bổ căn hộ
     */
    public static function allocate($processId)
    {
        return self::sendPost('allocate', ['processId' => $processId]);
    }

    /**
     * Lấy trạng thái hồ sơ bước 4
     */
    public static function getStatusStep4()
    {
        return ['awaitingApproval','awaitingRegistration', 'contractSigning', 'rejected', 'cancelled', 'contractSigned', 'allocated'];
    }

    /**
     * Lấy trạng thái hồ sơ bước 5
     */
    public static function getStatusStep5()
    {
        return ['contractSigning', 'contractSigned', 'cancelled', 'allocated'];
    }
}
