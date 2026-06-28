<?php

namespace plugin\mch\app\service;

/**
 * 参数脱敏服务
 */
class ParamsDesensitizeService
{
    /**
     * 敏感字段列表
     */
    protected static $secretFields = [
        'privateKey',
        'certSerialNo',
        'apiSecret',
        'appSecret',
        'mchSecret',
        'password',
    ];

    /**
     * 脱敏处理
     */
    public static function desensitize($params)
    {
        if (empty($params)) {
            return $params;
        }

        $paramsArray = is_string($params) ? json_decode($params, true) : $params;

        if (!is_array($paramsArray)) {
            return $params;
        }

        foreach ($paramsArray as $code => $value) {
            if (in_array($code, self::$secretFields) && !empty($value)) {
                // 脱敏处理：保留前后各10个字符
                $len = strlen($value);
                if ($len > 20) {
                    $paramsArray[$code] = substr($value, 0, 10) . '****' . substr($value, -10);
                } else {
                    $paramsArray[$code] = '****';
                }
            }
        }

        return is_string($params) ? json_encode($paramsArray, JSON_UNESCAPED_UNICODE) : $paramsArray;
    }
}
