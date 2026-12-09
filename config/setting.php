<?php
return [
    'cookie_name' => 'user_session',
    'shipping_cost' => 200000,
    'product_settlement_ratio' => env('PRODUCT_SETTLEMENT_RATIO', 0.824),
    'brand' => [
        'name' => env('BRAND_NAME', 'هدلایت مارکت سنندج'),
        'name_en' => env('BRAND_NAME_EN', 'HEADLIGHT MARKET'),
        'tagline' => 'فروشگاه تخصصی چراغ و کاسه چراغ خودرو',
    ],
    // used by the inline WhatsApp buttons; the floating contact buttons are managed in panel/support/floating
    'whatsapp' => env('WHATSAPP_NUMBER', '989027351490'),
];
