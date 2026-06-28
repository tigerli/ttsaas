<?php

namespace plugin\mch\app\controller\mch;

use OpenApi\Attributes as OA;
use plugin\mch\app\service\Permission;
use plugin\mch\basic\BaseController;
use support\Request;
use support\Response;

/**
 * 测试应用控制器
 */
#[OA\Tag(name: "测试应用", description: "商户测试应用接口")]
class TestAppController extends BaseController
{
    #[OA\Get(
        path: "/mch/testApp/overview",
        tags: ["测试应用"],
        summary: "测试应用概览数据",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('测试应用数据读取', 'mch:test-app:overview')]
    public function overview(Request $request): Response
    {
        return $this->success([
            'mch_no' => $this->mchNo,
            'summary' => [
                ['label' => '测试订单', 'value' => 128, 'unit' => '笔'],
                ['label' => '测试客户', 'value' => 36, 'unit' => '人'],
                ['label' => '待处理工单', 'value' => 9, 'unit' => '个'],
            ],
            'records' => [
                ['id' => 1, 'name' => '测试数据 A', 'status' => '正常', 'create_time' => '2026-06-01 10:00:00'],
                ['id' => 2, 'name' => '测试数据 B', 'status' => '待处理', 'create_time' => '2026-06-02 11:30:00'],
                ['id' => 3, 'name' => '测试数据 C', 'status' => '已完成', 'create_time' => '2026-06-03 15:20:00'],
            ],
        ]);
    }
}
