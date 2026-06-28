<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\controller\mch;

use plugin\mch\basic\BaseController;
use plugin\mch\app\logic\mch\MchMessageLogic;
use plugin\mch\app\validate\MchMessageValidate;
use plugin\mch\app\service\Permission;
use support\Request;
use support\Response;
use OpenApi\Attributes as OA;

/**
 * 消息中心控制器
 */
#[OA\Tag(name: "消息中心", description: "商户消息接口")]
class MchMessageController extends BaseController
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->logic = new MchMessageLogic();
        $this->validate = new MchMessageValidate();
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchMessage/index",
        tags: ["消息中心"],
        summary: "消息列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "title", in: "query", description: "消息标题", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "type", in: "query", description: "消息类型", schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "read_state", in: "query", description: "阅读状态", schema: new OA\Schema(type: "integer")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('消息列表', 'mch_message:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['title', ''],
            ['type', ''],
            ['read_state', ''],
        ]);
        $query = $this->logic->search($where);
        $data = $this->logic->getList($query);
        return $this->success($data);
    }

    /**
     * 未读弹窗消息
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchMessage/unreadPopup",
        tags: ["消息中心"],
        summary: "未读弹窗消息",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('消息列表', 'mch_message:index')]
    public function unreadPopup(Request $request): Response
    {
        $limit = (int)$request->input('limit', 5);
        $limit = max(1, min($limit, 10));
        return $this->success($this->logic->getUnreadPopup($limit));
    }

    /**
     * 读取数据
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchMessage/read",
        tags: ["消息中心"],
        summary: "读取消息",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "消息ID", schema: new OA\Schema(type: "integer")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('消息读取', 'mch_message:read')]
    public function read(Request $request): Response
    {
        $id = $request->input('id', '');
        return $this->success($this->logic->read($id));
    }

    #[OA\Post(
        path: "/mch/mchMessage/markRead",
        tags: ["消息中心"],
        summary: "标记已读",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "消息ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('消息标记已读', 'mch_message:markRead')]
    public function markRead(Request $request): Response
    {
        $id = $request->input('id', '');
        if (empty($id)) {
            return $this->fail('消息ID不能为空');
        }

        try {
            $result = $this->logic->markRead($id);
            if ($result) {
                return $this->success('标记成功');
            } else {
                return $this->fail('标记失败');
            }
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }
}
