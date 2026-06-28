<?php

namespace plugin\admin\app\validate\sys;

use plugin\admin\basic\BaseValidate;

/**
 * 部门验证器
 */
class SysDeptValidate extends BaseValidate
{
    /**
     * 定义验证规则
     */
    protected $rule = [
        'name' => 'require',
        'status' => 'require',
    ];

    /**
     * 定义错误信息
     */
    protected $message = [
        'name' => '部门名称必须填写',
        'status' => '状态必须填写',
    ];

    /**
     * 定义场景
     */
    protected $scene = [
        'add' => [
            'name',
            'status',
        ],
        'edit' => [
            'name',
            'status',
        ],
    ];
}
