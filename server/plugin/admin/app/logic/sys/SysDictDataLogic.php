<?php

namespace plugin\admin\app\logic\sys;

use plugin\admin\basic\think\BaseLogic;
use plugin\admin\exception\ApiException;
use plugin\admin\app\model\sys\SysDictData;
use plugin\admin\app\model\sys\SysDictType;
use plugin\admin\app\cache\DictCache;
use plugin\admin\utils\Helper;

/**
 * 字典类型逻辑层
 */
class SysDictDataLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new SysDictData();
    }

    /**
     * 添加数据
     * @param $data
     * @return mixed
     */
    public function add($data): mixed
    {
        $type = SysDictType::where('id', $data['type_id'])->findOrEmpty();
        if ($type->isEmpty()) {
            throw new ApiException('字典类型不存在');
        }
        $data['code'] = $type->code;
        $model = $this->model->create($data);
        DictCache::clear();
        return $model->getKey();
    }
}
