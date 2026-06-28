<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\logic\mch;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\app\model\mch\MchRoleMenu;
use plugin\mch\exception\ApiException;
use support\think\Db;

/**
 * 角色菜单关联逻辑层
 */
class MchRoleMenuLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new MchRoleMenu();
    }

    /**
     * 搜索
     * @param array $where
     * @return mixed
     */
    public function search(array $where = []): mixed
    {
        $query = Db::table('mch_role_menu')
            ->alias('rm')
            ->join('mch_role r', 'r.id = rm.role_id')
            ->where('r.mch_no', $this->getScopedMchNo())
            ->whereNull('r.delete_time')
            ->field('rm.*');

        if (!empty($where['role_id'])) {
            $query = $query->where('rm.role_id', $where['role_id']);
        }
        if (!empty($where['menu_id'])) {
            $query = $query->where('rm.menu_id', $where['menu_id']);
        }

        return $query;
    }

    public function read($id): mixed
    {
        $data = $this->search()->where('rm.id', $id)->find();
        if (!$data) {
            throw new ApiException('数据不存在');
        }
        return $data;
    }

    public function add(array $data): mixed
    {
        $this->assertRoleAndMenu((int)$data['role_id'], (int)$data['menu_id']);
        return parent::add($data);
    }

    public function edit($id, array $data): mixed
    {
        $current = $this->read($id);
        $roleId = (int)($data['role_id'] ?? $current['role_id']);
        $menuId = (int)($data['menu_id'] ?? $current['menu_id']);
        $this->assertRoleAndMenu($roleId, $menuId);

        unset($data['id']);
        return Db::table('mch_role_menu')->where('id', $id)->update($data) !== false;
    }

    public function destroy($ids): bool
    {
        $idList = is_array($ids) ? $ids : array_filter(explode(',', (string)$ids));
        if (!$idList) {
            return false;
        }

        $scopedIds = $this->search()->whereIn('rm.id', $idList)->column('rm.id');
        if (!$scopedIds) {
            throw new ApiException('数据不存在');
        }

        return Db::table('mch_role_menu')->whereIn('id', $scopedIds)->delete() !== false;
    }

    private function assertRoleAndMenu(int $roleId, int $menuId): void
    {
        $roleExists = Db::table('mch_role')
            ->where('id', $roleId)
            ->where('mch_no', $this->getScopedMchNo())
            ->whereNull('delete_time')
            ->find();
        $allowedMenuIds = (new MchMenuLogic())->getAllowedMenuIds($this->getScopedMchNo());
        $menuExists = in_array($menuId, $allowedMenuIds, true) && Db::table('mch_menu')
            ->where('id', $menuId)
            ->where('status', 1)
            ->whereNull('delete_time')
            ->find();

        if (!$roleExists || !$menuExists) {
            throw new ApiException('角色或菜单不存在');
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
