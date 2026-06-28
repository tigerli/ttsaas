<?php
return [
    'mch.user.login' => [
        [plugin\mch\app\event\SystemUser::class, 'login'],
    ],
    'mch.user.operateLog' => [
        [plugin\mch\app\event\SystemUser::class, 'operateLog'],
    ]
];
