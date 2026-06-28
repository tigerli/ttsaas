<?php

use plugin\admin\app\middleware\SystemLog;
use plugin\admin\app\middleware\CheckLogin;
use plugin\admin\app\middleware\CheckAuth;

return [
    '' => [
        CheckLogin::class,
        CheckAuth::class,
        SystemLog::class,
    ]
];
