<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 商户角色表模型
 *
 * mch_role 商户角色表
 *
 * @property  $id 主键ID
 * @property  $mch_no 所属商户号
 * @property  $role_name 角色名称
 * @property  $role_code 角色标识
 * @property  $status 状态 (1=启用, 0=禁用)
 * @property  $sort 排序
 * @property  $remark 备注
 * @property  $create_time 创建时间
 * @property  $update_time 更新时间
 * @property  $delete_time 删除时间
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
     * 角色名称 搜索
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
