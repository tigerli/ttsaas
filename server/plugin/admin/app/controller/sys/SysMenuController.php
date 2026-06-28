<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\cache\UserMenuCache;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysMenuLogic;
use plugin\admin\app\validate\sys\SysMenuValidate;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 菜单控制器
 */
#[OA\Tag(name: "菜单管理", description: "系统菜单和权限管理")]
class SysMenuController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysMenuLogic();
        $this->validate = new SysMenuValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/menu/index",
        tags: ["菜单管理"],
        summary: "菜单列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "name", in: "query", description: "菜单名称", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "path", in: "query", description: "路由路径", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "menu", in: "query", description: "菜单标识", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('菜单数据列表', 'core:menu:index')]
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
        path: "/admin/sys/menu/read",
        tags: ["菜单管理"],
        summary: "菜单详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "菜单ID", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('菜单数据读取', 'core:menu:read')]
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
        path: "/admin/sys/menu/save",
        tags: ["菜单管理"],
        summary: "添加菜单",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", example: "用户管理", description: "菜单名称"),
                    new OA\Property(property: "path", type: "string", example: "/user", description: "路由路径"),
                    new OA\Property(property: "menu", type: "string", example: "user", description: "菜单标识"),
                    new OA\Property(property: "parent_id", type: "integer", example: 0, description: "父级菜单ID"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('菜单数据添加', 'core:menu:save')]
    public function save(Request $request): Response
    {
        $data = $request->post();
        $this->validate('save', $data);
        $result = $this->logic->add($data);
        if ($result) {
            UserMenuCache::clearMenuCache();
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
        path: "/admin/sys/menu/update",
        tags: ["菜单管理"],
        summary: "修改菜单",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", example: 1, description: "菜单ID"),
                    new OA\Property(property: "name", type: "string", example: "用户管理", description: "菜单名称"),
                    new OA\Property(property: "path", type: "string", example: "/user", description: "路由路径"),
                    new OA\Property(property: "menu", type: "string", example: "user", description: "菜单标识"),
                    new OA\Property(property: "parent_id", type: "integer", example: 0, description: "父级菜单ID"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('菜单数据修改', 'core:menu:update')]
    public function update(Request $request): Response
    {
        $data = $request->post();
        $this->validate('update', $data);
        $result = $this->logic->edit($data['id'], $data);
        if ($result) {
            UserMenuCache::clearMenuCache();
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
        path: "/admin/sys/menu/destroy",
        tags: ["菜单管理"],
        summary: "删除菜单",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "菜单ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('菜单数据删除', 'core:menu:destroy')]
    public function destroy(Request $request): Response
    {
        $ids = $request->post('ids', '');
        if (empty($ids)) {
            return $this->fail('请选择要删除的数据');
        }
        $result = $this->logic->destroy($ids);
        if ($result) {
            UserMenuCache::clearMenuCache();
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
        path: "/admin/sys/menu/accessMenu",
        tags: ["菜单管理"],
        summary: "访问菜单",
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
