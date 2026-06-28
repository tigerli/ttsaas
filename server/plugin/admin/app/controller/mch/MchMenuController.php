<?php
// +----------------------------------------------------------------------
// | SaaS 模板 - 商户菜单管理控制器
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\mch;

use plugin\admin\app\logic\mch\MchMenuLogic;
use plugin\admin\app\validate\mch\MchMenuValidate;
use plugin\admin\basic\BaseController;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

use OpenApi\Attributes as OA;

/**
 * 商户菜单控制器
 */
#[OA\Tag(name: "商户管理-商户菜单", description: "商户菜单管理接口")]
class MchMenuController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new MchMenuLogic();
        $this->validate = new MchMenuValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/mch/menu/index",
        tags: ["商户管理-商户菜单"],
        summary: "获取商户菜单列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "name", in: "query", description: "菜单名称", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "path", in: "query", description: "菜单路径", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "menu", in: "query", description: "上级菜单", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户菜单数据列表', 'core:mch-menu:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['name', ''],
            ['path', ''],
            ['menu', ''],
            ['status', ''],
        ]);
        $data = $this->logic->tree($where);
        return $this->success($data);
    }

    /**
     * 读取数据
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/mch/menu/read",
        tags: ["商户管理-商户菜单"],
        summary: "获取商户菜单详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "菜单ID", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户菜单数据读取', 'core:mch-menu:read')]
    public function read(Request $request): Response
    {
        $id = $request->input('id', '');
        $model = $this->logic->read($id);
        if ($model) {
            $data = is_array($model) ? $model : $model->toArray();
            return $this->success($data);
        } else {
            return $this->fail('未查找到信息');
        }
    }

    /**
     * 保存数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/mch/menu/save",
        tags: ["商户管理-商户菜单"],
        summary: "添加商户菜单",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string", description: "菜单名称"),
                    new OA\Property(property: "path", type: "string", description: "菜单路径"),
                    new OA\Property(property: "menu", type: "string", description: "上级菜单"),
                    new OA\Property(property: "status", type: "string", description: "状态"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户菜单数据添加', 'core:mch-menu:save')]
    public function save(Request $request): Response
    {
        $data = $request->post();
        $this->validate('save', $data);
        $result = $this->logic->add($data);
        if ($result) {
            return $this->success('添加成功');
        } else {
            return $this->fail('添加失败');
        }
    }

    /**
     * 更新数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/mch/menu/update",
        tags: ["商户管理-商户菜单"],
        summary: "修改商户菜单",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "菜单ID"),
                    new OA\Property(property: "name", type: "string", description: "菜单名称"),
                    new OA\Property(property: "path", type: "string", description: "菜单路径"),
                    new OA\Property(property: "menu", type: "string", description: "上级菜单"),
                    new OA\Property(property: "status", type: "string", description: "状态"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户菜单数据修改', 'core:mch-menu:update')]
    public function update(Request $request): Response
    {
        $data = $request->post();
        $this->validate('update', $data);
        $result = $this->logic->edit($data['id'], $data);
        if ($result) {
            return $this->success('修改成功');
        } else {
            return $this->fail('修改失败');
        }
    }

    /**
     * 删除数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/mch/menu/destroy",
        tags: ["商户管理-商户菜单"],
        summary: "删除商户菜单",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "菜单ID列表"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户菜单数据删除', 'core:mch-menu:destroy')]
    public function destroy(Request $request): Response
    {
        $ids = $request->post('ids', '');
        if (empty($ids)) {
            return $this->fail('请选择要删除的数据');
        }
        $result = $this->logic->destroy($ids);
        if ($result) {
            return $this->success('删除成功');
        } else {
            return $this->fail('删除失败');
        }
    }

    /**
     * 可操作菜单
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/mch/menu/accessMenu",
        tags: ["商户管理-商户菜单"],
        summary: "获取可访问菜单",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function accessMenu(Request $request): Response
    {
        $where = [];
        if ($this->adminId > 1) {
            $data = $this->logic->auth();
        } else {
            $data = $this->logic->tree($where);
        }
        return $this->success($data);
    }
}
