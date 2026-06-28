<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\controller\mch;

use plugin\mch\basic\BaseController;
use plugin\mch\app\logic\mch\MchMenuLogic;
use plugin\mch\app\logic\mch\MchRoleLogic;
use plugin\mch\app\service\Permission;
use support\Request;
use support\Response;
use OpenApi\Attributes as OA;

/**
 * 商户角色管理控制器
 */
#[OA\Tag(name: "商户角色", description: "商户角色管理接口")]
class MchRoleController extends BaseController
{
    /**
     * 构造方法
     */
    public function __construct()
    {
        $this->logic = new MchRoleLogic();
        parent::__construct();
    }

    /**
     * 获取角色列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchRole/index",
        tags: ["商户角色"],
        summary: "获取角色列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "mch_no", in: "query", description: "商户号", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户角色列表', 'mch:MchRole:index')]
    public function index(Request $request): Response
    {
        $where = [
            'mch_no' => $this->mchNo,
        ];

        $query = $this->logic->search($where);
        $list = $this->logic->getList($query);

        return $this->success($list);
    }

    /**
     * 获取角色详情
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchRole/read",
        tags: ["商户角色"],
        summary: "获取角色详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "角色ID", schema: new OA\Schema(type: "integer")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户角色读取', 'mch:MchRole:read')]
    public function read(Request $request): Response
    {
        $id = $request->get('id', 0);

        if (!$id) {
            return $this->fail('ID不能为空');
        }

        $detail = $this->logic->getDetail($id);

        return $this->success($detail);
    }

    public function detail(Request $request): Response
    {
        return $this->read($request);
    }

    /**
     * 获取角色授权菜单树
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchRole/menuTree",
        tags: ["商户角色"],
        summary: "获取角色授权菜单树",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户角色授权菜单树', 'mch:MchRole:menuTree')]
    public function menuTree(Request $request): Response
    {
        return $this->success((new MchMenuLogic())->getPermissionTree($this->mchNo));
    }

    /**
     * 新增角色
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/mch/mchRole/save",
        tags: ["商户角色"],
        summary: "新增角色",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string", description: "角色名称"),
                    new OA\Property(property: "code", type: "string", description: "角色编码"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户角色添加', 'mch:MchRole:save')]
    public function save(Request $request): Response
    {
        $data = $request->post();
        // 验证必填字段
        if (empty($data['name']) || empty($data['code'])) {
            return $this->fail('角色名称和编码不能为空');
        }
        $data['mch_no'] = $this->mchNo;
        try {
            $this->logic->add($data);
            return $this->success([], '添加成功');
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    public function add(Request $request): Response
    {
        return $this->save($request);
    }

    /**
     * 编辑角色
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/mch/mchRole/update",
        tags: ["商户角色"],
        summary: "编辑角色",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "角色ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户角色修改', 'mch:MchRole:update')]
    public function update(Request $request): Response
    {
        $id = $request->post('id', 0);

        if (!$id) {
            return $this->fail('ID不能为空');
        }

        $data = $request->post();

        try {
            $this->logic->edit($id, $data);
            return $this->success([], '编辑成功');
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    public function edit(Request $request): Response
    {
        return $this->update($request);
    }

    /**
     * 删除角色
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/mch/mchRole/destroy",
        tags: ["商户角色"],
        summary: "删除角色",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "角色ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户角色删除', 'mch:MchRole:destroy')]
    public function destroy(Request $request): Response
    {
        $id = $request->post('id', 0);

        if (!$id) {
            return $this->fail('ID不能为空');
        }

        try {
            $this->logic->del($id);
            return $this->success([], '删除成功');
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    public function del(Request $request): Response
    {
        return $this->destroy($request);
    }
}
