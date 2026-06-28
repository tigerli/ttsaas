<?php

namespace plugin\admin\app\logic\dashboard;

use plugin\admin\basic\think\BaseLogic;
use support\think\Db;

/**
 * 管理平台个人工作台数据
 */
class DashboardWorkbenchLogic extends BaseLogic
{
    public function getWorkbench(array $adminInfo): array
    {
        $username = $adminInfo['username'] ?? '';
        $todayStart = date('Y-m-d 00:00:00');
        $todayEnd = date('Y-m-d 23:59:59');
        $weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $weekEnd = date('Y-m-d 23:59:59', strtotime('sunday this week'));
        $monthEnd = date('Y-m-d 23:59:59', strtotime('+30 days'));

        $weekLoginCount = (int)Db::name('sys_login_log')
            ->whereNull('delete_time')
            ->where('username', $username)
            ->where('status', 1)
            ->whereBetween('login_time', [$weekStart, $weekEnd])
            ->count();
        $weekOperCount = (int)Db::name('sys_oper_log')
            ->whereNull('delete_time')
            ->where('username', $username)
            ->whereBetween('create_time', [$weekStart, $weekEnd])
            ->count();

        $todoItems = $this->buildTodos($todayStart, $monthEnd);

        return [
            'summary' => [
                'todoCount' => count($todoItems),
                'messageCount' => $this->publishedMessageCount($todayStart, $todayEnd),
            ],
            'personalStats' => [
                ['label' => '本周登录', 'value' => $weekLoginCount . ' 次'],
                ['label' => '本周操作', 'value' => $weekOperCount . ' 次'],
                ['label' => '今日操作', 'value' => $this->todayOperCount($username, $todayStart, $todayEnd) . ' 次'],
            ],
            'todos' => $todoItems,
            'operation' => [
                'xAxis' => ['周一', '周二', '周三', '周四', '周五', '周六', '周日'],
                'data' => $this->weeklyOperationData($username),
            ],
            'activities' => $this->recentActivities($username),
        ];
    }

    private function buildTodos(string $todayStart, string $monthEnd): array
    {
        $todos = [];
        $expiringCount = (int)Db::name('mch_info')
            ->whereNull('delete_time')
            ->where('state', 1)
            ->whereNotNull('expire_time')
            ->whereBetween('expire_time', [$todayStart, $monthEnd])
            ->count();
        if ($expiringCount > 0) {
            $todos[] = [
                'title' => $expiringCount . ' 个商户将在 30 天内到期',
                'time' => '请关注续期状态',
                'status' => '待处理',
                'type' => 'warning',
            ];
        }

        $disabledCount = (int)Db::name('mch_info')->whereNull('delete_time')->where('state', 0)->count();
        if ($disabledCount > 0) {
            $todos[] = [
                'title' => $disabledCount . ' 个商户处于停用状态',
                'time' => '请确认是否符合预期',
                'status' => '待确认',
                'type' => 'danger',
            ];
        }

        $draftMessageCount = (int)Db::name('mch_message')->whereNull('delete_time')->where('status', 0)->count();
        if ($draftMessageCount > 0) {
            $todos[] = [
                'title' => $draftMessageCount . ' 条商户消息未启用',
                'time' => '可检查是否需要发布',
                'status' => '待发布',
                'type' => 'info',
            ];
        }

        $failedLoginCount = (int)Db::name('mch_login_log')
            ->whereNull('delete_time')
            ->where('status', 2)
            ->whereBetween('login_time', [$todayStart, date('Y-m-d 23:59:59')])
            ->count();
        if ($failedLoginCount > 0) {
            $todos[] = [
                'title' => '今日有 ' . $failedLoginCount . ' 次商户登录失败',
                'time' => '建议检查异常登录记录',
                'status' => '待查看',
                'type' => 'danger',
            ];
        }

        return $todos;
    }

    private function publishedMessageCount(string $todayStart, string $todayEnd): int
    {
        return (int)Db::name('mch_message')
            ->whereNull('delete_time')
            ->whereBetween('publish_time', [$todayStart, $todayEnd])
            ->count();
    }

    private function todayOperCount(string $username, string $todayStart, string $todayEnd): int
    {
        return (int)Db::name('sys_oper_log')
            ->whereNull('delete_time')
            ->where('username', $username)
            ->whereBetween('create_time', [$todayStart, $todayEnd])
            ->count();
    }

    private function weeklyOperationData(string $username): array
    {
        $data = [];
        for ($i = 0; $i < 7; $i++) {
            $day = strtotime('monday this week +' . $i . ' day');
            $data[] = (int)Db::name('sys_oper_log')
                ->whereNull('delete_time')
                ->where('username', $username)
                ->whereBetween('create_time', [date('Y-m-d 00:00:00', $day), date('Y-m-d 23:59:59', $day)])
                ->count();
        }
        return $data;
    }

    private function recentActivities(string $username): array
    {
        $rows = Db::name('sys_oper_log')
            ->whereNull('delete_time')
            ->where('username', $username)
            ->field('service_name, method, router, create_time')
            ->order('create_time', 'desc')
            ->limit(8)
            ->select()
            ->toArray();

        $activities = [];
        foreach ($rows as $row) {
            $activities[] = [
                'title' => $row['service_name'] ?: ($row['router'] ?: '后台操作'),
                'desc' => ($row['method'] ?: 'GET') . ' ' . ($row['router'] ?: '-'),
                'time' => $row['create_time'] ?: '',
                'icon' => 'ri:history-line',
            ];
        }
        return $activities;
    }
}
