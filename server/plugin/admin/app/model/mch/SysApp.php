<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 平台应用定义表模型
 */
class SysApp extends BaseModel
{
    protected $pk = 'id';

    protected $table = 'sys_app';

    public function searchAppNameAttr($query, $value): void
    {
        $query->where('app_name', 'like', '%' . $value . '%');
    }

    public function searchAppCodeAttr($query, $value): void
    {
        $query->where('app_code', 'like', '%' . $value . '%');
    }

    public function searchStatusAttr($query, $value): void
    {
        $query->where('status', $value);
    }
}
