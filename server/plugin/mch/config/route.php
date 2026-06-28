<?php

use Webman\Route;

// 商户平台路由组
Route::group('/mch', function () {

    // 登录认证
    Route::get('/captcha', [plugin\mch\app\controller\LoginController::class, 'captcha']);
    Route::post('/login', [plugin\mch\app\controller\LoginController::class, 'login']);
    Route::post('/logout', [plugin\mch\app\controller\LoginController::class, 'logout']);

    // 用户信息
    Route::get('/system/user', [plugin\mch\app\controller\SystemController::class, 'userInfo']);
    Route::get('/system/menu', [plugin\mch\app\controller\SystemController::class, 'menu']);
    Route::get('/system/dictAll', [plugin\mch\app\controller\SystemController::class, 'dictAll']);
    Route::get('/system/getLoginLogList', [plugin\mch\app\controller\SystemController::class, 'getLoginLogList']);
    Route::get('/system/getOperationLogList', [plugin\mch\app\controller\SystemController::class, 'getOperationLogList']);
    Route::get('/system/clearAllCache', [plugin\mch\app\controller\SystemController::class, 'clearAllCache']);
    Route::get('/system/getResourceCategory', [plugin\mch\app\controller\SystemController::class, 'getResourceCategory']);
    Route::get('/system/getResourceList', [plugin\mch\app\controller\SystemController::class, 'getResourceList']);
    Route::post('/system/uploadImage', [plugin\mch\app\controller\SystemController::class, 'uploadImage']);
    Route::post('/system/uploadFile', [plugin\mch\app\controller\SystemController::class, 'uploadFile']);
    Route::post('/system/chunkUpload', [plugin\mch\app\controller\SystemController::class, 'chunkUpload']);
    Route::get('/system/getUserList', [plugin\mch\app\controller\SystemController::class, 'getUserList']);
    Route::post('/user/updateInfo', [plugin\mch\app\controller\SystemController::class, 'updateInfo']);
    Route::post('/user/modifyPassword', [plugin\mch\app\controller\SystemController::class, 'modifyPassword']);

    // 权限管理
    fastRoute('mchRoleMenu', \plugin\mch\app\controller\mch\MchRoleMenuController::class);
    fastRoute('mchUserRole', \plugin\mch\app\controller\mch\MchUserRoleController::class);

    // 消息中心
    fastRoute('mchMessage', \plugin\mch\app\controller\mch\MchMessageController::class);
    Route::get('/mchMessage/unreadPopup', [\plugin\mch\app\controller\mch\MchMessageController::class, 'unreadPopup']);
    Route::post('/mchMessage/markRead', [\plugin\mch\app\controller\mch\MchMessageController::class, 'markRead']);

    // 工作台统计
    Route::get('/mainChart/index', [\plugin\mch\app\controller\mch\MainChartController::class, 'index']);
    Route::get('/mainChart/numCount', [\plugin\mch\app\controller\mch\MainChartController::class, 'numCount']);

    // 商户资料
    Route::get('/mchInfo/profile', [\plugin\mch\app\controller\mch\MchInfoController::class, 'profile']);
    Route::get('/mchInfo/appAuth', [\plugin\mch\app\controller\mch\MchInfoController::class, 'appAuth']);

    // 测试应用
    Route::get('/testApp/overview', [\plugin\mch\app\controller\mch\TestAppController::class, 'overview']);

    // 系统管理
    fastRoute('mchUser', \plugin\mch\app\controller\mch\MchUserController::class);
    Route::post('/mchUser/resetPassword', [\plugin\mch\app\controller\mch\MchUserController::class, 'resetPassword']);
    fastRoute('mchRole', \plugin\mch\app\controller\mch\MchRoleController::class);
    Route::get('/mchRole/menuTree', [\plugin\mch\app\controller\mch\MchRoleController::class, 'menuTree']);

});

Route::disableDefaultRoute('mch');
