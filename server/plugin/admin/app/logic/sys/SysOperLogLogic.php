<?php
namespace plugin\admin\app\logic\sys;

use plugin\admin\app\model\sys\SysOperLog;
use plugin\admin\basic\think\BaseLogic;
use plugin\admin\utils\Helper;

/**
 * 操作日志逻辑层
 */
class SysOperLogLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new SysOperLog();
    }

    /**
     * 获取自己的操作日志
     * @param mixed $where
     * @return array
     */
    public function getOwnOperLogList($where): array
    {
        $query = $this->search($where);
        $query->field('id, username, method, router, service_name, ip, ip_location, create_time');
        return $this->getList($query);
    }

}
