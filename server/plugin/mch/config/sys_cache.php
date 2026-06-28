<?php
return [

    'access_exp' => 24 * 60 * 60, // 登录token有效期，默认24小时

    // 验证码存储模式
    'captcha' => [
        // 验证码存储模式 session或者cache
        'mode' => getenv('CAPTCHA_MODE'),
        // 验证码过期时间 (秒)
        'expire' => 300,
    ],

    // excel模板下载路径
    'template' => base_path() . '/plugin/mch/public/template',

    // excel导出文件路径
    'export_path' => base_path() . '/plugin/mch/public/export/',

    // 文件开启hash验证，开启后上传文件将会判断数据库中是否存在，如果存在直接获取
    'file_hash' => false,

    // 用户信息缓存
    'user_cache' => [
        'prefix' => 'mch:user_cache:info_',
        'expire' => 60 * 60 * 4,
        'dept' => 'mch:user_cache:dept_',
        'role' => 'mch:user_cache:role_',
        'post' => 'mch:user_cache:post_',
    ],

    // 用户权限缓存
    'button_cache' => [
        'prefix' => 'mch:button_cache:user_',
        'expire' => 60 * 60 * 2,
        'all' => 'mch:button_cache:all',
        'role' => 'mch:button_cache:role_',
        'tag' => 'mch:button_cache',
    ],

    // 用户菜单缓存
    'menu_cache' => [
        'prefix' => 'mch:menu_cache:user_',
        'expire' => 60 * 60 * 24 * 7,
        'tag' => 'mch:menu_cache',
    ],

    // 字典缓存
    'dict_cache' => [
        'expire' => 60 * 60 * 24 * 365,
        'tag' => 'mch:dict_cache',
    ],

    // 配置数据缓存
    'config_cache' => [
        'expire' => 60 * 60 * 24 * 365,
        'prefix' => 'mch:config_cache:config_',
        'tag' => 'mch:config_cache'
    ],

    // 反射缓存
    'reflection_cache' => [
        'tag' => 'mch:reflection',
        'expire' => 60 * 60 * 24 * 365,
        'no_need' => 'mch:reflection_cache:no_need_',
        'attr' => 'mch:reflection_cache:attr_',
    ],

];
