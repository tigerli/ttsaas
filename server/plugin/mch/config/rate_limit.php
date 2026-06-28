<?php

return [
    // 商户平台限流总开关
    'enable' => true,

    // 是否跳过 webman/limiter 全局 IP 白名单
    'respect_ip_whitelist' => true,

    // 默认限流策略：同一商户用户访问同一路由，60 秒内最多 120 次
    'default' => [
        'limit' => 120,
        'ttl' => 60,
        'key' => 'mch_user_route',
        'message' => '请求过于频繁，请稍后再试',
    ],

    // 按路由覆盖限流策略，支持 * 通配
    'routes' => [
        'POST /mch/login' => [
            'limit' => 10,
            'ttl' => 60,
            'key' => 'ip_route',
            'message' => '登录请求过于频繁，请稍后再试',
        ],
        'GET /mch/captcha' => [
            'limit' => 20,
            'ttl' => 60,
            'key' => 'ip_route',
            'message' => '验证码请求过于频繁，请稍后再试',
        ],
        'POST /mch/*/import' => [
            'limit' => 3,
            'ttl' => 300,
            'key' => 'mch_user_route',
            'message' => '导入操作过于频繁，请稍后再试',
        ],
        'POST /mch/*/export' => [
            'limit' => 5,
            'ttl' => 300,
            'key' => 'mch_user_route',
            'message' => '导出操作过于频繁，请稍后再试',
        ],
    ],
];
