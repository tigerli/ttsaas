<?php

namespace plugin\mch\app\logic\sys;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\exception\ApiException;
use plugin\mch\app\model\sys\SysDictData;
use plugin\mch\app\model\sys\SysDictType;
use plugin\mch\app\cache\DictCache;
use plugin\mch\utils\Helper;

/**
 * 字典数据逻辑层
 */
class SysDictDataLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new SysDictData();
    }

    public function add($data): mixed
    {
        $type = SystemDictType::where('id', $data['type_id'])->findOrEmpty();
        if ($type->isEmpty()) {
            throw new ApiException('字典类型不存在');
        }
        $data['code'] = $type->code;
        $model = $this->model->create($data);
        DictCache::clear();
        return $model->getKey();
    }
}
