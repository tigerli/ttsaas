<?php
// +----------------------------------------------------------------------
// | SaaS 模板 - 商户菜单管理逻辑层
// +----------------------------------------------------------------------
namespace plugin\admin\app\logic\mch;

use plugin\admin\app\model\mch\MchMenu;
use plugin\admin\app\model\mch\MchRoleMenu;
use plugin\admin\basic\think\BaseLogic;
use plugin\admin\exception\ApiException;
use plugin\admin\utils\Arr;
use plugin\admin\utils\Helper;

/**
 * 商户菜单逻辑层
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
     * 数据添加
     */
    public function add($data): mixed
    {
        $data = $this->handleData($data);
        return $this->model->save($data);
    }

    /**
     * 数据修改
     */
    public function edit($id, $data): mixed
    {
        $data = $this->handleData($data);
        if ($data['parent_id'] == $id) {
            throw new ApiException('不能设置父级为自身');
        }
        return $this->model->update($data, ['id' => $id]);
    }

    /**
     * 数据删除
     */
    public function destroy($ids): bool
    {
        $num = $this->model->where('parent_id', 'in', $ids)->count();
        if ($num > 0) {
            throw new ApiException('该菜单下存在子菜单，请先删除子菜单');
        } else {
            return $this->model->destroy($ids);
        }
    }

    /**
     * 数据处理
     */
    protected function handleData($data)
    {
        // 处理上级菜单
        if (empty($data['parent_id']) || $data['parent_id'] == 0) {
            $data['level'] = '0';
            $data['parent_id'] = 0;
        } else {
            $parentMenu = $this->model->findOrEmpty($data['parent_id']);
            $data['level'] = $parentMenu['level'] . $parentMenu['id'] . ',';
        }
        return $data;
    }

    /**
     * 数据树形化
     * @param $where
     * @return array
     */
    public function tree($where = []): array
    {
        $query = $this->search($where);
        $request = request();
        if ($request && $request->input('tree', 'false') === 'true') {
            $query->field('id, id as value, name as label, parent_id, type, slug, is_public');
        }
        $query->order('sort', 'desc');
        $data = $this->getAll($query);
        return Helper::makeTree($data);
    }

    /**
     * 权限菜单
     * @return array
     */
    public function auth(): array
    {
        // TODO: 待实现商户角色菜单关联后完善此方法
        // 目前返回所有启用的菜单
        $where = ['status' => 1];
        $query = $this->search($where);
        $query->field('id, id as value, name as label, parent_id, type');
        $query->order('sort', 'desc');
        $data = $this->getAll($query);
        return Helper::makeTree($data);
    }

    /**
     * 获取全部菜单
     */
    public function getAllMenus(): array
    {
        $query = $this->search(['status' => 1, 'type' => [1, 2, 4]])->order('sort', 'desc');
        $data = $this->getAll($query);
        return Helper::makeArtdMenus($data);
    }

    /**
     * 获取全部权限
     * @return array
     */
    public function getAllAuth(): array
    {
        return MchMenu::where('type', 3)
            ->where('status', 1)
            ->column('slug');
    }

    /**
     * 根据角色获取权限
     * @param $roleIds
     * @return array
     */
    public function getAuthByRole($roleIds): array
    {
        $menuId = MchRoleMenu::whereIn('role_id', $roleIds)->column('menu_id');

        return MchMenu::distinct(true)
            ->where('type', 3)
            ->where('status', 1)
            ->where('id', 'in', array_unique($menuId))
            ->column('slug');
    }

    /**
     * 根据角色获取菜单
     * @param $roleIds
     * @return array
     */
    public function getMenuByRole($roleIds): array
    {
        $menuId = MchRoleMenu::whereIn('role_id', $roleIds)->column('menu_id');

        $data = MchMenu::distinct(true)
            ->where('status', 1)
            ->where('type', 'in', [1, 2, 4])
            ->where('id', 'in', array_unique($menuId))
            ->order('sort', 'desc')
            ->select()
            ->toArray();
        return Helper::makeArtdMenus($data);
    }

    /**
     * 过滤通过角色查询出来的菜单id列表，并去重
     * @param array $roleData
     * @return array
     */
    public function filterMenuIds(array &$roleData): array
    {
        $ids = [];
        foreach ($roleData as $val) {
            foreach ($val['menus'] as $menu) {
                $ids[] = $menu['id'];
            }
        }
        unset($roleData);
        return array_unique($ids);
    }
}
