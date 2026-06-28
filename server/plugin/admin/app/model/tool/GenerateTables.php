<?php

namespace plugin\admin\app\model\tool;

use plugin\admin\basic\think\BaseModel;

/**
 * 代码生成业务模型
 */
class GenerateTables extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    protected $table = 'tool_gen_tables';

    public function getOptionsAttr($value)
    {
        return json_decode($value ?? '', true);
    }
}
