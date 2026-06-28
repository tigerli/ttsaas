<?php

namespace plugin\mch\app\logic\sys;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\exception\ApiException;
use plugin\mch\app\model\sys\SysDictType;
use plugin\mch\app\model\sys\SysDictData;
use support\think\Db;

/**
 * 字典类型逻辑层
 */
class SysDictTypeLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new SysDictType();
    }

    public function add($data): mixed
    {
        $model = $this->model->where('code', $data['code'])->findOrEmpty();
        if (!$model->isEmpty()) {
            throw new ApiException('该字典标识已存在');
        }
        return $this->model->save($data);
    }

    public function edit($id, $data): mixed
    {
        Db::startTrans();
        try {
            $result = $this->model->update($data, ['id' => $id]);
            SysDictData::update(['code' => $data['code']], ['type_id' => $id]);
            Db::commit();
            return $result;
        } catch (\Exception $e) {
            Db::rollback();
            throw new ApiException('修改数据异常，请检查');
        }
    }

    public function destroy($ids): bool
    {
        Db::startTrans();
        try {
            $result = $this->model->destroy($ids);
            $typeIds = SysDictData::where('type_id', 'in', $ids)->column('id');
            SysDictData::destroy($typeIds);
            Db::commit();
            return $result;
        } catch (\Exception $e) {
            Db::rollback();
            throw new ApiException('删除数据异常，请检查');
        }
    }

    public function getDictAll(): array
    {
        $data = $this->model->where('status', 1)->field('id, name, code, remark')
            ->with([
                'dicts' => function ($query) {
                    $query->where('status', 1)->field('id, type_id, label, value, color, code, sort')->order('sort', 'desc');
                }
            ])->select()->toArray();
        return $this->packageDict($data, 'code');
    }

    private function packageDict($array, $field): array
    {
        $result = [];
        foreach ($array as $item) {
            if (isset($item[$field])) {
                if (isset($result[$item[$field]])) {
                    $result[$item[$field]] = [($result[$item[$field]])];
                    $result[$item[$field]][] = $item['dicts'];
                } else {
                    $result[$item[$field]] = $item['dicts'];
                }
            }
        }
        return $result;
    }
}
