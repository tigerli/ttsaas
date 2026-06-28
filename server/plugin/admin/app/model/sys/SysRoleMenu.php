<?php

namespace plugin\admin\app\model\sys;

use think\model\Pivot;

/**
 * 角色菜单关联模型
 *
 * sys_role_menu 角色权限关联
 *
 * @property  $id 
 * @property  $role_id 
 * @property  $menu_id 
 */
class SysRoleMenu extends Pivot
{
    protected $pk = 'id';

    protected $table = 'sys_role_menu';
}
