<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;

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
        $systemInstruction = $input['systemInstruction'] ?? '';

        // API Key (Lấy từ code cũ của bạn)
        $apiKey = 'AIzaSyD2nLhN0IlrAWsDd-kN_GK7A51uzGyg97A'; 

        // Cấu hình URL của Google API
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

        // Chuẩn bị Payload
        $payload = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ]
        ];

        if (!empty($systemInstruction)) {
            $payload["systemInstruction"] = [
                "parts" => [
                    ["text" => $systemInstruction]
                ]
            ];
        }

        // Cấu hình cURL
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        // Thực thi và lấy kết quả
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Nếu lỗi từ Google
        if ($httpCode !== 200) {
             return [
                 'error' => true,
                 'message' => 'Lỗi kết nối đến Google API',
                 'details' => json_decode($response, true)
             ];
        }

        // Trả về mảng dữ liệu (Yii2 sẽ tự encode thành JSON)
        return json_decode($response, true);
    }
}
