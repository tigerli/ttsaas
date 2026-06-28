<?php

namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\cache\DictCache;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysDictDataLogic;
use plugin\admin\app\validate\sys\SysDictDataValidate;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 字典数据控制器
 */
#[OA\Tag(name: "字典数据", description: "数据字典数据项管理")]
class SysDictDataController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysDictDataLogic();
        $this->validate = new SysDictDataValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/dictData/index",
        tags: ["字典数据"],
        summary: "字典数据列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "label", in: "query", description: "字典标签", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "value", in: "query", description: "字典值", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "type_id", in: "query", description: "字典类型ID", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据字典列表', 'core:dict:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['label', ''],
            ['value', ''],
            ['type_id', ''],
            ['status', ''],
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
        path: "/admin/sys/dictData/save",
        tags: ["字典数据"],
        summary: "添加字典数据",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "type_id", type: "integer", example: 1, description: "字典类型ID"),
                    new OA\Property(property: "label", type: "string", example: "启用", description: "字典标签"),
                    new OA\Property(property: "value", type: "string", example: "1", description: "字典值"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                    new OA\Property(property: "remark", type: "string", example: "正常状态", description: "备注"),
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
        path: "/admin/sys/dictData/update",
        tags: ["字典数据"],
        summary: "修改字典数据",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", example: 1, description: "字典数据ID"),
                    new OA\Property(property: "type_id", type: "integer", example: 1, description: "字典类型ID"),
                    new OA\Property(property: "label", type: "string", example: "启用", description: "字典标签"),
                    new OA\Property(property: "value", type: "string", example: "1", description: "字典值"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                    new OA\Property(property: "remark", type: "string", example: "正常状态", description: "备注"),
                ]
            )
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
        path: "/admin/sys/dictData/destroy",
        tags: ["字典数据"],
        summary: "删除字典数据",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "字典数据ID数组"),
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
