<?php

namespace plugin\admin\app\logic\mch;

use plugin\admin\app\model\mch\MchLoginLog;
use plugin\admin\basic\think\BaseLogic;

/**
 * 商户登录日志逻辑层
 */
class MchLoginLogLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new MchLoginLog();
        $this->orderField = 'login_time';
        $this->orderType = 'desc';
    }
}
