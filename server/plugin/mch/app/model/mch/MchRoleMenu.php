<?php

namespace plugin\mch\app\model\mch;

use think\model\Pivot;

/**
 * 商户角色菜单关联表模型
 *
 * mch_role_menu 商户角色菜单关联表
 */
class MchRoleMenu extends Pivot
{
    protected $pk = 'id';

    protected $table = 'mch_role_menu';
}
