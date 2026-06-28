<?php

namespace plugin\mch\app\model\mch;

use plugin\mch\basic\think\BaseModel;

/**
 * 商户角色表模型
 *
 * mch_role 商户角色表
 */
class MchRole extends BaseModel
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
    protected $table = 'mch_role';

    /**
     * 角色名称搜索
     */
    public function searchRoleNameAttr($query, $value)
    {
        $query->where('role_name', 'like', '%' . $value . '%');
    }

    /**
     * 关联商户用户角色
     */
    public function users()
    {
        return $this->belongsToMany(MchUser::class, 'mch_user_role', 'user_id', 'role_id');
    }
}
