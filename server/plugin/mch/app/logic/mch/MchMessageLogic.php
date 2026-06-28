<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\logic\mch;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\app\model\mch\MchMessage;
use plugin\mch\app\model\mch\MchMessageRead;
use plugin\mch\exception\ApiException;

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
     * @param mixed $query
     * @return mixed
     */
    public function getList($query): mixed
    {
        $data = parent::getList($query);
        $rows = $data['data'] ?? [];
        if (empty($rows)) {
            return $data;
        }

        $mchNo = $this->requireMchNo();
        $messageIds = array_column($rows, 'id');
        $readIds = (new MchMessageRead())
            ->where('mch_no', $mchNo)
            ->where('mch_user_id', $this->adminInfo['id'] ?? 0)
            ->whereIn('message_id', $messageIds)
            ->column('message_id');
        $readMap = array_flip($readIds);

        foreach ($rows as &$row) {
            $row['read_state'] = isset($readMap[$row['id']]) ? 1 : 0;
        }
        $data['data'] = $rows;
        return $data;
    }

    /**
     * 获取当前用户未读弹窗消息
     *
     * @param int $limit
     * @return array
     */
    public function getUnreadPopup(int $limit = 5): array
    {
        $mchNo = $this->requireMchNo();
        $readMessageIds = (new MchMessageRead())
            ->where('mch_no', $mchNo)
            ->where('mch_user_id', $this->adminInfo['id'] ?? 0)
            ->column('message_id');

        $query = $this->visibleQuery();
        if (!empty($readMessageIds)) {
            $query = $query->whereNotIn('id', $readMessageIds);
        }

        return $query
            ->order('level', 'desc')
            ->order('publish_time', 'desc')
            ->order('id', 'desc')
            ->limit($limit)
            ->select()
            ->toArray();
    }

    /**
     * 搜索
     * @param array $where
     * @return mixed
     */
    public function search(array $where = []): mixed
    {
        $query = $this->visibleQuery();

        if (!empty($where['title'])) {
            $query = $query->where('title', 'like', '%' . $where['title'] . '%');
        }
        if (($where['type'] ?? '') !== '') {
            $query = $query->where('type', $where['type']);
        }
        if (($where['read_state'] ?? '') !== '') {
            $mchNo = $this->requireMchNo();
            $readMessageIds = (new MchMessageRead())
                ->where('mch_no', $mchNo)
                ->where('mch_user_id', $this->adminInfo['id'] ?? 0)
                ->column('message_id');
            if ((int)$where['read_state'] === 1) {
                $query = empty($readMessageIds)
                    ? $query->whereRaw('1 = 0')
                    : $query->whereIn('id', $readMessageIds);
            } else {
                if (!empty($readMessageIds)) {
                    $query = $query->whereNotIn('id', $readMessageIds);
                }
            }
        }
        return $query;
    }

    /**
     * 读取消息详情
     *
     * @param mixed $id
     * @return array
     * @throws ApiException
     */
    public function read($id): array
    {
        $model = $this->visibleQuery()->where('id', $id)->findOrEmpty();
        if ($model->isEmpty()) {
            throw new ApiException('消息不存在');
        }

        $data = $model->toArray();
        $mchNo = $this->requireMchNo();
        $data['read_state'] = (new MchMessageRead())
            ->where('mch_no', $mchNo)
            ->where('message_id', $id)
            ->where('mch_user_id', $this->adminInfo['id'] ?? 0)
            ->find() ? 1 : 0;

        return $data;
    }

    /**
     * 标记已读
     *
     * @param mixed $id
     * @return bool
     * @throws ApiException
     */
    public function markRead($id): bool
    {
        $mchNo = $this->requireMchNo();
        $message = $this->visibleQuery()->where('id', $id)->find();
        if (!$message) {
            throw new ApiException('消息不存在');
        }

        $read = (new MchMessageRead())
            ->where('mch_no', $mchNo)
            ->where('message_id', $id)
            ->where('mch_user_id', $this->adminInfo['id'] ?? 0)
            ->find();

        if (!$read) {
            $read = new MchMessageRead();
            $read->message_id = $id;
            $read->mch_no = $mchNo;
            $read->mch_user_id = $this->adminInfo['id'] ?? 0;
            $read->read_time = date('Y-m-d H:i:s');
            $read->save();
        }

        return true;
    }

    /**
     * 当前商户可见且有效的消息查询
     *
     * @return mixed
     */
    private function visibleQuery(): mixed
    {
        $mchNo = $this->requireMchNo();
        $now = date('Y-m-d H:i:s');

        return $this->model->newQuery()
            ->where(function ($query) use ($mchNo) {
                $query->where('mch_no', $mchNo)->whereOr('mch_no', '');
            })
            ->where('status', 1)
            ->where(function ($query) use ($now) {
                $query->whereNull('publish_time')->whereOr('publish_time', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('expire_time')->whereOr('expire_time', '>=', $now);
            });
    }

    /**
     * 获取当前商户号，商户端业务接口必须有商户上下文
     *
     * @return string
     * @throws ApiException
     */
    private function requireMchNo(): string
    {
        $mchNo = $this->getMchNo();
        if (empty($mchNo)) {
            throw new ApiException('商户信息异常，请重新登录');
        }
        return $mchNo;
    }
}
