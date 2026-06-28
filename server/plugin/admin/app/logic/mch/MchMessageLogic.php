<?php

namespace plugin\admin\app\logic\mch;

use plugin\admin\basic\think\BaseLogic;
use plugin\admin\app\model\msg\MchMessage;
use plugin\admin\app\model\mch\MchInfo;

/**
 * 商户消息逻辑层
 */
class MchMessageLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new MchMessage();
    }

    /**
     * 获取列表数据
     */
    public function getList($query): mixed
    {
        $query->order('create_time', 'desc');
        $data = parent::getList($query);
        $rows = $data['data'] ?? [];
        if (empty($rows)) {
            return $data;
        }

        $mchNos = array_values(array_unique(array_filter(array_column($rows, 'mch_no'))));
        $merchantMap = [];
        if (!empty($mchNos)) {
            $merchants = MchInfo::whereIn('mch_no', $mchNos)->select()->toArray();
            foreach ($merchants as $merchant) {
                $merchantMap[$merchant['mch_no']] = $merchant['mch_short_name'] ?: ($merchant['mch_name'] ?: $merchant['mch_no']);
            }
        }

        foreach ($rows as &$row) {
            $row['target_name'] = empty($row['mch_no']) ? '全体商户' : ($merchantMap[$row['mch_no']] ?? $row['mch_no']);
        }
        unset($row);
        $data['data'] = $rows;
        return $data;
    }

    /**
     * 搜索
     */
    public function search(array $where = []): mixed
    {
        $query = $this->model;

        if (!empty($where['mch_no'])) {
            $query = $query->where('mch_no', $where['mch_no']);
        }
        if (!empty($where['title'])) {
            $query = $query->where('title', 'like', '%' . $where['title'] . '%');
        }
        if (($where['type'] ?? '') !== '') {
            $query = $query->where('type', $where['type']);
        }
        if (($where['status'] ?? '') !== '') {
            $query = $query->where('status', $where['status']);
        }

        return $query;
    }

    /**
     * 发布商户消息
     */
    public function add(array $data): mixed
    {
        unset($data['target_scope']);
        $data['mch_no'] = empty($data['mch_no']) ? '' : $data['mch_no'];
        $data['publish_time'] = $data['publish_time'] ?? date('Y-m-d H:i:s');
        $data['expire_time'] = empty($data['expire_time']) ? null : $data['expire_time'];
        $data['status'] = $data['status'] ?? 1;
        return parent::add($data);
    }

    /**
     * 修改商户消息
     */
    public function edit($id, array $data): mixed
    {
        unset($data['target_scope']);
        $data['mch_no'] = empty($data['mch_no']) ? '' : $data['mch_no'];
        $data['expire_time'] = empty($data['expire_time']) ? null : $data['expire_time'];
        return parent::edit($id, $data);
    }
}
