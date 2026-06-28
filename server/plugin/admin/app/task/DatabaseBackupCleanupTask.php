<?php

namespace plugin\admin\app\task;

use plugin\admin\app\logic\sys\DatabaseBackupLogic;

/**
 * 数据库过期备份清理任务
 */
class DatabaseBackupCleanupTask
{
    public function run(?string $parameter = null): string
    {
        $params = $this->parseParameter($parameter);
        $retentionDays = (int)($params['retention_days'] ?? $params['days'] ?? 30);
        $keepLatest = (int)($params['keep_latest'] ?? $params['keep'] ?? 10);
        $count = (new DatabaseBackupLogic())->cleanupExpiredBackups($retentionDays, $keepLatest);

        return json_encode([
            'message' => '过期备份清理完成',
            'deleted_count' => $count,
            'retention_days' => max(1, $retentionDays),
            'keep_latest' => max(0, $keepLatest),
        ], JSON_UNESCAPED_UNICODE);
    }

    private function parseParameter(?string $parameter): array
    {
        if ($parameter === null || trim($parameter) === '') {
            return [];
        }

        $params = json_decode($parameter, true);
        return is_array($params) ? $params : [];
    }
}
