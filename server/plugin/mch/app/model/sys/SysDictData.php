<?php

namespace plugin\mch\app\model\sys;

use plugin\mch\basic\think\BaseModel;

/**
 * 字典数据模型
 *
 * sys_dict_data 字典数据表
 */
class SysDictData extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    protected $table = 'sys_dict_data';

    /**
     * 关键字搜索
     */
    public function searchKeywordsAttr($query, $value)
    {
        $query->where('label|code', 'LIKE', "%$value%");
    }
}
