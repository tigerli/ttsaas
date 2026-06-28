<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\att;

use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\att\AttAttachmentLogic;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

use OpenApi\Attributes as OA;

/**
 * 附件管理控制器
 */
#[OA\Tag(name: "附件管理", description: "附件管理接口")]
class AttAttachmentController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new AttAttachmentLogic();
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/attachment/index",
        tags: ["附件管理"],
        summary: "获取附件列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "origin_name", in: "query", description: "原始文件名", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "category_id", in: "query", description: "分类ID", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "storage_mode", in: "query", description: "存储模式", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "mime_type", in: "query", description: "MIME类型", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "create_time", in: "query", description: "创建时间", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件数据列表', 'core:attachment:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['origin_name', ''],
            ['category_id', ''],
            ['storage_mode', ''],
            ['mime_type', ''],
            ['create_time', ''],
        ]);
        $query = $this->logic->search($where);
        $data = $this->logic->getList($query);
        return $this->success($data);
    }

    /**
     * 更新数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/attachment/update",
        tags: ["附件管理"],
        summary: "修改附件",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "附件ID"),
                    new OA\Property(property: "origin_name", type: "string", description: "原始文件名"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件数据修改', 'core:attachment:edit')]
    public function update(Request $request): Response
    {
        $data = $request->post();
        $result = $this->logic->edit($data['id'], ['origin_name' => $data['origin_name']]);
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
        path: "/admin/sys/attachment/destroy",
        tags: ["附件管理"],
        summary: "删除附件",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "附件ID，多个用逗号分隔"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件数据删除', 'core:attachment:edit')]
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
     * 移动分类
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/attachment/move",
        tags: ["附件管理"],
        summary: "移动附件分类",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "category_id", type: "string", description: "目标分类ID"),
                    new OA\Property(property: "ids", type: "string", description: "附件ID，多个用逗号分隔"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件移动分类', 'core:attachment:edit')]
    public function move(Request $request): Response
    {
        $category_id = $request->post('category_id', '');
        $ids = $request->post('ids', '');
        if (empty($ids) || empty($category_id)) {
            return $this->fail('参数错误，请检查参数');
        }
        $result = $this->logic->move($category_id, $ids);
        if ($result) {
            return $this->success('删除成功');
        } else {
            return $this->fail('删除失败');
        }
    }
}
