<?php

namespace plugin\admin\service;

/**
 * 费率转换服务
 * 
 * 前端显示：百分比 (0.6 表示 0.6%)
 * 数据库存储：小数 (0.006 表示 0.6%)
 */
class RateConvertService
{
    /**
     * 转为存储格式（小数）
     * 前端传入 0.6 表示 0.6%
     */
    public static function toStorage($displayRate)
    {
        if (empty($displayRate)) {
            return 0;
        }

        return $displayRate / 100;
    }

    /**
     * 转为显示格式（百分比）
     * 数据库 0.006 表示 0.6%
     */
    public static function toDisplay($storageRate)
    {
        if (empty($storageRate)) {
            return 0;
        }

        return $storageRate * 100;
    }
}
