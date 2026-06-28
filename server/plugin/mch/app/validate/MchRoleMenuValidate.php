<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\validate;

use plugin\mch\basic\BaseValidate;

/**
 * 角色菜单关联验证器
 */
class MchRoleMenuValidate extends BaseValidate
{
    protected $rule = [
        'role_id' => 'require',
        'menu_id' => 'require',
    ];

    protected $message = [
        'role_id' => '角色ID必须填写',
        'menu_id' => '菜单ID必须填写',
    ];

    protected $scene = [
        'save' => ['role_id', 'menu_id'],
        'update' => ['role_id', 'menu_id'],
    ];
}
