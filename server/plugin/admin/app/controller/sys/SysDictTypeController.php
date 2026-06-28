<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\cache\DictCache;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysDictTypeLogic;
use plugin\admin\app\validate\sys\SysDictTypeValidate;
use plugin\admin\service\Permission;
use support\Cache;
use support\Request;
use support\Response;

/**
 * 字典类型控制器
 */
#[OA\Tag(name: "字典类型", description: "数据字典类型管理")]
class SysDictTypeController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysDictTypeLogic();
        $this->validate = new SysDictTypeValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/dictType/index",
        tags: ["字典类型"],
        summary: "字典类型列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "name", in: "query", description: "字典名称", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "code", in: "query", description: "字典编码", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据字典列表', 'core:dict:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['name', ''],
            ['code', ''],
            ['status', ''],
        ]);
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
        path: "/admin/sys/dictType/save",
        tags: ["字典类型"],
        summary: "添加字典类型",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", example: "状态", description: "字典名称"),
                    new OA\Property(property: "code", type: "string", example: "status", description: "字典编码"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                    new OA\Property(property: "remark", type: "string", example: "状态字典", description: "备注"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据字典管理', 'core:dict:edit')]
    public function save(Request $request): Response
    {
        $data = $request->post();
        $this->validate('save', $data);
        $result = $this->logic->add($data);
        if ($result) {
            DictCache::clear();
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
        path: "/admin/sys/dictType/update",
        tags: ["字典类型"],
        summary: "修改字典类型",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(type: "object",
            properties: [

                new OA\Property(property: "id", type: "integer", example: 1, description: "字典类型ID"),
                new OA\Property(property: "name", type: "string", example: "状态", description: "字典名称"),
                new OA\Property(property: "code", type: "string", example: "status", description: "字典编码"),
                new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                new OA\Property(property: "remark", type: "string", example: "状态字典", description: "备注")
            
            ])
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据字典管理', 'core:dict:edit')]
    public function update(Request $request): Response
    {
        $data = $request->post();
        $this->validate('update', $data);
        $result = $this->logic->edit($data['id'], $data);
        if ($result) {
            DictCache::clear();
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
        path: "/admin/sys/dictType/destroy",
        tags: ["字典类型"],
        summary: "删除字典类型",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "字典类型ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据字典管理', 'core:dict:edit')]
    public function destroy(Request $request): Response
    {
        $ids = $request->post('ids', '');
        if (empty($ids)) {
            return $this->fail('请选择要删除的数据');
        }
        $result = $this->logic->destroy($ids);
        if ($result) {
            DictCache::clear();
            return $this->success('删除成功');
        } else {
            return $this->fail('删除失败');
        }
    }
}
