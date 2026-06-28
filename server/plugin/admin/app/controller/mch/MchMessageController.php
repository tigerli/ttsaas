<?php

namespace plugin\admin\app\controller\mch;

use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\mch\MchMessageLogic;
use plugin\admin\app\validate\mch\MchMessageValidate;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

use OpenApi\Attributes as OA;

/**
 * 商户消息控制器
 */
#[OA\Tag(name: "商户管理-商户消息", description: "商户消息管理接口")]
class MchMessageController extends BaseController
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->logic = new MchMessageLogic();
        $this->validate = new MchMessageValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/mch/message/index",
        tags: ["商户管理-商户消息"],
        summary: "获取商户消息列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "mch_no", in: "query", description: "商户号", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "title", in: "query", description: "消息标题", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "type", in: "query", description: "消息类型", schema: new OA\Schema(type: "integer")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户消息列表', 'mch_message:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['mch_no', ''],
            ['title', ''],
            ['type', ''],
            ['status', ''],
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
        path: "/admin/mch/message/read",
        tags: ["商户管理-商户消息"],
        summary: "获取商户消息详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "记录ID", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户消息读取', 'mch_message:read')]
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
        path: "/admin/mch/message/save",
        tags: ["商户管理-商户消息"],
        summary: "发布商户消息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "mch_no", type: "string", description: "商户号，留空表示全体商户"),
                    new OA\Property(property: "title", type: "string", description: "消息标题"),
                    new OA\Property(property: "content", type: "string", description: "消息内容"),
                    new OA\Property(property: "type", type: "integer", description: "消息类型"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户消息发布', 'mch_message:save')]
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
        path: "/admin/mch/message/update",
        tags: ["商户管理-商户消息"],
        summary: "修改商户消息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "记录ID"),
                    new OA\Property(property: "title", type: "string", description: "消息标题"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户消息修改', 'mch_message:update')]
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
        path: "/admin/mch/message/destroy",
        tags: ["商户管理-商户消息"],
        summary: "删除商户消息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "记录ID列表"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户消息删除', 'mch_message:destroy')]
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
