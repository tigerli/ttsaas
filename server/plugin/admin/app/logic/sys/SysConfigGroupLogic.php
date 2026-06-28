<?php

namespace plugin\admin\app\logic\sys;

use plugin\admin\app\cache\ConfigCache;
use plugin\admin\app\model\sys\SysConfigGroup;
use plugin\admin\basic\think\BaseLogic;
use plugin\admin\exception\ApiException;
use plugin\admin\app\model\sys\SysConfig;
use support\think\Db;

/**
 * 参数配置分组逻辑层
 */
class SysConfigGroupLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new SysConfigGroup();
    }

    /**
     * 删除配置信息
     */
    public function destroy($ids): bool
    {
        $id = $ids[0];
        $model = $this->model->where('id', $id)->findOrEmpty();
        if ($model->isEmpty()) {
            throw new ApiException('配置数据未找到');
        }
        if (in_array(intval($id), [1, 2, 3, 4])) {
            throw new ApiException('系统默认分组，无法删除');
        }
        Db::startTrans();
        try {
            // 删除配置组
            $model->delete();
            // 删除配置组数据
            $typeIds = SysConfig::where('group_id', $id)->column('id');
            SysConfig::destroy($typeIds);
            ConfigCache::clearConfig($model->code);
            \plugin\mch\app\cache\ConfigCache::clearConfig($model->code);
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            throw new ApiException('删除数据异常，请检查');
        }
    }
}
