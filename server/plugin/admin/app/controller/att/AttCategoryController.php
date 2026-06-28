<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\att;

use plugin\admin\app\validate\att\AttCategoryValidate;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\att\AttCategoryLogic;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

use OpenApi\Attributes as OA;

/**
 * 附件分类控制器
 */
#[OA\Tag(name: "附件管理-附件分类", description: "附件分类管理接口")]
class AttCategoryController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new AttCategoryLogic();
        $this->validate = new AttCategoryValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/category/index",
        tags: ["附件管理-附件分类"],
        summary: "获取附件分类列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "category_name", in: "query", description: "分类名称", schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件分类列表', 'core:attachment:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['category_name', ''],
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
        path: "/admin/sys/category/read",
        tags: ["附件管理-附件分类"],
        summary: "获取附件分类详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "分类ID", schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件分类读取', 'core:attachment:index')]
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
        path: "/admin/sys/category/save",
        tags: ["附件管理-附件分类"],
        summary: "添加附件分类",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "category_name", type: "string", description: "分类名称"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件分类添加', 'core:attachment:edit')]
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
        path: "/admin/sys/category/update",
        tags: ["附件管理-附件分类"],
        summary: "修改附件分类",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "分类ID"),
                    new OA\Property(property: "category_name", type: "string", description: "分类名称"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件分类修改', 'core:attachment:edit')]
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
        path: "/admin/sys/category/destroy",
        tags: ["附件管理-附件分类"],
        summary: "删除附件分类",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "分类ID，多个用逗号分隔"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件分类删除', 'core:attachment:edit')]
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
