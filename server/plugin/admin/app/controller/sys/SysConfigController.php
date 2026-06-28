<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\cache\ConfigCache;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysConfigLogic;
use plugin\admin\app\logic\sys\SysConfigGroupLogic;
use plugin\admin\app\validate\sys\SysConfigValidate;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 配置项数据控制器
 */
#[OA\Tag(name: "系统配置", description: "系统配置项管理")]
class SysConfigController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysConfigLogic();
        $this->validate = new SysConfigValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/config/index",
        tags: ["系统配置"],
        summary: "配置列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "group_id", in: "query", description: "配置分组ID", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "name", in: "query", description: "配置名称", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "key", in: "query", description: "配置键名", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置列表', 'core:config:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['group_id', ''],
            ['name', ''],
            ['key', ''],
        ]);
        $this->logic->setOrderField('sort');
        $this->logic->setOrderType('desc');
        $query = $this->logic->search($where);
        $data = $this->logic->getList($query);
        return $this->success($data);
    }

    /**
     * 保存数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/config/save",
        tags: ["系统配置"],
        summary: "添加配置",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "group_id", type: "integer", example: 1, description: "配置分组ID"),
                    new OA\Property(property: "name", type: "string", example: "站点名称", description: "配置名称"),
                    new OA\Property(property: "key", type: "string", example: "site_name", description: "配置键名"),
                    new OA\Property(property: "value", type: "string", example: "我的站点", description: "配置值"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置管理', 'core:config:edit')]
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
        path: "/admin/sys/config/update",
        tags: ["系统配置"],
        summary: "修改配置",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", example: 1, description: "配置ID"),
                    new OA\Property(property: "group_id", type: "integer", example: 1, description: "配置分组ID"),
                    new OA\Property(property: "name", type: "string", example: "站点名称", description: "配置名称"),
                    new OA\Property(property: "key", type: "string", example: "site_name", description: "配置键名"),
                    new OA\Property(property: "value", type: "string", example: "我的站点", description: "配置值"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置管理', 'core:config:edit')]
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
        path: "/admin/sys/config/destroy",
        tags: ["系统配置"],
        summary: "删除配置",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "配置ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置管理', 'core:config:edit')]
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
     * 修改配置内容
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/config/batchUpdate",
        tags: ["系统配置"],
        summary: "批量更新配置",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "group_id", type: "integer", example: 1, description: "配置分组ID"),
                    new OA\Property(property: "config", type: "object", description: "配置数据对象"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置修改', 'core:config:update')]
    public function batchUpdate(Request $request): Response
    {
        $group_id = $request->post('group_id');
        $config = $request->post('config');
        if (empty($group_id) || empty($config)) {
            return $this->fail('参数错误');
        }
        $this->logic->batchUpdate($group_id, $config);
        return $this->success('操作成功');
    }
}
