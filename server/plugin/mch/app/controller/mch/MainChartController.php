<?php

namespace plugin\mch\app\controller\mch;

use plugin\mch\basic\BaseController;
use plugin\mch\app\service\Permission;
use support\Request;
use support\Response;
use support\think\Db;
use OpenApi\Attributes as OA;

/**
 * 商户工作台统计控制器
 */
#[OA\Tag(name: "商户工作台", description: "商户工作台统计接口")]
class MainChartController extends BaseController
{
    #[OA\Get(
        path: "/mch/mainChart/index",
        tags: ["商户工作台"],
        summary: "商户工作台图表数据",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户工作台统计', 'mch:console:list')]
    public function index(Request $request): Response
    {
        return $this->success([
            'loginTrend' => $this->loginTrend(),
            'operateTrend' => $this->operateTrend(),
            'recentMessages' => $this->recentMessages(),
        ]);
    }

    #[OA\Get(
        path: "/mch/mainChart/numCount",
        tags: ["商户工作台"],
        summary: "商户工作台数字面板",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户工作台统计', 'mch:console:list')]
    public function numCount(Request $request): Response
    {
        $messageQuery = Db::table('mch_message')
            ->where('status', 1)
            ->whereNull('delete_time')
            ->where(function ($query) {
                $query->where('mch_no', $this->mchNo)->whereOr('mch_no', '');
            });

        $messageTotal = (clone $messageQuery)->count();
        $readMessageIds = Db::table('mch_message_read')
            ->where('mch_no', $this->mchNo)
            ->where('mch_user_id', $this->mchUserId)
            ->whereNull('delete_time')
            ->column('message_id');

        return $this->success([
            'tenant_status' => '正常',
            'user_count' => Db::table('mch_user')->where('mch_no', $this->mchNo)->whereNull('delete_time')->count(),
            'role_count' => Db::table('mch_role')->where('mch_no', $this->mchNo)->whereNull('delete_time')->count(),
            'message_count' => $messageTotal,
            'unread_count' => (clone $messageQuery)
                ->when($readMessageIds, function ($query) use ($readMessageIds) {
                    $query->whereNotIn('id', $readMessageIds);
                })
                ->count(),
            'today_login_count' => Db::table('mch_login_log')
                ->where('mch_no', $this->mchNo)
                ->whereDay('login_time')
                ->count(),
            'today_operate_count' => Db::table('mch_oper_log')
                ->where('mch_no', $this->mchNo)
                ->whereDay('create_time')
                ->count(),
        ]);
    }

    private function loginTrend(): array
    {
        return $this->buildDailyTrend('mch_login_log', 'login_time');
    }

    private function operateTrend(): array
    {
        return $this->buildDailyTrend('mch_oper_log', 'create_time');
    }

    private function buildDailyTrend(string $table, string $field): array
    {
        $dates = [];
        for ($i = 6; $i >= 0; $i--) {
            $dates[] = date('Y-m-d', strtotime("-{$i} day"));
        }

        $rows = Db::table($table)
            ->field("DATE({$field}) as stat_date, COUNT(*) as total")
            ->where('mch_no', $this->mchNo)
            ->whereBetween($field, [$dates[0] . ' 00:00:00', end($dates) . ' 23:59:59'])
            ->group('stat_date')
            ->select()
            ->toArray();

        $map = [];
        foreach ($rows as $row) {
            $map[$row['stat_date']] = (int)$row['total'];
        }

        return [
            'date' => $dates,
            'count' => array_map(static fn(string $date) => $map[$date] ?? 0, $dates),
        ];
    }

    private function recentMessages(): array
    {
        return Db::table('mch_message')
            ->where('status', 1)
            ->whereNull('delete_time')
            ->where(function ($query) {
                $query->where('mch_no', $this->mchNo)->whereOr('mch_no', '');
            })
            ->order('publish_time', 'desc')
            ->limit(5)
            ->select()
            ->toArray();
    }
}
