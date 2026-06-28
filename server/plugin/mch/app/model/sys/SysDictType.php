<?php

namespace plugin\mch\app\model\sys;

use plugin\mch\basic\think\BaseModel;

/**
 * 字典类型模型
 *
 * sys_dict_type 字典类型表
 */
class SysDictType extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    protected $table = 'sys_dict_type';

    /**
     * 关联字典数据
     */
    public function dicts()
    {
        return $this->hasMany(SysDictData::class, 'type_id', 'id');
    }
}
