<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\logic\mch;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\app\model\mch\MchMenu;
use plugin\mch\app\model\mch\MchRoleMenu;
use plugin\mch\exception\ApiException;
use plugin\mch\utils\Helper;
use support\think\Db;

/**
 * 商户菜单逻辑类
 */
class MchMenuLogic extends BaseLogic
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new MchMenu();
    }

    /**
     * 初始化
     * @param mixed $adminInfo
     */
    public function init($adminInfo = []): void
    {
        parent::init($adminInfo);
    }

    /**
     * 获取菜单树
     * @param array $where
     * @param string $order
     * @return array
     */
    public function getTreeList(array $where = [], string $order = 'sort asc'): array
    {
        $query = $this->model->where($where);
        $list = $query->order($order)->select()->toArray();

        return Helper::makeTree($list);
    }

    /**
     * 获取授权菜单树
     * @return array
     */
    public function getPermissionTree(?string $mchNo = null): array
    {
        $query = MchMenu::where('status', 1)->order('sort', 'desc');
        $this->applyAppScope($query, $mchNo);
        $list = $query->select()->toArray();

        return Helper::makeTree($list);
    }

    /**
     * 获取全部菜单
     */
    public function getAllMenus(?string $mchNo = null): array
    {
        $query = $this->search(['status' => 1, 'type' => [1, 2, 4]])->order('sort', 'desc');
        $this->applyAppScope($query, $mchNo);
        $data = $this->getAll($query);
        return Helper::makeArtdMenus($data);
    }

    /**
     * 获取全部权限
     * @return array
     */
    public function getAllAuth(?string $mchNo = null): array
    {
        $query = MchMenu::where('type', 3)
            ->where('status', 1)
            ->whereNotNull('slug')
            ->where('slug', '<>', '');
        $this->applyAppScope($query, $mchNo);
        return $query->column('slug');
    }

    /**
     * 根据角色获取权限
     * @param $roleIds
     * @return array
     */
    public function getAuthByRole($roleIds, ?string $mchNo = null): array
    {
        if (empty($roleIds)) {
            return [];
        }

        $menuId = MchRoleMenu::whereIn('role_id', $roleIds)->column('menu_id');
        if (empty($menuId)) {
            return [];
        }

        $query = MchMenu::distinct(true)
            ->where('type', 3)
            ->where('status', 1)
            ->whereNotNull('slug')
            ->where('slug', '<>', '')
            ->where('id', 'in', array_unique($menuId));
        $this->applyAppScope($query, $mchNo);
        return $query->column('slug');
    }

    /**
     * 根据角色获取菜单
     * @param $roleIds
     * @return array
     */
    public function getMenuByRole($roleIds, ?string $mchNo = null): array
    {
        if (empty($roleIds)) {
            return [];
        }

        $menuId = MchRoleMenu::whereIn('role_id', $roleIds)->column('menu_id');
        if (empty($menuId)) {
            return [];
        }

        $query = MchMenu::distinct(true)
            ->where('status', 1)
            ->where('type', 'in', [1, 2, 4])
            ->where('id', 'in', array_unique($menuId))
            ->order('sort', 'desc');
        $this->applyAppScope($query, $mchNo);
        $data = $query->select()->toArray();
        return Helper::makeArtdMenus($data);
    }

    /**
     * 判断权限 slug 是否在当前商户应用授权范围内。
     */
    public function isPermissionAllowed(?string $mchNo, string $slug): bool
    {
        if ($slug === '') {
            return true;
        }

        $menu = MchMenu::where('slug', $slug)
            ->where('status', 1)
            ->find();
        if (!$menu) {
            return true;
        }

        if ((int)($menu->is_public ?? 0) === 1) {
            return true;
        }

        if (empty($mchNo)) {
            return false;
        }

        return in_array((int)$menu->id, $this->getAuthorizedMenuIds($mchNo), true);
    }

    /**
     * 获取当前商户允许访问的菜单/按钮/API ID 集合。
     */
    public function getAllowedMenuIds(?string $mchNo): array
    {
        $publicIds = MchMenu::where('status', 1)
            ->where('is_public', 1)
            ->column('id');

        $authorizedIds = $this->getAuthorizedMenuIds($mchNo);
        $ids = array_unique(array_map('intval', array_merge($publicIds, $authorizedIds)));
        if (empty($ids)) {
            return [];
        }

        return $this->withParentMenuIds($ids);
    }

    /**
     * 应用授权菜单 ID，不包含公共菜单。
     */
    public function getAuthorizedMenuIds(?string $mchNo): array
    {
        if (empty($mchNo)) {
            return [];
        }

        $now = date('Y-m-d H:i:s');

        $rows = Db::table('mch_app_auth')
            ->alias('aa')
            ->join('sys_app app', 'app.id = aa.app_id')
            ->join('sys_app_mch_menu am', 'am.app_id = aa.app_id')
            ->where('aa.mch_no', $mchNo)
            ->where('aa.status', 1)
            ->where('app.status', 1)
            ->whereNull('aa.delete_time')
            ->whereNull('app.delete_time')
            ->where(function ($query) use ($now) {
                $query->whereNull('aa.start_time')->whereOr('aa.start_time', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('aa.expire_time')->whereOr('aa.expire_time', '>', $now);
            })
            ->distinct(true)
            ->column('am.mch_menu_id');

        return array_map('intval', $rows);
    }

    private function applyAppScope($query, ?string $mchNo): void
    {
        $allowedIds = $this->getAllowedMenuIds($mchNo);
        if (empty($allowedIds)) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->where('id', 'in', $allowedIds);
    }

    private function withParentMenuIds(array $ids): array
    {
        $allIds = $ids;
        $currentIds = $ids;

        while (!empty($currentIds)) {
            $parentIds = MchMenu::where('status', 1)
                ->where('id', 'in', $currentIds)
                ->where('parent_id', '>', 0)
                ->column('parent_id');
            $parentIds = array_diff(array_unique(array_map('intval', $parentIds)), $allIds);
            if (empty($parentIds)) {
                break;
            }
            $allIds = array_merge($allIds, $parentIds);
            $currentIds = $parentIds;
        }

        return array_values(array_unique($allIds));
    }

    /**
     * 新增菜单
     * @param array $data
     * @return bool
     */
    public function add(array $data): bool
    {
        // 检查菜单名称是否存在
        $existMenu = (new MchMenu())
            ->where('parent_id', $data['parent_id'] ?? 0)
            ->where('name', $data['name'])
            ->find();

        if ($existMenu) {
            throw new ApiException('同级菜单名称已存在');
        }

        $menu = new MchMenu();
        $menu->parent_id = $data['parent_id'] ?? 0;
        $menu->name = $data['name'];
        $menu->code = $data['code'] ?? '';
        $menu->slug = $data['slug'] ?? '';
        $menu->type = $data['type'] ?? 2;
        $menu->path = $data['path'] ?? '';
        $menu->icon = $data['icon'] ?? '';
        $menu->component = $data['component'] ?? '';
        $menu->sort = $data['sort'] ?? 0;
        $menu->is_hidden = $data['is_hidden'] ?? 0;
        $menu->is_keep_alive = $data['is_keep_alive'] ?? 0;
        $menu->save();

        return true;
    }

    /**
     * 编辑菜单
     * @param mixed $id
     * @param array $data
     * @return bool
     */
    public function edit($id, array $data): bool
    {
        $menu = $this->model->find($id);
        if (!$menu) {
            throw new ApiException('菜单不存在');
        }

        // 检查是否选择了自己作为父菜单
        if (isset($data['parent_id']) && $data['parent_id'] == $id) {
            throw new ApiException('不能选择自己作为父菜单');
        }

        if (isset($data['parent_id'])) {
            $menu->parent_id = $data['parent_id'];
        }
        if (isset($data['name'])) {
            $menu->name = $data['name'];
        }
        if (isset($data['code'])) {
            $menu->code = $data['code'];
        }
        if (isset($data['slug'])) {
            $menu->slug = $data['slug'];
        }
        if (isset($data['type'])) {
            $menu->type = $data['type'];
        }
        if (isset($data['path'])) {
            $menu->path = $data['path'];
        }
        if (isset($data['icon'])) {
            $menu->icon = $data['icon'];
        }
        if (isset($data['component'])) {
            $menu->component = $data['component'];
        }
        if (isset($data['sort'])) {
            $menu->sort = $data['sort'];
        }
        if (isset($data['is_hidden'])) {
            $menu->is_hidden = $data['is_hidden'];
        }
        if (isset($data['is_keep_alive'])) {
            $menu->is_keep_alive = $data['is_keep_alive'];
        }

        $menu->save();

        return true;
    }

    /**
     * 删除菜单
     * @param mixed $id
     * @return bool
     */
    public function del($id): bool
    {
        $menu = $this->model->find($id);
        if (!$menu) {
            throw new ApiException('菜单不存在');
        }

        // 检查是否有子菜单
        $childCount = (new MchMenu())
            ->where('parent_id', $id)
            ->count();

        if ($childCount > 0) {
            throw new ApiException('存在子菜单，无法删除');
        }

        $menu->delete();

        return true;
    }
}
