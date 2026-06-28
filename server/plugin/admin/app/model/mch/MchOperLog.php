<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 商户操作日志模型
 */
class MchOperLog extends BaseModel
{
    protected $pk = 'id';

    protected $table = 'mch_oper_log';

    public function searchMchNoAttr($query, $value): void
    {
        $query->where('mch_no', 'like', '%' . $value . '%');
    }

    public function searchUsernameAttr($query, $value): void
    {
        $query->where('username', 'like', '%' . $value . '%');
    }

    public function searchServiceNameAttr($query, $value): void
    {
        $query->where('service_name', 'like', '%' . $value . '%');
    }

    public function searchRouterAttr($query, $value): void
    {
        $query->where('router', 'like', '%' . $value . '%');
    }

    public function searchIpAttr($query, $value): void
    {
        $query->where('ip', 'like', '%' . $value . '%');
    }
}
