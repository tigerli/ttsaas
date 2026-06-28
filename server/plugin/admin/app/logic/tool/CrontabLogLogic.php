<?php
namespace plugin\admin\app\logic\tool;

use plugin\admin\app\model\tool\CrontabLog;
use plugin\admin\basic\think\BaseLogic;

/**
 * 定时任务日志逻辑层
 */
class CrontabLogLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new CrontabLog();
    }

}
