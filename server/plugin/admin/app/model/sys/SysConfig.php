<?php

namespace plugin\admin\app\model\sys;

use plugin\admin\basic\think\BaseModel;

/**
 * 参数配置模型
 *
 * sys_config 参数配置信息表
 *
 * @property  $id 编号
 * @property  $group_id 组id
 * @property  $key 配置键名
 * @property  $value 配置值
 * @property  $name 配置名称
 * @property  $input_type 数据输入类型
 * @property  $config_select_data 配置选项数据
 * @property  $sort 排序
 * @property  $remark 备注
 * @property  $created_by 创建人
 * @property  $updated_by 更新人
 * @property  $create_time 创建时间
 * @property  $update_time 修改时间
 */
class SysConfig extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    protected $table = 'sys_config';

    public function getConfigSelectDataAttr($value)
    {
        return json_decode($value ?? '', true);
    }

}
