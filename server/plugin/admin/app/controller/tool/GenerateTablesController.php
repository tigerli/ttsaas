<?php
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\tool;

use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\tool\GenerateTablesLogic;
use plugin\admin\app\validate\tool\GenerateTablesValidate;
use plugin\admin\app\cache\UserMenuCache;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

use OpenApi\Attributes as OA;

/**
 * 代码生成控制器
 */
#[OA\Tag(name: "系统工具-代码生成", description: "代码生成管理接口")]
class GenerateTablesController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new GenerateTablesLogic();
        $this->validate = new GenerateTablesValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/tool/code/index",
        tags: ["系统工具-代码生成"],
        summary: "获取代码生成表列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "table_name", in: "query", description: "表名称", schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成列表', 'tool:code:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['table_name', ''],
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
        path: "/admin/tool/code/read",
        tags: ["系统工具-代码生成"],
        summary: "获取代码生成表详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "表ID", schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成列表', 'tool:code:index')]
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
     * 修改数据
     * @param Request $request
     * @return Response
     */

    #[OA\Post(
        path: "/admin/tool/code/update",
        tags: ["系统工具-代码生成"],
        summary: "修改代码生成表配置",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "表ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成修改', 'tool:code:edit')]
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
        path: "/admin/tool/code/destroy",
        tags: ["系统工具-代码生成"],
        summary: "删除代码生成表",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "表ID，多个用逗号分隔"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成删除', 'tool:code:edit')]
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
     * 装载数据表
     * @param Request $request
     * @return Response
     */

    #[OA\Post(
        path: "/admin/tool/code/loadTable",
        tags: ["系统工具-代码生成"],
        summary: "装载数据表",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "names",
                        type: "array",
                        description: "表名称列表",
                        items: new OA\Items(type: "string")
                    ),
                    new OA\Property(property: "source", type: "string", description: "数据源"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成装载', 'tool:code:edit')]
    public function loadTable(Request $request): Response
    {
        $names = $request->input('names', []);
        $source = $request->input('source', '');
        $this->logic->loadTable($names, $source);
        return $this->success('操作成功');
    }

    /**
     * 同步数据表字段信息
     * @param Request $request
     * @return Response
     */

    #[OA\Post(
        path: "/admin/tool/code/sync",
        tags: ["系统工具-代码生成"],
        summary: "同步数据表字段信息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "表ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成同步表结构', 'tool:code:edit')]
    public function sync(Request $request): Response
    {
        $id = $request->input('id', '');
        $this->logic->sync($id);
        return $this->success('操作成功');
    }

    /**
     * 代码预览
     */

    #[OA\Post(
        path: "/admin/tool/code/preview",
        tags: ["系统工具-代码生成"],
        summary: "预览生成代码",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "表ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成预览', 'tool:code:edit')]
    public function preview(Request $request): Response
    {
        $id = $request->input('id', '');
        $data = $this->logic->preview($id);
        return $this->success($data);
    }

    /**
     * 代码生成
     */

    #[OA\Post(
        path: "/admin/tool/code/generate",
        tags: ["系统工具-代码生成"],
        summary: "生成代码文件并下载",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "表ID，多个用逗号分隔"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "成功，返回文件下载")
        ]
    )]
    #[Permission('代码生成文件', 'tool:code:edit')]
    public function generate(Request $request): Response
    {
        $ids = $request->input('ids', '');
        $data = $this->logic->generate($ids);
        return response()->download($data['download'], $data['filename']);
    }

    /**
     * 生成到模块
     */

    #[OA\Post(
        path: "/admin/tool/code/generateFile",
        tags: ["系统工具-代码生成"],
        summary: "生成代码到模块",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "id", type: "string", description: "表ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成到模块', 'tool:code:edit')]
    public function generateFile(Request $request): Response
    {
        $id = $request->input('id', '');
        $this->logic->generateFile($id);
        UserMenuCache::clearMenuCache();
        return $this->success('操作成功');
    }

    /**
     * 获取数据表字段信息
     * @param Request $request
     * @return Response
     */

    #[OA\Post(
        path: "/admin/tool/code/getTableColumns",
        tags: ["系统工具-代码生成"],
        summary: "获取数据表字段信息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "table_id", type: "string", description: "表ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('代码生成读取表字段', 'tool:code:index')]
    public function getTableColumns(Request $request): Response
    {
        $table_id = $request->input('table_id', '');
        $data = $this->logic->getTableColumns($table_id);
        return $this->success($data);
    }
}
