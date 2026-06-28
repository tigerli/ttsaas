<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\logic\sys\DatabaseBackupLogic;
use plugin\admin\app\logic\sys\DatabaseLogic;
use plugin\admin\basic\BaseController;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 数据表维护控制器
 */
#[OA\Tag(name: "数据库管理", description: "数据库表管理和维护")]
class DataBaseController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new DatabaseLogic();
        parent::__construct();
    }

    /**
     * 数据源列表
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/database/source",
        tags: ["数据库管理"],
        summary: "数据源",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function source(): Response
    {
        $data = $this->logic->getDbSource();
        return $this->success($data);
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/database/index",
        tags: ["数据库管理"],
        summary: "数据表列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "name", in: "query", description: "表名", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "source", in: "query", description: "数据源", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据表列表', 'core:database:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['name', ''],
            ['source', ''],
        ]);
        $data = $this->logic->getList($where);
        return $this->success($data);
    }

    /**
     * 回收站数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/database/recycle",
        tags: ["数据库管理"],
        summary: "回收站",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "table", type: "string", example: "sys_user", description: "表名"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('回收站数据', 'core:recycle:index')]
    public function recycle(Request $request): Response
    {
        $table = $request->input('table', '');
        $data = $this->logic->recycleData($table);
        return $this->success($data);
    }

    /**
     * 销毁数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/database/delete",
        tags: ["数据库管理"],
        summary: "删除数据",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "table", type: "string", example: "sys_user", description: "表名"),
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "数据ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('回收站销毁', 'core:recycle:edit')]
    public function delete(Request $request): Response
    {
        $table = $request->input('table', '');
        $ids = $request->input('ids', '');
        if (!empty($ids)) {
            $result = $this->logic->delete($table, $ids);
            if (!$result) {
                return $this->fail('操作失败');
            }
            return $this->success('操作成功');
        } else {
            return $this->fail('参数错误，请检查');
        }
    }

    /**
     * 恢复数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/database/recovery",
        tags: ["数据库管理"],
        summary: "恢复数据",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "table", type: "string", example: "sys_user", description: "表名"),
                    new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "数据ID数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('回收站恢复', 'core:recycle:edit')]
    public function recovery(Request $request): Response
    {
        $table = $request->input('table', '');
        $ids = $request->input('ids', '');
        if (!empty($ids)) {
            $result = $this->logic->recovery($table, $ids);
            if (!$result) {
                return $this->fail('操作失败');
            }
            return $this->success('操作成功');
        } else {
            return $this->fail('参数错误，请检查');
        }
    }

    /**
     * 获取表字段信息
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/database/detailed",
        tags: ["数据库管理"],
        summary: "字段详情",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "table", type: "string", example: "sys_user", description: "表名"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据表字段', 'core:database:index')]
    public function detailed(Request $request): Response
    {
        $table = $request->input('table', '');
        $data = $this->logic->getColumnList($table, '');
        return $this->success($data);
    }

    /**
     * 优化表
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/database/optimize",
        tags: ["数据库管理"],
        summary: "优化表",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "tables", type: "array", items: new OA\Items(type: "string"), example: ["sys_user", "sys_role"], description: "表名数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据表优化表', 'core:database:edit')]
    public function optimize(Request $request): Response
    {
        $tables = $request->input('tables', []);
        $this->logic->optimizeTable($tables);
        return $this->success('优化成功');
    }

    /**
     * 清理表碎片
     */
    #[OA\Post(
        path: "/admin/sys/database/fragment",
        tags: ["数据库管理"],
        summary: "清理碎片",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "tables", type: "array", items: new OA\Items(type: "string"), example: ["sys_user", "sys_role"], description: "表名数组"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('数据表清理碎片', 'core:database:edit')]
    public function fragment(Request $request): Response
    {
        $tables = $request->input('tables', []);
        $this->logic->fragmentTable($tables);
        return $this->success('清理成功');
    }

    #[Permission('数据库备份列表', 'core:database:backup:list')]
    public function backupList(Request $request): Response
    {
        $where = $request->more([
            ['backup_no', ''],
            ['database_name', ''],
            ['status', ''],
            ['backup_type', ''],
            ['remark', ''],
            ['create_time', ''],
        ]);
        $logic = new DatabaseBackupLogic();
        $query = $logic->search($where);
        return $this->success($logic->getList($query));
    }

    #[Permission('数据库创建备份', 'core:database:backup:create')]
    public function backupCreate(Request $request): Response
    {
        $tables = $request->post('tables', []);
        $partSize = (int)$request->post('part_size', 5242880);
        $remark = (string)$request->post('remark', '');
        $logic = new DatabaseBackupLogic();
        return $this->success($logic->createBackup($tables, $partSize, $this->adminInfo, $remark), '备份成功');
    }

    #[Permission('数据库备份列表', 'core:database:backup:list')]
    public function backupTables(): Response
    {
        $logic = new DatabaseBackupLogic();
        return $this->success($logic->getTableOptions());
    }

    #[Permission('数据库备份列表', 'core:database:backup:list')]
    public function backupParts(Request $request): Response
    {
        $backupId = (int)$request->input('backup_id', 0);
        $logic = new DatabaseBackupLogic();
        return $this->success($logic->getParts($backupId));
    }

    #[Permission('数据库备份下载', 'core:database:backup:download')]
    public function backupDownload(Request $request): Response
    {
        $partId = (int)$request->input('part_id', 0);
        $logic = new DatabaseBackupLogic();
        $file = $logic->getPartFile($partId);
        return response()->download($file['path'], urlencode($file['name']));
    }

    #[Permission('数据库恢复备份', 'core:database:backup:restore')]
    public function backupRestore(Request $request): Response
    {
        $backupId = (int)$request->post('backup_id', 0);
        $confirm = (string)$request->post('confirm', '');
        $logic = new DatabaseBackupLogic();
        $logic->restore($backupId, $confirm, $this->adminInfo);
        return $this->success('恢复成功');
    }

    #[Permission('数据库删除备份', 'core:database:backup:delete')]
    public function backupDelete(Request $request): Response
    {
        $backupId = (int)$request->post('backup_id', 0);
        $logic = new DatabaseBackupLogic();
        $logic->delete($backupId);
        return $this->success('删除成功');
    }
}
