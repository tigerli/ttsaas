<?php

use Webman\Route;

// ==================== API 文档（仅 dev/test 环境可访问） ====================
Route::get('/admin/swagger.json', [\plugin\admin\app\controller\SwaggerController::class, 'json']);
Route::get('/admin/swagger', [\plugin\admin\app\controller\SwaggerController::class, 'ui']);

// ==================== 系统认证与公共接口 ====================
Route::group('/admin', function () {

    // 登录认证（无需权限）
    Route::get('/captcha', [\plugin\admin\app\controller\LoginController::class, 'captcha']);
    Route::post('/login', [\plugin\admin\app\controller\LoginController::class, 'login']);

    // 系统公共接口
    Route::get('/system/user', [\plugin\admin\app\controller\SystemController::class, 'userInfo']);
    Route::get('/system/dictAll', [\plugin\admin\app\controller\SystemController::class, 'dictAll']);
    Route::get('/system/menu', [\plugin\admin\app\controller\SystemController::class, 'menu']);
    Route::get('/system/statistics', [\plugin\admin\app\controller\SystemController::class, 'statistics']);
    Route::get('/system/workbench', [\plugin\admin\app\controller\SystemController::class, 'workbench']);
    Route::get('/system/loginChart', [\plugin\admin\app\controller\SystemController::class, 'loginChart']);
    Route::get('/system/loginBarChart', [\plugin\admin\app\controller\SystemController::class, 'loginBarChart']);
    Route::get('/system/clearAllCache', [\plugin\admin\app\controller\SystemController::class, 'clearAllCache']);
    Route::get('/system/getResourceCategory', [\plugin\admin\app\controller\SystemController::class, 'getResourceCategory']);
    Route::get('/system/getResourceList', [\plugin\admin\app\controller\SystemController::class, 'getResourceList']);
    Route::post('/system/saveNetworkImage', [\plugin\admin\app\controller\SystemController::class, 'saveNetworkImage']);
    Route::post('/system/uploadImage', [\plugin\admin\app\controller\SystemController::class, 'uploadImage']);
    Route::post('/system/uploadFile', [\plugin\admin\app\controller\SystemController::class, 'uploadFile']);
    Route::post('/system/chunkUpload', [\plugin\admin\app\controller\SystemController::class, 'chunkUpload']);
    Route::get('/system/getUserList', [\plugin\admin\app\controller\SystemController::class, 'getUserList']);
    Route::get('/system/getLoginLogList', [\plugin\admin\app\controller\SystemController::class, 'getLoginLogList']);
    Route::get('/system/getOperationLogList', [\plugin\admin\app\controller\SystemController::class, 'getOperationLogList']);
});

// ==================== 系统管理 (/admin/sys) ====================
Route::group('/admin/sys', function () {
    // 用户管理
    fastRoute('user', \plugin\admin\app\controller\sys\SysUserController::class);
    Route::post('/user/updateInfo', [\plugin\admin\app\controller\sys\SysUserController::class, 'updateInfo']);
    Route::post('/user/modifyPassword', [\plugin\admin\app\controller\sys\SysUserController::class, 'modifyPassword']);
    Route::post('/user/clearCache', [\plugin\admin\app\controller\sys\SysUserController::class, 'clearCache']);
    Route::post('/user/initUserPassword', [\plugin\admin\app\controller\sys\SysUserController::class, 'initUserPassword']);
    Route::post('/user/setHomePage', [\plugin\admin\app\controller\sys\SysUserController::class, 'setHomePage']);

    // 角色管理
    fastRoute('role', \plugin\admin\app\controller\sys\SysRoleController::class);
    Route::get('/role/accessRole', [\plugin\admin\app\controller\sys\SysRoleController::class, 'accessRole']);
    Route::get('/role/getMenuByRole', [\plugin\admin\app\controller\sys\SysRoleController::class, 'getMenuByRole']);
    Route::post('/role/menuPermission', [\plugin\admin\app\controller\sys\SysRoleController::class, 'menuPermission']);
    Route::get('/role/getDeptByRole', [\plugin\admin\app\controller\sys\SysRoleController::class, 'getDeptByRole']);
    Route::post('/role/dataPermission', [\plugin\admin\app\controller\sys\SysRoleController::class, 'dataPermission']);

    // 部门管理
    fastRoute('dept', \plugin\admin\app\controller\sys\SysDeptController::class);
    Route::get('/dept/accessDept', [\plugin\admin\app\controller\sys\SysDeptController::class, 'accessDept']);

    // 岗位管理
    fastRoute('post', \plugin\admin\app\controller\sys\SysPostController::class);
    Route::get('/post/accessPost', [\plugin\admin\app\controller\sys\SysPostController::class, 'accessPost']);
    Route::post('/post/downloadTemplate', [\plugin\admin\app\controller\sys\SysPostController::class, 'downloadTemplate']);

    // 菜单管理
    fastRoute('menu', \plugin\admin\app\controller\sys\SysMenuController::class);
    Route::get('/menu/accessMenu', [\plugin\admin\app\controller\sys\SysMenuController::class, 'accessMenu']);

    // 字典管理
    fastRoute('dictType', \plugin\admin\app\controller\sys\SysDictTypeController::class);
    fastRoute('dictData', \plugin\admin\app\controller\sys\SysDictDataController::class);

    // 附件管理
    fastRoute('attachment', \plugin\admin\app\controller\att\AttAttachmentController::class);
    Route::post('/attachment/move', [\plugin\admin\app\controller\att\AttAttachmentController::class, 'move']);
    fastRoute('category', \plugin\admin\app\controller\att\AttCategoryController::class);

    // 系统配置
    fastRoute('configGroup', \plugin\admin\app\controller\sys\SysConfigGroupController::class);
    Route::post('/configGroup/email', [\plugin\admin\app\controller\sys\SysConfigGroupController::class, 'email']);
    fastRoute('config', \plugin\admin\app\controller\sys\SysConfigController::class);
    Route::post('/config/batchUpdate', [\plugin\admin\app\controller\sys\SysConfigController::class, 'batchUpdate']);

    // 日志管理
    fastRoute('log', \plugin\admin\app\controller\sys\SysLogController::class);
    Route::get('/log/getLoginLogPageList', [\plugin\admin\app\controller\sys\SysLogController::class, 'getLoginLogPageList']);
    Route::post('/log/deleteLoginLog', [\plugin\admin\app\controller\sys\SysLogController::class, 'deleteLoginLog']);
    Route::get('/log/getOperLogPageList', [\plugin\admin\app\controller\sys\SysLogController::class, 'getOperLogPageList']);
    Route::post('/log/deleteOperLog', [\plugin\admin\app\controller\sys\SysLogController::class, 'deleteOperLog']);
    fastRoute('email', \plugin\admin\app\controller\sys\SysMailController::class);

    // 服务器监控
    fastRoute('server', \plugin\admin\app\controller\sys\SysServerController::class);
    Route::get('/server/monitor', [\plugin\admin\app\controller\sys\SysServerController::class, 'monitor']);
    Route::get('/server/cache', [\plugin\admin\app\controller\sys\SysServerController::class, 'cache']);
    Route::post('/server/clear', [\plugin\admin\app\controller\sys\SysServerController::class, 'clear']);

    // 数据库管理
    fastRoute('database', \plugin\admin\app\controller\sys\DataBaseController::class);
    Route::get('/database/dataSource', [\plugin\admin\app\controller\sys\DataBaseController::class, 'source']);
    Route::get('/database/detailed', [\plugin\admin\app\controller\sys\DataBaseController::class, 'detailed']);
    Route::get('/database/recycle', [\plugin\admin\app\controller\sys\DataBaseController::class, 'recycle']);
    Route::post('/database/recovery', [\plugin\admin\app\controller\sys\DataBaseController::class, 'recovery']);
    Route::post('/database/optimize', [\plugin\admin\app\controller\sys\DataBaseController::class, 'optimize']);
    Route::post('/database/fragment', [\plugin\admin\app\controller\sys\DataBaseController::class, 'fragment']);
    Route::get('/database/backupList', [\plugin\admin\app\controller\sys\DataBaseController::class, 'backupList']);
    Route::get('/database/backupParts', [\plugin\admin\app\controller\sys\DataBaseController::class, 'backupParts']);
    Route::get('/database/backupDownload', [\plugin\admin\app\controller\sys\DataBaseController::class, 'backupDownload']);
    Route::get('/database/backupTables', [\plugin\admin\app\controller\sys\DataBaseController::class, 'backupTables']);
    Route::post('/database/backupCreate', [\plugin\admin\app\controller\sys\DataBaseController::class, 'backupCreate']);
    Route::post('/database/backupRestore', [\plugin\admin\app\controller\sys\DataBaseController::class, 'backupRestore']);
    Route::post('/database/backupDelete', [\plugin\admin\app\controller\sys\DataBaseController::class, 'backupDelete']);
});

// ==================== 商户管理 (/admin/mch) ====================
Route::group('/admin/mch', function () {
    // 商户信息
    fastRoute('info', \plugin\admin\app\controller\mch\MchInfoController::class);
    Route::get('/info/adminUsers', [\plugin\admin\app\controller\mch\MchInfoController::class, 'adminUsers']);

    // 商户菜单
    fastRoute('menu', \plugin\admin\app\controller\mch\MchMenuController::class);
    Route::get('/menu/accessMenu', [\plugin\admin\app\controller\mch\MchMenuController::class, 'accessMenu']);

    // 商户应用
    fastRoute('app', \plugin\admin\app\controller\mch\SysAppController::class);
    Route::get('/app/menuIds', [\plugin\admin\app\controller\mch\SysAppController::class, 'menuIds']);
    Route::post('/app/bindMenus', [\plugin\admin\app\controller\mch\SysAppController::class, 'bindMenus']);
    Route::get('/app/authList', [\plugin\admin\app\controller\mch\SysAppController::class, 'authList']);
    Route::post('/app/saveAuth', [\plugin\admin\app\controller\mch\SysAppController::class, 'saveAuth']);

    // 首页统计
    Route::get('/chart/numCount', [\plugin\admin\app\controller\mch\MainChartController::class, 'numCount']);

    // 商户消息
    fastRoute('message', \plugin\admin\app\controller\mch\MchMessageController::class);

    // 商户日志
    Route::get('/log/getLoginLogPageList', [\plugin\admin\app\controller\mch\MchLogController::class, 'getLoginLogPageList']);
    Route::post('/log/deleteLoginLog', [\plugin\admin\app\controller\mch\MchLogController::class, 'deleteLoginLog']);
    Route::get('/log/getOperLogPageList', [\plugin\admin\app\controller\mch\MchLogController::class, 'getOperLogPageList']);
    Route::post('/log/deleteOperLog', [\plugin\admin\app\controller\mch\MchLogController::class, 'deleteOperLog']);
});

// ==================== 工具模块 (/admin/tool) ====================
Route::group('/admin/tool', function () {
    // 定时任务
    fastRoute('crontab', \plugin\admin\app\controller\tool\CrontabController::class);
    Route::post('/crontab/run', [\plugin\admin\app\controller\tool\CrontabController::class, 'run']);
    Route::get('/crontab/logPageList', [\plugin\admin\app\controller\tool\CrontabController::class, 'logPageList']);
    Route::delete('/crontab/deleteLog', [\plugin\admin\app\controller\tool\CrontabController::class, 'deleteCrontabLog']);

    // 代码生成
    fastRoute('code', \plugin\admin\app\controller\tool\GenerateTablesController::class);
    Route::get('/code/getTableColumns', [\plugin\admin\app\controller\tool\GenerateTablesController::class, 'getTableColumns']);
    Route::get('/code/preview', [\plugin\admin\app\controller\tool\GenerateTablesController::class, 'preview']);
    Route::post('/code/loadTable', [\plugin\admin\app\controller\tool\GenerateTablesController::class, 'loadTable']);
    Route::post('/code/generate', [\plugin\admin\app\controller\tool\GenerateTablesController::class, 'generate']);
    Route::post('/code/generateFile', [\plugin\admin\app\controller\tool\GenerateTablesController::class, 'generateFile']);
    Route::post('/code/sync', [\plugin\admin\app\controller\tool\GenerateTablesController::class, 'sync']);
});

// 禁用默认路由
Route::disableDefaultRoute('admin');
