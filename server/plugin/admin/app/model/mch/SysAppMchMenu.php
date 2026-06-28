<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 应用商户菜单关联表模型
 */
class SysAppMchMenu extends BaseModel
{
    protected $pk = 'id';

    protected $table = 'sys_app_mch_menu';

    protected $deleteTime = false;
}
