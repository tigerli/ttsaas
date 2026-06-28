<?php

namespace plugin\mch\app\model\mch;

use think\model\Pivot;

/**
 * 商户用户角色关联表模型
 *
 * mch_user_role 商户用户角色关联表
 */
class MchUserRole extends Pivot
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    /**
     * 数据库表名称
     * @var string
     */
    protected $table = 'mch_user_role';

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
