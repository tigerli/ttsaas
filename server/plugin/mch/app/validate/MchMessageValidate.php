<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\validate;

use plugin\mch\basic\BaseValidate;

/**
 * 消息中心验证器
 */
class MchMessageValidate extends BaseValidate
{
    protected $rule = [];

    protected $message = [];

    protected $scene = [
        'save' => [],
        'update' => [],
    ];
}
