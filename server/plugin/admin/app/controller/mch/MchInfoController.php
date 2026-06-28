<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\mch;

use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\mch\MchInfoLogic;
use plugin\admin\app\validate\mch\MchInfoValidate;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

use OpenApi\Attributes as OA;

/**
 * 商户信息表控制器
 */
#[OA\Tag(name: "商户管理-商户信息", description: "商户信息管理接口")]
class MchInfoController extends BaseController
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->logic = new MchInfoLogic();
        $this->validate = new MchInfoValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/mch/info/index",
        tags: ["商户管理-商户信息"],
        summary: "获取商户信息列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "mch_name", in: "query", description: "商户名称", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "mch_short_name", in: "query", description: "商户简称", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "type", in: "query", description: "商户类型", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "contact_name", in: "query", description: "联系人姓名", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户信息表列表', 'mch:MchInfo:mch:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['mch_name', ''],
            ['mch_short_name', ''],
            ['type', ''],
            ['mch_status', ''],
            ['contact_name', ''],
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
        path: "/admin/mch/info/read",
        tags: ["商户管理-商户信息"],
        summary: "获取商户信息详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "商户ID", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户信息表读取', 'mch:MchInfo:mch:read')]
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
     * 商户管理员列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/mch/info/adminUsers",
        tags: ["商户管理-商户信息"],
        summary: "获取商户管理员列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "商户ID", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户信息表读取', 'mch:MchInfo:mch:read')]
    public function adminUsers(Request $request): Response
    {
        $id = $request->input('id', '');
        if (empty($id)) {
            return $this->fail('商户ID不能为空');
        }
        $page = (int)$request->input('page', 1);
        $limit = (int)$request->input('limit', 10);
        return $this->success($this->logic->getAdminUsers($id, $page, $limit));
    }

    /**
     * 保存数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/mch/info/save",
        tags: ["商户管理-商户信息"],
        summary: "添加商户信息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "mch_name", type: "string", description: "商户名称"),
                    new OA\Property(property: "mch_short_name", type: "string", description: "商户简称"),
                    new OA\Property(property: "type", type: "string", description: "商户类型"),
                    new OA\Property(property: "contact_name", type: "string", description: "联系人姓名"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户信息表添加', 'mch:MchInfo:mch:save')]
    public function save(Request $request): Response
    {
        $data = $this->filterPayload($request->post(), false);
        $this->validate->scene('save')->check($data);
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
        path: "/admin/mch/info/update",
        tags: ["商户管理-商户信息"],
        summary: "修改商户信息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "商户ID"),
                    new OA\Property(property: "mch_name", type: "string", description: "商户名称"),
                    new OA\Property(property: "mch_short_name", type: "string", description: "商户简称"),
                    new OA\Property(property: "type", type: "string", description: "商户类型"),
                    new OA\Property(property: "contact_name", type: "string", description: "联系人姓名"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户信息表修改', 'mch:MchInfo:mch:update')]
    public function update(Request $request): Response
    {
        $data = $this->filterPayload($request->post(), true);
        $this->validate->scene('update')->check($data);
        $id = $data['id'] ?? '';
        if (empty($id)) {
            return $this->fail('商户ID不能为空');
        }
        $result = $this->logic->edit($id, $data);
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
        path: "/admin/mch/info/destroy",
        tags: ["商户管理-商户信息"],
        summary: "删除商户信息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "商户ID列表"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户信息表删除', 'mch:MchInfo:mch:destroy')]
    public function destroy(Request $request): Response
    {
        $ids = $request->post('ids', '');
        if (empty($ids)) {
            return $this->fail('请选择要删除的数据');
        }
        try {
            $result = $this->logic->destroy($ids);
            if ($result) {
                return $this->success('删除成功');
            } else {
                return $this->fail('删除失败');
            }
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    private function filterPayload(array $data, bool $withId): array
    {
        $fields = [
            'mch_name',
            'mch_short_name',
            'type',
            'contact_name',
            'contact_tel',
            'contact_email',
            'login_username',
            'password',
            'mch_status',
            'expire_time',
            'disable_reason',
            'remark',
            'reset_pass',
        ];
        if ($withId) {
            array_unshift($fields, 'id');
        }

        return array_intersect_key($data, array_flip($fields));
    }
}
