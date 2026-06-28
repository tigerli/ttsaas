<?php

namespace plugin\admin\app\validate\sys;

use plugin\admin\basic\BaseValidate;
use plugin\admin\app\model\sys\SysRole;

/**
 * 用户角色验证器
 */
class SysRoleValidate extends BaseValidate
{
    /**
     * 定义验证规则
     */
    protected $rule = [
        'name' => 'require|max:16',
        'code' => 'require|alphaDash|unique:' . SysRole::class,
        'status' => 'require',
    ];

    /**
     * 定义错误信息
     */
    protected $message = [
        'name.require' => '角色名称必须填写',
        'name.max' => '角色名称最多不能超过16个字符',
        'code.require' => '角色标识必须填写',
        'code.alphaDash' => '角色标识只能由英文字母组成',
        'code.unique' => '角色标识不能重复',
        'status' => '状态必须填写',
    ];

    /**
     * 定义场景
     */
    protected $scene = [
        'add' => [
            'name',
            'code',
            'status',
        ],
        'edit' => [
            'name',
            'code',
            'status',
        ],
    ];
}
