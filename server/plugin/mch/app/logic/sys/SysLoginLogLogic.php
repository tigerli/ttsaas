<?php

namespace plugin\mch\app\logic\sys;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\app\model\sys\SysLoginLog;

/**
 * 登录日志逻辑类
 */
class SysLoginLogLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new SysLoginLog();
    }
}
