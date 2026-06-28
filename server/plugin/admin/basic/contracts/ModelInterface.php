<?php
namespace plugin\admin\basic\contracts;
/**
 * Model 接口定义
 * 所有 Model 基类必须实现此接口
 */
interface ModelInterface
{
    /**
     * 获取表名
     * @return string
     */
    public function getTableName(): string;

    /**
     * 获取主键名
     * @return string
     */
    public function getPrimaryKeyName(): string;

}
