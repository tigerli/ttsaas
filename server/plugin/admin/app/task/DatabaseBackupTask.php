<?php

namespace plugin\admin\app\task;

use plugin\admin\app\logic\sys\DatabaseBackupLogic;

/**
 * 数据库定时备份任务
 */
class DatabaseBackupTask
{
    public function run(?string $parameter = null): string
    {
        $params = $this->parseParameter($parameter);
        $tables = $params['tables'] ?? ['*'];
        if (!is_array($tables) || empty($tables)) {
            $tables = ['*'];
        }

        $partSize = (int)($params['part_size'] ?? 5242880);
        $remark = (string)($params['remark'] ?? '定时全量备份');
        $result = (new DatabaseBackupLogic())->createScheduledBackup($tables, $partSize, $remark);

        return json_encode([
            'message' => '数据库备份成功',
            'backup_no' => $result['backup_no'] ?? '',
            'backup_id' => $result['id'] ?? 0,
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
