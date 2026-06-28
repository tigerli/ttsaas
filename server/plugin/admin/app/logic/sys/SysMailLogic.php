<?php
namespace plugin\admin\app\logic\sys;

use plugin\admin\app\model\sys\SysMail;
use plugin\admin\basic\think\BaseLogic;
use plugin\admin\utils\Helper;

/**
 * 邮件模型逻辑层
 */
class SysMailLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new SysMail();
    }

}
