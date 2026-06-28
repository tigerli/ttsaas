<?php

namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysPostLogic;
use plugin\admin\app\validate\sys\SysPostValidate;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 岗位信息控制器
 */
#[OA\Tag(name: "岗位管理", description: "系统岗位管理")]
class SysPostController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysPostLogic();
        $this->validate = new SysPostValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/post/index",
        tags: ["岗位管理"],
        summary: "岗位列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "name", in: "query", description: "岗位名称", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "code", in: "query", description: "岗位编码", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('岗位数据列表', 'core:post:index')]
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
     * 读取数据
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/post/read",
        tags: ["岗位管理"],
        summary: "岗位详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "岗位ID", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('岗位数据读取', 'core:post:read')]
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
        path: "/admin/sys/post/save",
        tags: ["岗位管理"],
        summary: "添加岗位",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", example: "项目经理", description: "岗位名称"),
                    new OA\Property(property: "code", type: "string", example: "pm", description: "岗位编码"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                    new OA\Property(property: "remark", type: "string", example: "项目管理岗位", description: "备注"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('岗位数据添加', 'core:post:save')]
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
        path: "/admin/sys/post/update",
        tags: ["岗位管理"],
        summary: "修改岗位",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", example: 1, description: "岗位ID"),
                    new OA\Property(property: "name", type: "string", example: "项目经理", description: "岗位名称"),
                    new OA\Property(property: "code", type: "string", example: "pm", description: "岗位编码"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                    new OA\Property(property: "remark", type: "string", example: "项目管理岗位", description: "备注"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('岗位数据修改', 'core:post:update')]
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
        path: "/admin/sys/post/destroy",
        tags: ["岗位管理"],
        summary: "删除岗位",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "岗位ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('岗位数据删除', 'core:post:destroy')]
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
     * 导入数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/post/import",
        tags: ["岗位管理"],
        summary: "导入岗位",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "file", type: "string", format: "binary", description: "Excel文件"),
                    ]
                )
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('岗位数据导入', 'core:post:import')]
    public function import(Request $request): Response
    {
        $file = current($request->file());
        if (!$file || !$file->isValid()) {
            return $this->fail('未找到上传文件');
        }
        $this->logic->import($file);
        return $this->success('导入成功');
    }

    /**
     * 导出数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/post/export",
        tags: ["岗位管理"],
        summary: "导出岗位",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", description: "岗位名称"),
                    new OA\Property(property: "code", type: "string", description: "岗位编码"),
                    new OA\Property(property: "status", type: "string", description: "状态"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('岗位数据导出', 'core:post:export')]
    public function export(Request $request): Response
    {
        $where = $request->more([
            ['name', ''],
            ['code', ''],
            ['status', ''],
        ]);
        return $this->logic->export($where);
    }

    /**
     * 下载导入模板
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/post/downloadTemplate",
        tags: ["岗位管理"],
        summary: "下载模板",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function downloadTemplate(): Response
    {
        $file_name = "template.xlsx";
        return downloadFile($file_name);
    }

    /**
     * 可操作岗位
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/post/accessPost",
        tags: ["岗位管理"],
        summary: "访问岗位",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string", example: "1"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function accessPost(Request $request): Response
    {
        $where = ['status' => 1];
        $data = $this->logic->accessPost($where);
        return $this->success($data);
    }
}
