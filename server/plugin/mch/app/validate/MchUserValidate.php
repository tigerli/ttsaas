<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\validate;

/**
 * 商户用户验证器
 */
class MchUserValidate
{
    /**
     * 新增用户验证规则
     * @var array
     */
    public static $addRules = [
        'mch_no' => 'require|string|max:50',
        'username' => 'require|string|max:50',
        'password' => 'require|string|max:50',
        'realname' => 'string|max:50',
        'phone' => 'string|max:20',
        'email' => 'email',
        'status' => 'integer|in:0,1',
        'role_ids' => 'array',
    ];

    /**
     * 编辑用户验证规则
     * @var array
     */
    public static $editRules = [
        'realname' => 'string|max:50',
        'phone' => 'string|max:20',
        'email' => 'email',
        'status' => 'integer|in:0,1',
        'password' => 'string|max:50',
        'role_ids' => 'array',
    ];

    /**
     * 验证数据
     * @param array $data
     * @param array $rules
     * @return array
     */
    public static function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $rule) {
            $ruleArr = explode('|', $rule);

            foreach ($ruleArr as $r) {
                // 验证必填
                if ($r === 'require' && empty($data[$field])) {
                    $errors[$field] = "{$field}不能为空";
                    break;
                }

                // 验证字符串
                if ($r === 'string' && isset($data[$field]) && !is_string($data[$field])) {
                    $errors[$field] = "{$field}必须是字符串";
                    break;
                }

                // 验证数组
                if ($r === 'array' && isset($data[$field]) && !is_array($data[$field])) {
                    $errors[$field] = "{$field}必须是数组";
                    break;
                }

                // 验证整数
                if ($r === 'integer' && isset($data[$field]) && !is_int($data[$field])) {
                    $errors[$field] = "{$field}必须是整数";
                    break;
                }

                // 验证邮箱
                if ($r === 'email' && isset($data[$field]) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "{$field}邮箱格式不正确";
                    break;
                }

                // 验证最大值
                if (strpos($r, 'max:') === 0) {
                    $maxLen = intval(substr($r, 4));
                    if (isset($data[$field]) && strlen($data[$field]) > $maxLen) {
                        $errors[$field] = "{$field}长度不能超过{$maxLen}";
                        break;
                    }
                }

                // 验证枚举
                if (strpos($r, 'in:') === 0) {
                    $values = explode(',', substr($r, 3));
                    if (isset($data[$field]) && !in_array($data[$field], $values)) {
                        $errors[$field] = "{$field}值不合法";
                        break;
                    }
                }
            }
        }

        return $errors;
    }
}
