<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: tool_crontab
 */
class ToolCrontabSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'id' => 1,
                'name' => '定时全量分卷备份',
                'type' => 3,
                'target' => 'plugin\\admin\\app\\task\\DatabaseBackupTask',
                'parameter' => json_encode([
                    'tables' => ['*'],
                    'part_size' => 5242880,
                ], JSON_UNESCAPED_UNICODE),
                'task_style' => 1,
                'rule' => '0 0 2 * * *',
                'singleton' => 1,
                'status' => 1,
                'remark' => '每天 02:00 自动全量备份数据库，并按 5MB 分卷。',
                'created_by' => 1,
                'updated_by' => 1,
                'create_time' => '2026-01-01 00:00:00',
                'update_time' => '2026-01-01 00:00:00',
                'delete_time' => null,
            ],
            [
                'id' => 2,
                'name' => '定时清理全量备份',
                'type' => 3,
                'target' => 'plugin\\admin\\app\\task\\DatabaseBackupCleanupTask',
                'parameter' => json_encode([
                    'retention_days' => 30,
                    'keep_latest' => 10,
                ], JSON_UNESCAPED_UNICODE),
                'task_style' => 7,
                'rule' => '0 0 3 */14 * *',
                'singleton' => 1,
                'status' => 1,
                'remark' => '每 14 天 03:00 清理过期备份，保留 30 天，并至少保留最近 10 份。',
                'created_by' => 1,
                'updated_by' => 1,
                'create_time' => '2026-01-01 00:00:00',
                'update_time' => '2026-01-01 00:00:00',
                'delete_time' => null,
            ],
            [
                'id' => 3,
                'name' => '商户到期状态同步',
                'type' => 3,
                'target' => 'plugin\\admin\\app\\task\\MerchantExpireSyncTask',
                'parameter' => null,
                'task_style' => 1,
                'rule' => '0 0 1 * * *',
                'singleton' => 1,
                'status' => 1,
                'remark' => '每天 01:00 根据商户到期时间同步到期状态；已续期的到期商户会恢复正常。',
                'created_by' => 1,
                'updated_by' => 1,
                'create_time' => '2026-01-01 00:00:00',
                'update_time' => '2026-01-01 00:00:00',
                'delete_time' => null,
            ],
            [
                'id' => 4,
                'name' => '商户应用授权到期同步',
                'type' => 3,
                'target' => 'plugin\\admin\\app\\task\\MchAppAuthExpireSyncTask',
                'parameter' => null,
                'task_style' => 1,
                'rule' => '0 10 1 * * *',
                'singleton' => 1,
                'status' => 1,
                'remark' => '每天 01:10 根据商户应用授权到期时间同步授权状态，并刷新商户授权缓存版本。',
                'created_by' => 1,
                'updated_by' => 1,
                'create_time' => '2026-01-01 00:00:00',
                'update_time' => '2026-01-01 00:00:00',
                'delete_time' => null,
            ],
        ];

        $this->table('tool_crontab')->insert($data)->save();
    }
}
