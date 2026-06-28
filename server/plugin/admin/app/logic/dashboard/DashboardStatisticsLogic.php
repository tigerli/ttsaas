<?php

namespace plugin\admin\app\logic\dashboard;

use plugin\admin\basic\think\BaseLogic;
use support\think\Db;

/**
 * 管理平台统计工作台数据
 */
class DashboardStatisticsLogic extends BaseLogic
{
    public function getStatistics(): array
    {
        $todayStart = date('Y-m-d 00:00:00');
        $todayEnd = date('Y-m-d 23:59:59');
        $yesterdayStart = date('Y-m-d 00:00:00', strtotime('-1 day'));
        $yesterdayEnd = date('Y-m-d 23:59:59', strtotime('-1 day'));
        $weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $lastWeekStart = date('Y-m-d 00:00:00', strtotime('monday last week'));
        $lastWeekEnd = date('Y-m-d 23:59:59', strtotime('sunday last week'));
        $monthEnd = date('Y-m-d 23:59:59', strtotime('+30 days'));

        $merchantTotal = $this->countTable('mch_info');
        $normalMerchant = $this->countTable('mch_info', [['state', '=', 1]]);
        $expiringMerchant = Db::name('mch_info')
            ->whereNull('delete_time')
            ->where('state', 1)
            ->whereNotNull('expire_time')
            ->whereBetween('expire_time', [$todayStart, $monthEnd])
            ->count();

        $activeToday = $this->activeMerchantCount($todayStart, $todayEnd);
        $activeYesterday = $this->activeMerchantCount($yesterdayStart, $yesterdayEnd);
        $activeThisWeek = $this->activeMerchantCount($weekStart, $todayEnd);
        $activeLastWeek = $this->activeMerchantCount($lastWeekStart, $lastWeekEnd);

        return [
            'overviewStats' => [
                [
                    'label' => '商户总数',
                    'value' => $this->formatNumber($merchantTotal),
                    'weekRate' => $this->rateText($this->countTable('mch_info', [], $weekStart, $todayEnd), $this->countTable('mch_info', [], $lastWeekStart, $lastWeekEnd)),
                    'weekTrend' => $this->trend($this->countTable('mch_info', [], $weekStart, $todayEnd), $this->countTable('mch_info', [], $lastWeekStart, $lastWeekEnd)),
                    'dayRate' => $this->rateText($this->countTable('mch_info', [], $todayStart, $todayEnd), $this->countTable('mch_info', [], $yesterdayStart, $yesterdayEnd)),
                    'dayTrend' => $this->trend($this->countTable('mch_info', [], $todayStart, $todayEnd), $this->countTable('mch_info', [], $yesterdayStart, $yesterdayEnd)),
                    'footerLabel' => '今日新增',
                    'footerValue' => $this->formatNumber($this->countTable('mch_info', [], $todayStart, $todayEnd)) . ' 家',
                    'icon' => 'ri:store-2-line',
                ],
                [
                    'label' => '正常商户',
                    'value' => $this->formatNumber($normalMerchant),
                    'weekRate' => $this->rateText($activeThisWeek, $activeLastWeek),
                    'weekTrend' => $this->trend($activeThisWeek, $activeLastWeek),
                    'dayRate' => $this->rateText($activeToday, $activeYesterday),
                    'dayTrend' => $this->trend($activeToday, $activeYesterday),
                    'footerLabel' => '正常占比',
                    'footerValue' => $this->percentText($normalMerchant, $merchantTotal),
                    'icon' => 'ri:checkbox-circle-line',
                ],
                [
                    'label' => '即将到期',
                    'value' => $this->formatNumber($expiringMerchant),
                    'weekRate' => '0%',
                    'weekTrend' => 'down',
                    'dayRate' => '0%',
                    'dayTrend' => 'down',
                    'footerLabel' => '30 天内到期',
                    'footerValue' => $this->formatNumber($expiringMerchant) . ' 家',
                    'icon' => 'ri:time-line',
                ],
                [
                    'label' => '今日活跃',
                    'value' => $this->formatNumber($activeToday),
                    'weekRate' => $this->rateText($activeThisWeek, $activeLastWeek),
                    'weekTrend' => $this->trend($activeThisWeek, $activeLastWeek),
                    'dayRate' => $this->rateText($activeToday, $activeYesterday),
                    'dayTrend' => $this->trend($activeToday, $activeYesterday),
                    'footerLabel' => '活跃商户占比',
                    'footerValue' => $this->percentText($activeToday, $merchantTotal),
                    'icon' => 'ri:pulse-line',
                ],
            ],
            'trendMap' => [
                'today' => $this->buildTodayTrend(),
                'week' => $this->buildWeekTrend(),
                'month' => $this->buildMonthTrend(),
                'year' => $this->buildYearTrend(),
            ],
            'merchantRank' => $this->merchantRank($weekStart, $todayEnd),
            'metricCards' => [
                ['label' => '今日新增商户', 'value' => $this->formatNumber($this->countTable('mch_info', [], $todayStart, $todayEnd)), 'icon' => 'ri:store-line'],
                ['label' => '今日新增账号', 'value' => $this->formatNumber($this->countTable('mch_user', [], $todayStart, $todayEnd)), 'icon' => 'ri:user-add-line'],
                ['label' => '今日发布消息', 'value' => $this->formatNumber($this->countTable('mch_message', [], $todayStart, $todayEnd)), 'icon' => 'ri:notification-3-line'],
                ['label' => '今日已读消息', 'value' => $this->formatNumber($this->countTable('mch_message_read', [], $todayStart, $todayEnd, 'read_time')), 'icon' => 'ri:checkbox-circle-line'],
            ],
            'usage' => $this->usageDistribution($weekStart, $todayEnd),
            'radar' => $this->radarOverview($merchantTotal, $normalMerchant, $activeToday, $expiringMerchant, $weekStart, $todayEnd),
        ];
    }

    private function countTable(string $table, array $where = [], ?string $start = null, ?string $end = null, string $timeField = 'create_time'): int
    {
        $query = Db::name($table)->whereNull('delete_time');
        foreach ($where as $item) {
            $query->where($item[0], $item[1], $item[2]);
        }
        if ($start && $end) {
            $query->whereBetween($timeField, [$start, $end]);
        }
        return (int)$query->count();
    }

    private function activeMerchantCount(string $start, string $end): int
    {
        $login = Db::name('mch_login_log')
            ->whereNull('delete_time')
            ->where('status', 1)
            ->whereBetween('login_time', [$start, $end])
            ->column('mch_no');
        $operate = Db::name('mch_oper_log')
            ->whereNull('delete_time')
            ->whereBetween('create_time', [$start, $end])
            ->column('mch_no');
        return count(array_unique(array_filter(array_merge($login, $operate))));
    }

    private function merchantRank(string $start, string $end): array
    {
        $rows = Db::name('mch_oper_log')
            ->alias('o')
            ->leftJoin('mch_info m', 'm.mch_no = o.mch_no')
            ->whereNull('o.delete_time')
            ->whereBetween('o.create_time', [$start, $end])
            ->fieldRaw('o.mch_no, COALESCE(NULLIF(m.mch_short_name, ""), NULLIF(m.mch_name, ""), o.mch_no) AS name, COUNT(o.id) AS value')
            ->group('o.mch_no, m.mch_short_name, m.mch_name')
            ->order('value', 'desc')
            ->limit(5)
            ->select()
            ->toArray();

        $rank = [];
        foreach ($rows as $index => $row) {
            $rank[] = [
                'rank' => $index + 1,
                'name' => $row['name'] ?: '未知商户',
                'value' => $this->formatNumber((int)$row['value']),
            ];
        }
        return $rank;
    }

    private function usageDistribution(string $start, string $end): array
    {
        $labels = ['商户', '账号', '消息', '角色', '设置', '日志'];
        $data = [];
        foreach ($labels as $label) {
            $data[] = (int)Db::name('mch_oper_log')
                ->whereNull('delete_time')
                ->whereBetween('create_time', [$start, $end])
                ->where('service_name', 'like', '%' . $label . '%')
                ->count();
        }
        return ['xAxis' => $labels, 'data' => $data];
    }

    private function radarOverview(int $merchantTotal, int $normalMerchant, int $activeToday, int $expiringMerchant, string $weekStart, string $todayEnd): array
    {
        $accountTotal = $this->countTable('mch_user');
        $messageTotal = $this->countTable('mch_message');
        $messageRead = $this->countTable('mch_message_read', [], null, null, 'read_time');
        $operationCount = (int)Db::name('mch_oper_log')->whereNull('delete_time')->whereBetween('create_time', [$weekStart, $todayEnd])->count();
        $failedLogin = (int)Db::name('mch_login_log')->whereNull('delete_time')->where('status', 2)->whereBetween('login_time', [$weekStart, $todayEnd])->count();

        return [
            'indicator' => [
                ['name' => '商户活跃', 'max' => 100],
                ['name' => '账号活跃', 'max' => 100],
                ['name' => '消息触达', 'max' => 100],
                ['name' => '到期风险', 'max' => 100],
                ['name' => '异常登录', 'max' => 100],
                ['name' => '操作频次', 'max' => 100],
            ],
            'data' => [
                [
                    'name' => '本周',
                    'value' => [
                        $this->percentValue($activeToday, max($merchantTotal, 1)),
                        $this->percentValue($this->activeAccountCount($weekStart, $todayEnd), max($accountTotal, 1)),
                        $this->percentValue($messageRead, max($messageTotal, 1)),
                        min(100, $this->percentValue($expiringMerchant, max($normalMerchant, 1))),
                        min(100, $failedLogin * 5),
                        min(100, $operationCount),
                    ],
                ],
            ],
        ];
    }

    private function activeAccountCount(string $start, string $end): int
    {
        $loginUsers = Db::name('mch_login_log')->whereNull('delete_time')->where('status', 1)->whereBetween('login_time', [$start, $end])->column('username');
        $operUsers = Db::name('mch_oper_log')->whereNull('delete_time')->whereBetween('create_time', [$start, $end])->column('username');
        return count(array_unique(array_filter(array_merge($loginUsers, $operUsers))));
    }

    private function buildTodayTrend(): array
    {
        $xAxis = [];
        $logins = [];
        $operations = [];
        for ($hour = 6; $hour <= 23; $hour++) {
            $start = date('Y-m-d ') . str_pad((string)$hour, 2, '0', STR_PAD_LEFT) . ':00:00';
            $end = date('Y-m-d ') . str_pad((string)$hour, 2, '0', STR_PAD_LEFT) . ':59:59';
            $xAxis[] = $hour . ':00';
            $logins[] = $this->countLogin($start, $end);
            $operations[] = $this->countOperation($start, $end);
        }
        return ['dateRange' => [date('Y-m-d'), date('Y-m-d')], 'xAxis' => $xAxis, 'logins' => $logins, 'operations' => $operations];
    }

    private function buildWeekTrend(): array
    {
        $labels = ['周一', '周二', '周三', '周四', '周五', '周六', '周日'];
        $xAxis = [];
        $logins = [];
        $operations = [];
        for ($i = 0; $i < 7; $i++) {
            $day = strtotime('monday this week +' . $i . ' day');
            $xAxis[] = $labels[$i];
            $logins[] = $this->countLogin(date('Y-m-d 00:00:00', $day), date('Y-m-d 23:59:59', $day));
            $operations[] = $this->countOperation(date('Y-m-d 00:00:00', $day), date('Y-m-d 23:59:59', $day));
        }
        return ['dateRange' => [date('Y-m-d', strtotime('monday this week')), date('Y-m-d', strtotime('sunday this week'))], 'xAxis' => $xAxis, 'logins' => $logins, 'operations' => $operations];
    }

    private function buildMonthTrend(): array
    {
        $days = [1, 5, 10, 15, 20, 25, (int)date('t')];
        $xAxis = [];
        $logins = [];
        $operations = [];
        foreach (array_unique($days) as $day) {
            $date = date('Y-m-') . str_pad((string)$day, 2, '0', STR_PAD_LEFT);
            $xAxis[] = $day . '日';
            $logins[] = $this->countLogin($date . ' 00:00:00', $date . ' 23:59:59');
            $operations[] = $this->countOperation($date . ' 00:00:00', $date . ' 23:59:59');
        }
        return ['dateRange' => [date('Y-m-01'), date('Y-m-t')], 'xAxis' => $xAxis, 'logins' => $logins, 'operations' => $operations];
    }

    private function buildYearTrend(): array
    {
        $xAxis = [];
        $logins = [];
        $operations = [];
        for ($month = 1; $month <= 12; $month++) {
            $date = date('Y-') . str_pad((string)$month, 2, '0', STR_PAD_LEFT);
            $xAxis[] = $month . '月';
            $logins[] = $this->countLogin($date . '-01 00:00:00', date('Y-m-t 23:59:59', strtotime($date . '-01')));
            $operations[] = $this->countOperation($date . '-01 00:00:00', date('Y-m-t 23:59:59', strtotime($date . '-01')));
        }
        return ['dateRange' => [date('Y-01-01'), date('Y-12-31')], 'xAxis' => $xAxis, 'logins' => $logins, 'operations' => $operations];
    }

    private function countLogin(string $start, string $end): int
    {
        return (int)Db::name('mch_login_log')->whereNull('delete_time')->where('status', 1)->whereBetween('login_time', [$start, $end])->count();
    }

    private function countOperation(string $start, string $end): int
    {
        return (int)Db::name('mch_oper_log')->whereNull('delete_time')->whereBetween('create_time', [$start, $end])->count();
    }

    private function trend(int $current, int $previous): string
    {
        return $current >= $previous ? 'up' : 'down';
    }

    private function rateText(int $current, int $previous): string
    {
        if ($previous === 0) {
            return $current > 0 ? '100%' : '0%';
        }
        return abs(round(($current - $previous) / $previous * 100, 1)) . '%';
    }

    private function percentText(int $value, int $total): string
    {
        return $this->percentValue($value, $total) . '%';
    }

    private function percentValue(int $value, int $total): int
    {
        if ($total <= 0) {
            return 0;
        }
        return (int)round($value / $total * 100);
    }

    private function formatNumber(int $value): string
    {
        return number_format($value);
    }
}
