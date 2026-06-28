<?php

namespace plugin\admin\app\model\tool;

use plugin\admin\basic\think\BaseModel;

/**
 * 代码生成业务字段模型
 */
class GenerateColumns extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    protected $table = 'tool_gen_columns';

    public function getOptionsAttr($value)
    {
        return json_decode($value ?? '', true);
    }
}
