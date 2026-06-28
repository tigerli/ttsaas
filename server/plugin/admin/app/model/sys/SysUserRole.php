<?php

namespace plugin\admin\app\model\sys;

use think\model\Pivot;

/**
 * 用户角色关联模型
 *
 * sys_user_role 用户角色关联
 *
 * @property  $id 
 * @property  $user_id 
 * @property  $role_id 
 */
class SysUserRole extends Pivot
{
    protected $pk = 'id';

    protected $table = 'sys_user_role';

    /**
     * 获取角色id
     * @param mixed $user_id
     * @return array
     */
    public static function getRoleIds($user_id): array
    {
        return static::where('user_id', $user_id)->column('role_id');
    }
}
