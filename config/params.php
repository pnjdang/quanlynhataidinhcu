<?php

return [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'siteName' => "Hệ thống quản lý, sử dụng nhà ở, đất ở phục vụ tái định cư \n trên địa bàn thành phố Hồ Chí Minh",
    'logoUrl' => '/images/logo.png',
    'logoMobile' => '',
    'loginPage' => [
        'logoUrl' => '/images/logo.png',
        'backgroundUrl' => '/images/background.webp'
    ],
    'copyright' => 'HCMGIS',
    'bsVersion' => '5',
    'bsDependencyEnabled' => false,
    'mapCenter' => [10.76339721720485, 106.64591338421559],
    'mapUrl' => 'https://gis-tpthuduc.tphcm.gov.vn/map/?slug=',
    'hcmgisApi' => [
        'client_id' => 'iOnQRA8nFYJ22FSJytVdLL8ureka',
        'client_secret' => 'xt8duhB5S8J0hQTltWaZU8RR6nAXE4ohop2cVumYFRoa'
    ],
    'gemini' => [
        'apiKey' => 'AIzaSyD2nLhN0IlrAWsDd-kN_GK7A51uzGyg97A',
        'models' => [
            'gemini-2.5-flash',
            'gemini-1.5-flash',
            'gemini-3.6-flash',
            'gemini-2.0-flash-exp',
        ],
    ],
    // 'jwt' => [
    //     'issuer' => 'hcmgis_3030', // Configures the issuer (iss claim)
    //     'audience' => 'hcmgis_audience', // Configures the audience 
    //     'id' => 'hcmgis_3030', // Configures the id (jti claim)
    //     'expire' => 3600 * 24, // Expiration time in seconds
    // ],
    'require_login' => true, // Thêm cấu hình bắt buộc đăng nhập
    'filter_distance_step3' => 15000, // Khoảng cách lọc mặc định tại bước 3 (mét)
    'filter_supply_multiplier' => 2,   // Hệ số nhân nhu cầu khi tìm quỹ căn hộ/nền đất (tìm gấp N lần nhu cầu)
];
