<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 商户用户认证表模型
 *
 * mch_user_auth 商户用户认证表
 *
 * @property  $id 主键ID
 * @property  $mch_user_id 商户用户ID
 * @property  $identity_type 登录类型 (1=账号密码, 2=手机号, 3=邮箱, 10+=第三方授权)
 * @property  $identifier 认证标识 (用户名 | open_id | 手机号等)
 * @property  $credential 密码凭证
 */
class MchUserAuth extends BaseModel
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
    protected $table = 'mch_user_auth';

    /**
     * 关联商户用户
     */
    public function user()
    {
        return $this->belongsTo(MchUser::class, 'mch_user_id', 'id');
    }
}
