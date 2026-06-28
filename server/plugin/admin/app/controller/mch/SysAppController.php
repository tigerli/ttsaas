<?php

namespace plugin\admin\app\controller\mch;

use OpenApi\Attributes as OA;
use plugin\admin\app\logic\mch\MchAppAuthLogic;
use plugin\admin\app\logic\mch\SysAppLogic;
use plugin\admin\basic\BaseController;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 平台应用控制器
 */
#[OA\Tag(name: "商户管理-应用授权", description: "平台应用和商户应用授权接口")]
class SysAppController extends BaseController
{
    public function __construct()
    {
        $this->logic = new SysAppLogic();
        parent::__construct();
    }

    #[OA\Get(
        path: "/admin/mch/app/index",
        tags: ["商户管理-应用授权"],
        summary: "获取应用列表",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('应用列表', 'mch:app:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['app_name', ''],
            ['app_code', ''],
            ['status', ''],
        ]);
        $query = $this->logic->search($where);
        return $this->success($this->logic->getList($query));
    }

    #[OA\Get(
        path: "/admin/mch/app/read",
        tags: ["商户管理-应用授权"],
        summary: "获取应用详情",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('应用读取', 'mch:app:read')]
    public function read(Request $request): Response
    {
        return $this->success($this->logic->read((int)$request->input('id', 0))->toArray());
    }

    #[OA\Post(
        path: "/admin/mch/app/save",
        tags: ["商户管理-应用授权"],
        summary: "新增应用",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('应用新增', 'mch:app:save')]
    public function save(Request $request): Response
    {
        $this->logic->add($request->post());
        return $this->success('添加成功');
    }

    #[OA\Post(
        path: "/admin/mch/app/update",
        tags: ["商户管理-应用授权"],
        summary: "修改应用",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('应用修改', 'mch:app:update')]
    public function update(Request $request): Response
    {
        $data = $request->post();
        $this->logic->edit((int)($data['id'] ?? 0), $data);
        return $this->success('修改成功');
    }

    #[OA\Post(
        path: "/admin/mch/app/destroy",
        tags: ["商户管理-应用授权"],
        summary: "删除应用",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('应用删除', 'mch:app:destroy')]
    public function destroy(Request $request): Response
    {
        $ids = $request->post('ids', '');
        if (empty($ids)) {
            return $this->fail('请选择要删除的数据');
        }
        $this->logic->destroy($ids);
        return $this->success('删除成功');
    }

    #[OA\Get(
        path: "/admin/mch/app/menuIds",
        tags: ["商户管理-应用授权"],
        summary: "获取应用绑定菜单",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('应用绑定菜单读取', 'mch:app:menu')]
    public function menuIds(Request $request): Response
    {
        return $this->success($this->logic->getMenuIds((int)$request->input('id', 0)));
    }

    #[OA\Post(
        path: "/admin/mch/app/bindMenus",
        tags: ["商户管理-应用授权"],
        summary: "保存应用绑定菜单",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('应用绑定菜单保存', 'mch:app:menu')]
    public function bindMenus(Request $request): Response
    {
        $appId = (int)$request->post('id', 0);
        $menuIds = $request->post('menu_ids', []);
        if (is_string($menuIds)) {
            $menuIds = $menuIds === '' ? [] : explode(',', $menuIds);
        }
        $this->logic->bindMenus($appId, $menuIds);
        return $this->success('保存成功');
    }

    #[OA\Get(
        path: "/admin/mch/app/authList",
        tags: ["商户管理-应用授权"],
        summary: "获取商户应用授权",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户应用授权读取', 'mch:app-auth:read')]
    public function authList(Request $request): Response
    {
        return $this->success((new MchAppAuthLogic())->listByMerchantId((int)$request->input('mch_id', 0)));
    }

    #[OA\Post(
        path: "/admin/mch/app/saveAuth",
        tags: ["商户管理-应用授权"],
        summary: "保存商户应用授权",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户应用授权保存', 'mch:app-auth:save')]
    public function saveAuth(Request $request): Response
    {
        $items = $request->post('items', []);
        if (is_string($items)) {
            $items = json_decode($items, true) ?: [];
        }
        (new MchAppAuthLogic())->saveAuth((int)$request->post('mch_id', 0), $items);
        return $this->success('保存成功');
    }
}
