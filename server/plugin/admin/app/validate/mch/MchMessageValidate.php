<?php
namespace plugin\admin\app\validate\mch;

use plugin\admin\basic\BaseValidate;

/**
 * 商户消息验证器
 */
class MchMessageValidate extends BaseValidate
{
    /**
     * 定义验证规则
     */
    protected $rule =   [
        'title' => 'require',
        'content' => 'require',
        'type' => 'require',
    ];

    /**
     * 定义错误信息
     */
    protected $message  =   [
        'title' => '消息标题必须填写',
        'content' => '消息内容必须填写',
        'type' => '消息类型必须填写',
    ];

    /**
     * 定义场景
     */
    protected $scene = [
        'save' => [
            'title',
            'content',
            'type',
        ],
        'update' => [
            'title',
            'content',
            'type',
        ],
    ];

}
