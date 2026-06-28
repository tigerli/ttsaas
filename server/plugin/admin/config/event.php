<?php
return [
    'admin.user.login' => [
        [plugin\admin\app\event\SystemUser::class, 'login'],
    ],
    'admin.user.operateLog' => [
        [plugin\admin\app\event\SystemUser::class, 'operateLog'],
    ]
];
