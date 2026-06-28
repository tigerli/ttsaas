<?php
namespace plugin\admin\app\validate\mch;

use plugin\admin\basic\BaseValidate;

/**
 * 商户信息表验证器
 */
class MchInfoValidate extends BaseValidate
{
    /**
     * 定义验证规则
     */
    protected $rule =   [
        'mch_name' => 'require',
        'mch_short_name' => 'require',
        'type' => 'require',
        'contact_name' => 'require',
        'contact_tel' => 'require|mobile',
        'login_username' => 'require|alphaNum',
    ];

    /**
     * 定义错误信息
     */
    protected $message  =   [
        'mch_name' => '商户名称必须填写',
        'mch_short_name' => '商户简称必须填写',
        'type' => '商户类型必须填写',
        'contact_name' => '联系人姓名必须填写',
        'contact_tel' => '联系人手机号必须填写',
        'contact_tel.mobile' => '联系人手机号格式不正确',
        'login_username' => '登录名必须填写',
        'login_username.alphaNum' => '登录名只能包含字母和数字',
    ];

    /**
     * 定义场景
     */
    protected $scene = [
        'save' => [
            'mch_name',
            'mch_short_name',
            'type',
            'contact_name',
            'contact_tel',
            'login_username',
        ],
        'update' => [
            'mch_name',
            'mch_short_name',
            'type',
            'contact_name',
            'contact_tel',
        ],
    ];
}
