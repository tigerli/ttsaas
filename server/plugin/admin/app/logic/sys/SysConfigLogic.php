<?php

namespace plugin\admin\app\logic\sys;

use plugin\admin\app\cache\ConfigCache;
use plugin\admin\app\model\sys\SysConfig;
use plugin\admin\app\model\sys\SysConfigGroup;
use plugin\admin\basic\think\BaseLogic;
use plugin\admin\exception\ApiException;
use plugin\admin\utils\Helper;

/**
 * 参数配置逻辑层
 */
class SysConfigLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new SysConfig();
    }

    /**
     * 添加数据
     * @param mixed $data
     * @return mixed
     */
    public function add($data): mixed
    {
        $result = $this->model->create($data);
        $group = SysConfigGroup::find($data['group_id']);
        $this->clearConfigCache($group->code);
        return $result;
    }

    /**
     * 编辑数据
     * @param mixed $id
     * @param mixed $data
     * @return bool
     */
    public function edit($id, $data): bool
    {
        $result = parent::edit($id, $data);
        $group = SysConfigGroup::find($data['group_id']);
        $this->clearConfigCache($group->code);
        return $result;
    }

    /**
     * 批量更新
     * @param mixed $group_id
     * @param mixed $config
     * @return bool
     */
    public function batchUpdate($group_id, $config): bool
    {
        $group = SysConfigGroup::find($group_id);
        if (!$group) {
            throw new ApiException('配置组未找到');
        }
        $saveData = [];
        foreach ($config as $key => $value) {
            $saveData[] = [
                'id' => $value['id'],
                'group_id' => $group_id,
                'name' => $value['name'],
                'key' => $value['key'],
                'value' => $value['value']
            ];
        }
        // upsert: 根据 id 更新，如果不存在则插入
        $this->model->saveAll($saveData);
        $this->clearConfigCache($group->code);
        return true;
    }

    /**
     * 获取配置数据
     * @param mixed $code
     * @return array
     */
    public function getData($code): array
    {
        $group = SysConfigGroup::where('code', $code)->findOrEmpty();
        if (empty($group)) {
            return [];
        }
        $config = SysConfig::where('group_id', $group['id'])->select()->toArray();
        return $config;
    }

    /**
     * 获取配置组
     */
    public function getGroup($config): array
    {
        return ConfigCache::getConfig($config);
    }

    /**
     * 系统配置由后台维护，商户端也可能读取，需要同步清理两端缓存。
     */
    private function clearConfigCache(string $code): void
    {
        ConfigCache::clearConfig($code);
        \plugin\mch\app\cache\ConfigCache::clearConfig($code);
    }
}
