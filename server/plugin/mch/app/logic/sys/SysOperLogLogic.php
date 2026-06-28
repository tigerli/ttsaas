<?php

namespace plugin\mch\app\logic\sys;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\app\model\sys\SysOperLog;

/**
 * 操作日志逻辑类
 */
class SysOperLogLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new SysOperLog();
    }
}
