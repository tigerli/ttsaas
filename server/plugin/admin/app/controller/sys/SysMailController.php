<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\service\Permission;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysMailLogic;
use plugin\admin\app\validate\sys\SysMailValidate;
use support\Request;
use support\Response;

/**
 * 邮件记录控制器
 */
#[OA\Tag(name: "邮件记录", description: "邮件发送日志管理")]
class SysMailController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysMailLogic();
        $this->validate = new SysMailValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/email/index",
        tags: ["邮件记录"],
        summary: "邮件列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "gateway", in: "query", description: "邮件网关", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "from", in: "query", description: "发件人", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "code", in: "query", description: "验证码", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "email", in: "query", description: "收件人邮箱", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "create_time", in: "query", description: "创建时间", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('邮件日志列表', 'core:email:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['gateway', ''],
            ['from', ''],
            ['code', ''],
            ['email', ''],
            ['status', ''],
            ['create_time', ''],
        ]);
        $query = $this->logic->search($where);
        $data = $this->logic->getList($query);
        return $this->success($data);
    }

    /**
     * 删除数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/email/destroy",
        tags: ["邮件记录"],
        summary: "删除邮件",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "邮件ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('邮件日志删除', 'core:email:destroy')]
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
