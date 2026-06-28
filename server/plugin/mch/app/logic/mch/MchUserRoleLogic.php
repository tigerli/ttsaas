<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\logic\mch;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\app\model\mch\MchUserRole;
use plugin\mch\exception\ApiException;
use support\think\Db;

/**
 * 用户角色关联逻辑层
 */
class MchUserRoleLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new MchUserRole();
    }

    /**
     * 搜索
     * @param array $where
     * @return mixed
     */
    public function search(array $where = []): mixed
    {
        $query = Db::table('mch_user_role')
            ->alias('ur')
            ->join('mch_user u', 'u.id = ur.user_id')
            ->join('mch_role r', 'r.id = ur.role_id')
            ->where('u.mch_no', $this->getScopedMchNo())
            ->where('r.mch_no', $this->getScopedMchNo())
            ->whereNull('u.delete_time')
            ->whereNull('r.delete_time')
            ->field('ur.*');

        if (!empty($where['user_id'])) {
            $query = $query->where('ur.user_id', $where['user_id']);
        }
        if (!empty($where['role_id'])) {
            $query = $query->where('ur.role_id', $where['role_id']);
        }

        return $query;
    }

    public function read($id): mixed
    {
        $data = $this->search()->where('ur.id', $id)->find();
        if (!$data) {
            throw new ApiException('数据不存在');
        }
        return $data;
    }

    public function add(array $data): mixed
    {
        $this->assertUserAndRole((int)$data['user_id'], (int)$data['role_id']);
        return parent::add($data);
    }

    public function edit($id, array $data): mixed
    {
        $current = $this->read($id);
        $userId = (int)($data['user_id'] ?? $current['user_id']);
        $roleId = (int)($data['role_id'] ?? $current['role_id']);
        $this->assertUserAndRole($userId, $roleId);

        unset($data['id']);
        return Db::table('mch_user_role')->where('id', $id)->update($data) !== false;
    }

    public function destroy($ids): bool
    {
        $idList = is_array($ids) ? $ids : array_filter(explode(',', (string)$ids));
        if (!$idList) {
            return false;
        }

        $scopedIds = $this->search()->whereIn('ur.id', $idList)->column('ur.id');
        if (!$scopedIds) {
            throw new ApiException('数据不存在');
        }

        return Db::table('mch_user_role')->whereIn('id', $scopedIds)->delete() !== false;
    }

    private function assertUserAndRole(int $userId, int $roleId): void
    {
        $mchNo = $this->getScopedMchNo();
        $userExists = Db::table('mch_user')
            ->where('id', $userId)
            ->where('mch_no', $mchNo)
            ->whereNull('delete_time')
            ->find();
        $roleExists = Db::table('mch_role')
            ->where('id', $roleId)
            ->where('mch_no', $mchNo)
            ->whereNull('delete_time')
            ->find();

        if (!$userExists || !$roleExists) {
            throw new ApiException('用户或角色不存在');
        }
    }

    private function getScopedMchNo(): string
    {
        $mchNo = $this->adminInfo['mch_no'] ?? '';
        if ($mchNo === '') {
            throw new ApiException('商户号不能为空');
        }
        return $mchNo;
    }
}
