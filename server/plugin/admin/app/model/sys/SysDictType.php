<?php

namespace plugin\admin\app\model\sys;

use plugin\admin\basic\think\BaseModel;

/**
 * 字典类型模型
 *
 * sys_dict_type 字典类型表
 *
 * @property  $id 主键
 * @property  $name 字典名称
 * @property  $code 字典标示
 * @property  $status 状态
 * @property  $remark 备注
 * @property  $created_by 创建者
 * @property  $updated_by 更新者
 * @property  $create_time 创建时间
 * @property  $update_time 修改时间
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
