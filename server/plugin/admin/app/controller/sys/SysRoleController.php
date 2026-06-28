<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\model\sys\SysUserRole;
use plugin\admin\basic\BaseController;
use plugin\admin\app\cache\UserInfoCache;
use plugin\admin\app\model\sys\SysUser;
use plugin\admin\app\validate\sys\SysRoleValidate;
use plugin\admin\app\logic\sys\SysRoleLogic;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 角色控制器
 */
#[OA\Tag(name: "角色管理", description: "角色权限和数据权限管理")]
class SysRoleController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysRoleLogic();
        $this->validate = new SysRoleValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/role/index",
        tags: ["角色管理"],
        summary: "角色列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "name", in: "query", description: "角色名称", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "code", in: "query", description: "角色编码", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色数据列表', 'core:role:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['name', ''],
            ['code', ''],
            ['status', ''],
        ]);
        $query = $this->logic->search($where);
        $levelArr = array_column($this->adminInfo['roleList'] ?? [], 'level');
        $maxLevel = !empty($levelArr) ? max($levelArr) : 0;
        $query->where('level', '<', $maxLevel);
        $data = $this->logic->getList($query);
        return $this->success($data);
    }

    /**
     * 读取数据
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/role/read",
        tags: ["角色管理"],
        summary: "角色详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "角色ID", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色数据读取', 'core:role:read')]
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
        path: "/admin/sys/role/save",
        tags: ["角色管理"],
        summary: "添加角色",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", example: "部门经理", description: "角色名称"),
                    new OA\Property(property: "code", type: "string", example: "manager", description: "角色编码"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: "0", description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色数据添加', 'core:role:save')]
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
        path: "/admin/sys/role/update",
        tags: ["角色管理"],
        summary: "修改角色",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", example: 1, description: "角色ID"),
                    new OA\Property(property: "name", type: "string", example: "部门经理", description: "角色名称"),
                    new OA\Property(property: "code", type: "string", example: "manager", description: "角色编码"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: "0", description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色数据修改', 'core:role:update')]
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
        path: "/admin/sys/role/destroy",
        tags: ["角色管理"],
        summary: "删除角色",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "角色ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色数据删除', 'core:role:destroy')]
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
     * 根据角色获取菜单
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/role/getMenuByRole",
        tags: ["角色管理"],
        summary: "角色菜单",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "角色ID", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色数据列表', 'core:role:index')]
    public function getMenuByRole(Request $request): Response
    {
        $id = $request->get('id');
        $data = $this->logic->getMenuByRole($id);
        return $this->success($data);
    }

    /**
     * 菜单权限
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/role/menuPermission",
        tags: ["角色管理"],
        summary: "菜单权限",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", example: 1, description: "角色ID"),
                    new OA\Property(property: "menu_ids", type: "string", example: "1,2,3,4", description: "菜单ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色菜单权限', 'core:role:menu')]
    public function menuPermission(Request $request): Response
    {
        $id = $request->post('id');
        $menu_ids = $request->post('menu_ids');
        $this->logic->saveMenuPermission($id, $menu_ids);
        return $this->success('操作成功');
    }

    /**
     * 根据角色获取部门
     */
    #[OA\Get(
        path: "/admin/sys/role/getDeptByRole",
        tags: ["角色管理"],
        summary: "角色部门",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "角色ID", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色部门数据', 'core:role:index')]
    public function getDeptByRole(Request $request): Response
    {
        $id = $request->get('id');
        $data = $this->logic->getDeptByRole($id);
        return $this->success($data);
    }

    /**
     * 保存数据权限
     */
    #[OA\Post(
        path: "/admin/sys/role/dataPermission",
        tags: ["角色管理"],
        summary: "数据权限",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", example: 1, description: "角色ID"),
                    new OA\Property(property: "dept_ids", type: "string", example: "1,2,3", description: "部门ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色数据权限', 'core:role:dataPermission')]
    public function dataPermission(Request $request): Response
    {
        $data = $request->post();
        $this->logic->saveDeptPermission($data['id'], $data);
        return $this->success('操作成功');
    }

    /**
     * 可操作角色
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/role/accessRole",
        tags: ["角色管理"],
        summary: "访问角色",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string", example: "1"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function accessRole(Request $request): Response
    {
        $where = ['status' => 1];
        $data = $this->logic->accessRole($where);
        return $this->success($data);
    }
}
