<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 商户用户表模型
 *
 * mch_user 商户用户表
 *
 * @property  $id 主键ID
 * @property  $mch_no 所属商户号
 * @property  $username 登录用户名
 * @property  $realname 真实姓名
 * @property  $phone 手机号
 * @property  $email 邮箱
 * @property  $avatar 头像地址
 * @property  $user_no 员工编号
 * @property  $is_admin 是否管理员 (1=是, 0=否)
 * @property  $status 状态 (1=启用, 0=禁用)
 * @property  $last_login_time 最后登录时间
 * @property  $last_login_ip 最后登录IP
 * @property  $remark 备注
 * @property  $create_time 创建时间
 * @property  $update_time 更新时间
 * @property  $delete_time 删除时间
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
     * 登录用户名 搜索
     */
    public function searchUsernameAttr($query, $value)
    {
        $query->where('username', 'like', '%' . $value . '%');
    }

    /**
     * 真实姓名 搜索
     */
    public function searchRealnameAttr($query, $value)
    {
        $query->where('realname', 'like', '%' . $value . '%');
    }

    /**
     * 手机号 搜索
     */
    public function searchPhoneAttr($query, $value)
    {
        $query->where('phone', 'like', '%' . $value . '%');
    }
}
