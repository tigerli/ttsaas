<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysLoginLogLogic;
use plugin\admin\app\logic\sys\SysOperLogLogic;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 日志控制器
 */
#[OA\Tag(name: "系统日志", description: "登录日志和操作日志管理")]
class SysLogController extends BaseController
{

    /**
     * 登录日志列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/log/getLoginLogPageList",
        tags: ["系统日志"],
        summary: "登录日志",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "login_time", in: "query", description: "登录时间", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "username", in: "query", description: "用户名", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "ip", in: "query", description: "IP地址", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('登录日志列表', 'core:logs:login')]
    public function getLoginLogPageList(Request $request): Response
    {
        $where = $request->more([
            ['login_time', ''],
            ['username', ''],
            ['status', ''],
            ['ip', ''],
        ]);
        $logic = new SysLoginLogLogic();
        $query = $logic->search($where);
        $data = $logic->getList($query);
        return $this->success($data);
    }

    /**
     * 删除登录日志
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/log/deleteLoginLog",
        tags: ["系统日志"],
        summary: "删除登录日志",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "日志ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('登录日志删除', 'core:logs:deleteLogin')]
    public function deleteLoginLog(Request $request): Response
    {
        $ids = $request->input('ids', '');
        $logic = new SysLoginLogLogic();
        if (!empty($ids)) {
            $logic->destroy($ids);
            return $this->success('删除成功');
        } else {
            return $this->fail('参数错误，请检查');
        }
    }

    /**
     * 操作日志列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/log/getOperLogPageList",
        tags: ["系统日志"],
        summary: "操作日志",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "create_time", in: "query", description: "创建时间", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "username", in: "query", description: "用户名", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "service_name", in: "query", description: "操作名称", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "router", in: "query", description: "路由", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "ip", in: "query", description: "IP地址", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('操作日志列表', 'core:logs:Oper')]
    public function getOperLogPageList(Request $request): Response
    {
        $where = $request->more([
            ['create_time', ''],
            ['username', ''],
            ['service_name', ''],
            ['router', ''],
            ['ip', ''],
        ]);
        $logic = new SysOperLogLogic();
        $logic->init($this->adminInfo);
        $query = $logic->search($where);
        $data = $logic->getList($query);
        return $this->success($data);
    }

    /**
     * 删除操作日志
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/log/deleteOperLog",
        tags: ["系统日志"],
        summary: "删除操作日志",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "日志ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('操作日志删除', 'core:logs:deleteOper')]
    public function deleteOperLog(Request $request): Response
    {
        $ids = $request->input('ids', '');
        $logic = new SysOperLogLogic();
        if (!empty($ids)) {
            $logic->destroy($ids);
            return $this->success('删除成功');
        } else {
            return $this->fail('参数错误，请检查');
        }
    }
}
