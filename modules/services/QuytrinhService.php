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
            ->where(['dot_id' => $dotDangKyId, 'status' => Constant::STATUS_ACTIVE])
            ->select('hodan_id')
            ->column();

        // Get apartmentIds from dot_canho
        $apartmentIds = DotCanho::find()
            ->where(['dot_id' => $dotDangKyId, 'status' => Constant::STATUS_ACTIVE])
            ->select('canho_id')
            ->column();

        $client = new Client([
            'baseUrl' => 'https://taidinhcu.hcmgis.vn/bando/api', // Thay đổi domain của bạn
            'requestConfig' => [
                'format' => Client::FORMAT_JSON
            ],
        ]);
        $response = $client->createRequest()
            ->setMethod('POST')
            ->setUrl('resettlement/issue-identifiers')
            ->setHeaders([
                'X-API-KEY' => 'hcm-resettlement-secret-key-2026', // API KEY cấu hình trong .env
                'Content-Type' => 'application/json',
            ])
            ->setData([
                'dotDangKyId' => (int) $dotDangKyId,
                'hoDanIds' => array_map('intval', $hoDanIds),
                'apartmentIds' => array_map('intval', $apartmentIds)
            ])
            ->send();
        if ($response->isOk) {
            return true;
        } else {
            // Xử lý lỗi từ API
            $error = $response->data['error'] ?? 'Unknown Error';
            throw new Exception("Lỗi: " . $error);
        }
    }
}