<?php

namespace plugin\admin\app\validate\att;

use plugin\admin\basic\BaseValidate;

/**
 * 附件分类验证器
 */
class AttCategoryValidate extends BaseValidate
{
    /**
     * 定义验证规则
     */
    protected $rule = [
        'category_name' => 'require',
    ];

    /**
     * 定义错误信息
     */
    protected $message = [
        'category_name' => '分类名称必须填写',
    ];

    /**
     * 定义场景
     */
    protected $scene = [
        'save' => [
            'category_name',
        ],
        'update' => [
            'category_name',
        ],
    ];
}
