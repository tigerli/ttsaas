<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\validate\sys\SysDeptValidate;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysDeptLogic;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 部门控制器
 */
#[OA\Tag(name: "部门管理", description: "组织架构部门管理")]
class SysDeptController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysDeptLogic();
        $this->validate = new SysDeptValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/dept/index",
        tags: ["部门管理"],
        summary: "部门列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "name", in: "query", description: "部门名称", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "code", in: "query", description: "部门编码", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('部门数据列表', 'core:dept:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['name', ''],
            ['code', ''],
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
        path: "/admin/sys/dept/read",
        tags: ["部门管理"],
        summary: "部门详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "部门ID", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('部门数据读取', 'core:dept:read')]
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
        path: "/admin/sys/dept/save",
        tags: ["部门管理"],
        summary: "添加部门",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", example: "技术部", description: "部门名称"),
                    new OA\Property(property: "code", type: "string", example: "tech", description: "部门编码"),
                    new OA\Property(property: "parent_id", type: "integer", example: 0, description: "父级部门ID"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('部门数据添加', 'core:dept:save')]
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
        path: "/admin/sys/dept/update",
        tags: ["部门管理"],
        summary: "修改部门",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", example: 1, description: "部门ID"),
                    new OA\Property(property: "name", type: "string", example: "技术部", description: "部门名称"),
                    new OA\Property(property: "code", type: "string", example: "tech", description: "部门编码"),
                    new OA\Property(property: "parent_id", type: "integer", example: 0, description: "父级部门ID"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('部门数据修改', 'core:dept:update')]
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
        path: "/admin/sys/dept/destroy",
        tags: ["部门管理"],
        summary: "删除部门",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "部门ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('部门数据删除', 'core:dept:destroy')]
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
     * 可操作部门
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/dept/accessDept",
        tags: ["部门管理"],
        summary: "访问部门",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string", example: "1"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function accessDept(Request $request): Response
    {
        $where = ['status' => 1];
        $data = $this->logic->accessDept($where);
        return $this->success($data);
    }
}
