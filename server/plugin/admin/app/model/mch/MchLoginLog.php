<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 商户登录日志模型
 */
class MchLoginLog extends BaseModel
{
    protected $pk = 'id';

    protected $table = 'mch_login_log';

    public function searchMchNoAttr($query, $value): void
    {
        $query->where('mch_no', 'like', '%' . $value . '%');
    }

    public function searchUsernameAttr($query, $value): void
    {
        $query->where('username', 'like', '%' . $value . '%');
    }

    public function searchIpAttr($query, $value): void
    {
        $query->where('ip', 'like', '%' . $value . '%');
    }

    public function searchStatusAttr($query, $value): void
    {
        $query->where('status', $value);
    }

    public function searchLoginTimeAttr($query, $value): void
    {
        $query->whereTime('login_time', 'between', $value);
    }
}
