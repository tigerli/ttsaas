<?php

use plugin\mch\app\middleware\SystemLog;
use plugin\mch\app\middleware\CheckLogin;
use plugin\mch\app\middleware\CheckAuth;
use plugin\mch\app\middleware\MaintenanceMode;
use plugin\mch\app\middleware\RateLimit;

return [
    '' => [
        RateLimit::class,
        MaintenanceMode::class,
        CheckLogin::class,
        CheckAuth::class,
        SystemLog::class,
    ]
];
