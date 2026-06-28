<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\logic\mch;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\app\model\mch\MchRole;
use plugin\mch\app\model\mch\MchRoleMenu;
use plugin\mch\exception\ApiException;

/**
 * 商户角色逻辑类
 */
class MchRoleLogic extends BaseLogic
{
    /**
     * 初始化
     * @param mixed $adminInfo
     */
    public function init($adminInfo = []): void
    {
        parent::init($adminInfo);
        $this->model = new MchRole();
    }

    /**
     * 获取角色列表
     * @param array $where
     * @param string $order
     * @return array
     */
    public function getListData(array $where = [], string $order = 'create_time desc'): array
    {
        $query = $this->model->where($where);
        $list = $query->order($order)->select()->toArray();

        // 获取角色的菜单权限
        foreach ($list as &$item) {
            $menuIds = (new MchRoleMenu())
                ->where('role_id', $item['id'])
                ->column('menu_id');
            $item['menu_ids'] = $menuIds;
        }

        return $list;
    }

    /**
     * 获取角色详情（含菜单权限）
     * @param int $id
     * @return array
     */
    public function getDetail(int $id): array
    {
        $role = $this->getScopedRole($id);
        $data = $role->toArray();
        $menuIds = (new MchRoleMenu())
            ->where('role_id', $id)
            ->column('menu_id');
        $data['menu_ids'] = $this->filterAllowedMenuIds($menuIds);
        return $data;
    }

    /**
     * 新增角色
     * @param array $data
     * @return bool
     */
    public function add(array $data): bool
    {
        // 检查角色编码是否存在
        $existRole = (new MchRole())
            ->where('mch_no', $data['mch_no'])
            ->where('code', $data['code'])
            ->find();

        if ($existRole) {
            throw new ApiException('角色编码已存在');
        }

        $role = new MchRole();
        $role->mch_no = $data['mch_no'];
        $role->name = $data['name'];
        $role->code = $data['code'];
        $role->sort = $data['sort'] ?? 0;
        $role->status = $data['status'] ?? 1;
        $role->remark = $data['remark'] ?? '';
        $role->save();

        // 分配菜单权限
        $menuIds = $this->filterAllowedMenuIds($data['menu_ids'] ?? []);
        if (!empty($menuIds)) {
            foreach ($menuIds as $menuId) {
                $roleMenu = new MchRoleMenu();
                $roleMenu->role_id = $role->id;
                $roleMenu->menu_id = $menuId;
                $roleMenu->save();
            }
        }

        return true;
    }

    /**
     * 编辑角色
     * @param mixed $id
     * @param array $data
     * @return bool
     */
    public function edit($id, array $data): bool
    {
        $role = $this->getScopedRole($id);

        // 更新角色信息
        if (isset($data['name'])) {
            $role->name = $data['name'];
        }
        if (isset($data['sort'])) {
            $role->sort = $data['sort'];
        }
        if (isset($data['status'])) {
            $role->status = $data['status'];
        }
        if (isset($data['remark'])) {
            $role->remark = $data['remark'];
        }
        $role->save();

        // 更新菜单权限
        if (isset($data['menu_ids'])) {
            // 删除旧菜单
            (new MchRoleMenu())->where('role_id', $id)->delete();

            // 添加新菜单
            foreach ($this->filterAllowedMenuIds($data['menu_ids']) as $menuId) {
                $roleMenu = new MchRoleMenu();
                $roleMenu->role_id = $id;
                $roleMenu->menu_id = $menuId;
                $roleMenu->save();
            }
        }

        return true;
    }

    /**
     * 删除角色
     * @param mixed $id
     * @return bool
     */
    public function del($id): bool
    {
        $role = $this->getScopedRole($id);

        // 检查是否有用户使用该角色
        $userCount = (new \plugin\mch\app\model\mch\MchUserRole())
            ->where('role_id', $id)
            ->count();

        if ($userCount > 0) {
            throw new ApiException('该角色下有用户，无法删除');
        }

        // 删除角色
        $role->delete();

        // 删除菜单关联
        (new MchRoleMenu())->where('role_id', $id)->delete();

        // 删除用户角色关联
        (new \plugin\mch\app\model\mch\MchUserRole())
            ->where('role_id', $id)
            ->delete();

        return true;
    }

    private function getScopedRole($id): MchRole
    {
        $query = $this->model->where('id', $id);
        $mchNo = $this->adminInfo['mch_no'] ?? null;
        if ($mchNo) {
            $query->where('mch_no', $mchNo);
        }

        $role = $query->findOrEmpty();
        if ($role->isEmpty()) {
            throw new ApiException('角色不存在');
        }

        return $role;
    }

    private function filterAllowedMenuIds(array $menuIds): array
    {
        $mchNo = $this->adminInfo['mch_no'] ?? '';
        if ($mchNo === '') {
            return [];
        }

        $allowedIds = (new MchMenuLogic())->getAllowedMenuIds($mchNo);
        return array_values(array_intersect(
            array_unique(array_map('intval', $menuIds)),
            $allowedIds
        ));
    }
}
