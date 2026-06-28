<?php

namespace plugin\admin\app\model\sys;

use think\model\Pivot;

/**
 * 角色部门关联模型
 *
 * sys_role_dept 角色-自定义数据权限关联
 *
 * @property  $id 
 * @property  $role_id 
 * @property  $dept_id 
 */
class SysRoleDept extends Pivot
{
    protected $pk = 'id';

    protected $table = 'sys_role_dept';
}
