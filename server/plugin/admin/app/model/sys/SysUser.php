<?php

namespace plugin\admin\app\model\sys;

use plugin\admin\basic\think\BaseModel;

/**
 * 用户信息模型
 *
 * sys_user 用户表
 *
 * @property  $id 
 * @property  $username 登录账号
 * @property  $password 加密密码
 * @property  $realname 真实姓名
 * @property  $gender 性别
 * @property  $avatar 头像
 * @property  $email 邮箱
 * @property  $phone 手机号
 * @property  $signed 个性签名
 * @property  $dashboard 工作台
 * @property  $dept_id 主归属部门
 * @property  $is_super 是否超级管理员: 1是
 * @property  $status 状态: 1启用, 2禁用
 * @property  $remark 备注
 * @property  $login_time 最后登录时间
 * @property  $login_ip 最后登录IP
 * @property  $created_by 创建者
 * @property  $updated_by 更新者
 * @property  $create_time 创建时间
 * @property  $update_time 修改时间
 */
class SysUser extends BaseModel
{

    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    /**
     * 数据表完整名称
     * @var string
     */
    protected $table = 'sys_user';

    public function searchKeywordAttr($query, $value)
    {
        if ($value) {
            $query->where('username|realname|phone', 'like', '%' . $value . '%');
        }
    }

    /**
     * 权限范围 - 过滤部门用户
     */
    public function scopeAuth($query, $value)
    {
        if (!empty($value)) {
            $deptIds = [$value['id']];
            $deptLevel = rtrim((string) $value['level'], ',') . ',' . $value['id'] . ',';
            $dept_ids = SysDept::whereLike('level', $deptLevel . '%')->column('id');
            $deptIds = array_merge($deptIds, $dept_ids);
            $query->whereIn('dept_id', $deptIds);
        }
    }

    /**
     * 通过中间表关联角色
     */
    public function roles()
    {
        return $this->belongsToMany(SysRole::class, SysUserRole::class, 'role_id', 'user_id');
    }

    /**
     * 通过中间表关联岗位
     */
    public function posts()
    {
        return $this->belongsToMany(SysPost::class, SysUserPost::class, 'post_id', 'user_id');
    }

    /**
     * 通过中间表关联部门
     */
    public function depts()
    {
        return $this->belongsTo(SysDept::class, 'dept_id', 'id');
    }

    /**
     * 手机号搜索
     */
    public function searchPhoneAttr($query, $value)
    {
        $query->where('phone', 'like', '%' . $value . '%');
    }

    /**
     * 登录号/用户名搜索
     */
    public function searchUsernameAttr($query, $value)
    {
        $query->where('username', 'like', '%' . $value . '%');
    }

    /**
     * 部门搜索: 选择父部门时包含下级部门用户
     */
    public function searchDeptIdAttr($query, $value)
    {
        if ($value !== '' && $value !== null) {
            $dept = SysDept::findOrEmpty($value);
            if ($dept->isEmpty()) {
                $query->where('dept_id', $value);
                return;
            }

            $deptIds = [$dept->id];
            $deptLevel = rtrim((string) $dept->level, ',') . ',' . $dept->id . ',';
            $childrenIds = SysDept::whereLike('level', $deptLevel . '%')->column('id');
            $query->whereIn('dept_id', array_merge($deptIds, $childrenIds));
        }
    }
}
