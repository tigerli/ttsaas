<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\controller\mch;

use plugin\mch\basic\BaseController;
use plugin\mch\app\logic\mch\MchRoleMenuLogic;
use plugin\mch\app\validate\MchRoleMenuValidate;
use plugin\mch\app\service\Permission;
use support\Request;
use support\Response;
use OpenApi\Attributes as OA;

/**
 * 角色菜单关联控制器
 */
#[OA\Tag(name: "角色菜单", description: "角色菜单关联管理接口")]
class MchRoleMenuController extends BaseController
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->logic = new MchRoleMenuLogic();
        $this->validate = new MchRoleMenuValidate();
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchRoleMenu/index",
        tags: ["角色菜单"],
        summary: "数据列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "role_id", in: "query", description: "角色ID", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "menu_id", in: "query", description: "菜单ID", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色菜单关联列表', 'mch_role_menu:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['role_id', ''],
            ['menu_id', ''],
        ]);
        $query = $this->logic->search($where);
        $data = $this->logic->getList($query);
        return $this->success($data);
    }

    /**
     * 读取数据
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchRoleMenu/read",
        tags: ["角色菜单"],
        summary: "读取数据",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "记录ID", schema: new OA\Schema(type: "integer")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色菜单关联读取', 'mch_role_menu:read')]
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
        path: "/mch/mchRoleMenu/save",
        tags: ["角色菜单"],
        summary: "保存数据",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "role_id", type: "string", description: "角色ID"),
                    new OA\Property(property: "menu_id", type: "string", description: "菜单ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色菜单关联添加', 'mch_role_menu:save')]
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
        path: "/mch/mchRoleMenu/update",
        tags: ["角色菜单"],
        summary: "更新数据",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "记录ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色菜单关联修改', 'mch_role_menu:update')]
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
        path: "/mch/mchRoleMenu/destroy",
        tags: ["角色菜单"],
        summary: "删除数据",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "要删除的ID列表"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('角色菜单关联删除', 'mch_role_menu:destroy')]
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
}
