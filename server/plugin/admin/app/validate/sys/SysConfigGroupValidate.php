<?php

namespace plugin\admin\app\validate\sys;

use plugin\admin\basic\BaseValidate;
use plugin\admin\app\model\sys\SysConfigGroup;

/**
 * 字典类型验证器
 */
class SysConfigGroupValidate extends BaseValidate
{
    /**
     * 定义验证规则
     */
    protected $rule = [
        'name' => 'require|max:16',
        'code' => 'require|alphaDash|unique:' . SysConfigGroup::class,
    ];

    /**
     * 定义错误信息
     */
    protected $message = [
        'name.require' => '组名称必须填写',
        'name.max' => '组名称最多不能超过16个字符',
        'name.chs' => '组名称必须是中文',
        'code.require' => '组标识必须填写',
        'code.alphaDash' => '组标识只能由英文字母组成',
        'code.unique' => '配置组标识不能重复',
    ];

    /**
     * 定义场景
     */
    protected $scene = [
        'save' => [
            'name',
            'code',
        ],
        'update' => [
            'name',
            'code',
        ],
    ];
}
