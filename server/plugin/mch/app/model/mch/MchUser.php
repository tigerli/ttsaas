<?php

namespace plugin\mch\app\model\mch;

use plugin\mch\basic\think\BaseModel;

/**
 * 商户用户表模型
 *
 * mch_user 商户用户表
 */
class MchUser extends BaseModel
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
    protected $table = 'mch_user';

    /**
     * 用户名搜索
     */
    public function searchUsernameAttr($query, $value)
    {
        $query->where('username', 'like', '%' . $value . '%');
    }

    /**
     * 真实姓名搜索
     */
    public function searchRealnameAttr($query, $value)
    {
        $query->where('realname', 'like', '%' . $value . '%');
    }

    /**
     * 手机号搜索
     */
    public function searchPhoneAttr($query, $value)
    {
        $query->where('phone', 'like', '%' . $value . '%');
    }

    /**
     * 通过中间表关联角色
     */
    public function roles()
    {
        return $this->belongsToMany(MchRole::class, MchUserRole::class, 'role_id', 'user_id');
    }
}
