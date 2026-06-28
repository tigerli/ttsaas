<?php

namespace plugin\admin\app\logic\mch;

use plugin\admin\app\model\mch\MchOperLog;
use plugin\admin\basic\think\BaseLogic;

/**
 * 商户操作日志逻辑层
 */
class MchOperLogLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new MchOperLog();
        $this->orderField = 'create_time';
        $this->orderType = 'desc';
    }
}
