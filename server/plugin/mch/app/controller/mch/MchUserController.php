<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\controller\mch;

use plugin\mch\basic\BaseController;
use plugin\mch\app\logic\mch\MchUserLogic;
use plugin\mch\app\service\Permission;
use support\Request;
use support\Response;
use OpenApi\Attributes as OA;

/**
 * 商户用户管理控制器
 */
#[OA\Tag(name: "商户用户", description: "商户用户管理接口")]
class MchUserController extends BaseController
{
    /**
     * 构造方法
     */
    public function __construct()
    {
        $this->logic = new MchUserLogic();
        parent::__construct();
    }

    /**
     * 获取用户列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchUser/index",
        tags: ["商户用户"],
        summary: "获取用户列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "status", in: "query", description: "状态", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "keyword", in: "query", description: "关键词", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户用户列表', 'mch:MchUser:index')]
    public function index(Request $request): Response
    {
        $where = [];

        // 商户号过滤
        $where['mch_no'] = $this->mchNo;

        // 状态过滤
        $status = $request->get('status', '');
        if ($status !== '') {
            $where[] = ['status', '=', $status];
        }

        // 关键词搜索
        $keyword = $request->get('keyword', '');
        if ($keyword) {
            $where[] = ['username|realname|phone', 'like', "%{$keyword}%"];
        }

        $query = $this->logic->search($where);
        $list = $this->logic->getList($query);

        return $this->success($list);
    }

    /**
     * 获取用户详情
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/mch/mchUser/read",
        tags: ["商户用户"],
        summary: "获取用户详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "用户ID", schema: new OA\Schema(type: "integer")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户用户读取', 'mch:MchUser:read')]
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
     * 新增用户
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/mch/mchUser/save",
        tags: ["商户用户"],
        summary: "新增用户",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "mch_no", type: "string", description: "商户号"),
                    new OA\Property(property: "username", type: "string", description: "用户名"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户用户添加', 'mch:MchUser:save')]
    public function save(Request $request): Response
    {
        $data = $request->post();

        $data['mch_no'] = $this->mchNo;

        if (empty($data['username'])) {
            return $this->fail('用户名不能为空');
        }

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
     * 编辑用户
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/mch/mchUser/update",
        tags: ["商户用户"],
        summary: "编辑用户",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "用户ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户用户修改', 'mch:MchUser:update')]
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
     * 删除用户
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/mch/mchUser/destroy",
        tags: ["商户用户"],
        summary: "删除用户",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "用户ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户用户删除', 'mch:MchUser:destroy')]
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

    /**
     * 重置密码
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/mch/mchUser/resetPassword",
        tags: ["商户用户"],
        summary: "重置密码",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "用户ID"),
                    new OA\Property(property: "password", type: "string", description: "新密码"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户用户重置密码', 'mch:MchUser:password')]
    public function resetPassword(Request $request): Response
    {
        $id = $request->post('id', 0);
        $password = $request->post('password', '123456');

        if (!$id) {
            return $this->fail('ID不能为空');
        }

        try {
            $this->logic->resetPassword($id, $password);
            return $this->success([], '密码重置成功');
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }
}
