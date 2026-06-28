<?php

namespace plugin\admin\app\controller\mch;

use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\mch\MainChartLogic;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

use OpenApi\Attributes as OA;

/**
 * 首页统计控制器
 */
#[OA\Tag(name: "商户管理-首页统计", description: "商户首页统计相关接口")]
class MainChartController extends BaseController
{
    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->logic = new MainChartLogic();
        parent::__construct();
    }

    /**
     * 统计数字面板
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/mch/chart/numCount",
        tags: ["商户管理-首页统计"],
        summary: "统计数字面板",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('统计数字', 'main_chart:num_count')]
    public function numCount(Request $request): Response
    {
        $data = $this->logic->getNumCount();
        return $this->success($data);
    }
}
