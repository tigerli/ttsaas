<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\validate;

use plugin\mch\basic\BaseValidate;

/**
 * 用户角色关联验证器
 */
class MchUserRoleValidate extends BaseValidate
{
    protected $rule = [
        'user_id' => 'require',
        'role_id' => 'require',
    ];

    protected $message = [
        'user_id' => '用户ID必须填写',
        'role_id' => '角色ID必须填写',
    ];

    protected $scene = [
        'save' => ['user_id', 'role_id'],
        'update' => ['user_id', 'role_id'],
    ];
}
