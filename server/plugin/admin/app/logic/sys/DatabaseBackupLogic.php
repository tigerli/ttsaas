<?php

namespace plugin\admin\app\logic\sys;

use plugin\admin\app\model\sys\SysDatabaseBackup;
use plugin\admin\basic\think\BaseLogic;
use plugin\admin\exception\ApiException;
use support\think\Db;

/**
 * 数据库备份逻辑层
 */
class DatabaseBackupLogic extends BaseLogic
{
    private const BASE_DIR = 'database_backup';
    private const DEFAULT_PART_SIZE = 5242880;

    public function __construct()
    {
        $this->model = new SysDatabaseBackup();
        $this->orderField = 'create_time';
        $this->orderType = 'desc';
    }

    public function search(array $where = []): mixed
    {
        $query = $this->model;

        if (!empty($where['backup_no'])) {
            $query = $query->where('backup_no', 'like', '%' . $where['backup_no'] . '%');
        }
        if (!empty($where['database_name'])) {
            $query = $query->where('database_name', 'like', '%' . $where['database_name'] . '%');
        }
        if (($where['status'] ?? '') !== '') {
            $query = $query->where('status', $where['status']);
        }
        if (($where['backup_type'] ?? '') !== '') {
            $query = $query->where('backup_type', $where['backup_type']);
        }
        if (!empty($where['remark'])) {
            $query = $query->where('remark', 'like', '%' . $where['remark'] . '%');
        }
        if (!empty($where['create_time']) && is_array($where['create_time'])) {
            $query = $query->whereBetween('create_time', $where['create_time']);
        }

        return $query;
    }

    public function createBackup(array $tables, int $partSize, array $adminInfo, string $remark = ''): array
    {
        $requestedAllTables = in_array('*', $tables, true);
        $tables = $this->filterTables($tables);
        if (empty($tables)) {
            throw new ApiException('请选择要备份的数据表');
        }

        $config = $this->dbConfig();
        if (($config['type'] ?? 'mysql') !== 'mysql') {
            throw new ApiException('当前仅支持 MySQL 备份');
        }

        $partSize = $partSize > 0 ? $partSize : self::DEFAULT_PART_SIZE;
        $backupNo = 'DB' . date('YmdHis') . mt_rand(1000, 9999);
        $relativeDir = self::BASE_DIR . DIRECTORY_SEPARATOR . $backupNo;
        $backupDir = runtime_path() . DIRECTORY_SEPARATOR . $relativeDir;
        if (!is_dir($backupDir) && !mkdir($backupDir, 0755, true) && !is_dir($backupDir)) {
            throw new ApiException('备份目录创建失败');
        }

        $backupId = Db::name('sys_database_backup')->insertGetId([
            'backup_no' => $backupNo,
            'database_name' => $config['database'],
            'backup_type' => $requestedAllTables ? 1 : 2,
            'tables' => json_encode($tables, JSON_UNESCAPED_UNICODE),
            'part_size' => $partSize,
            'part_count' => 0,
            'total_size' => 0,
            'status' => 1,
            'message' => null,
            'remark' => mb_substr($remark, 0, 255),
            'created_by' => $adminInfo['id'] ?? null,
            'created_name' => $adminInfo['username'] ?? null,
            'create_time' => date('Y-m-d H:i:s'),
        ]);

        $dumpFile = $backupDir . DIRECTORY_SEPARATOR . 'dump.sql';
        try {
            $this->dumpTables($config, $tables, $dumpFile);
            $parts = $this->splitDumpFile($backupId, $backupNo, $dumpFile, $backupDir, $relativeDir, $partSize);
            @unlink($dumpFile);
            Db::name('sys_database_backup')->where('id', $backupId)->update([
                'part_count' => count($parts),
                'total_size' => array_sum(array_column($parts, 'file_size')),
                'update_time' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            $message = $this->formatDumpException($e);
            Db::name('sys_database_backup')->where('id', $backupId)->update([
                'status' => 2,
                'message' => mb_substr($message, 0, 250),
                'update_time' => date('Y-m-d H:i:s'),
            ]);
            throw new ApiException('备份失败：' . $message);
        }

        return ['id' => $backupId, 'backup_no' => $backupNo];
    }

    public function createScheduledBackup(array $tables = ['*'], int $partSize = self::DEFAULT_PART_SIZE, string $remark = '定时全量备份'): array
    {
        return $this->createBackup($tables, $partSize, [
            'id' => null,
            'username' => '定时任务',
        ], $remark);
    }

    public function cleanupExpiredBackups(int $retentionDays = 30, int $keepLatest = 10): int
    {
        $retentionDays = max(1, $retentionDays);
        $keepLatest = max(0, $keepLatest);
        $expiredTime = date('Y-m-d H:i:s', strtotime("-{$retentionDays} days"));

        $keepIds = [];
        if ($keepLatest > 0) {
            $keepIds = Db::name('sys_database_backup')
                ->whereNull('delete_time')
                ->order('id', 'desc')
                ->limit($keepLatest)
                ->column('id');
        }

        $query = Db::name('sys_database_backup')
            ->whereNull('delete_time')
            ->where('create_time', '<', $expiredTime);

        if (!empty($keepIds)) {
            $query->whereNotIn('id', $keepIds);
        }

        $ids = $query->column('id');
        foreach ($ids as $id) {
            $this->delete((int)$id);
        }

        return count($ids);
    }

    public function getParts(int $backupId): array
    {
        return Db::name('sys_database_backup_part')
            ->where('backup_id', $backupId)
            ->order('part_no', 'asc')
            ->select()
            ->toArray();
    }

    public function getTableOptions(): array
    {
        return array_map(static fn(string $table) => [
            'label' => $table,
            'value' => $table,
        ], $this->allTables());
    }

    public function getPartFile(int $partId): array
    {
        $part = Db::name('sys_database_backup_part')->where('id', $partId)->find();
        if (!$part) {
            throw new ApiException('分卷不存在');
        }
        $path = runtime_path() . DIRECTORY_SEPARATOR . $part['file_path'];
        if (!is_file($path)) {
            throw new ApiException('分卷文件不存在');
        }
        return ['path' => $path, 'name' => $part['file_name']];
    }

    public function restore(int $backupId, string $confirm, array $adminInfo): bool
    {
        if (($adminInfo['is_super'] ?? 0) != 1) {
            throw new ApiException('仅超级管理员允许恢复备份');
        }
        if ($confirm !== 'RESTORE') {
            throw new ApiException('请输入确认文本 RESTORE');
        }

        $backup = Db::name('sys_database_backup')->where('id', $backupId)->whereNull('delete_time')->find();
        if (!$backup) {
            throw new ApiException('备份记录不存在');
        }
        $parts = $this->getParts($backupId);
        if (empty($parts)) {
            throw new ApiException('备份分卷不存在');
        }

        foreach ($parts as $part) {
            $path = runtime_path() . DIRECTORY_SEPARATOR . $part['file_path'];
            if (!is_file($path)) {
                throw new ApiException('分卷文件缺失：' . $part['file_name']);
            }
            if (hash_file('sha256', $path) !== $part['sha256']) {
                throw new ApiException('分卷校验失败：' . $part['file_name']);
            }
        }

        $mergedFile = runtime_path() . DIRECTORY_SEPARATOR . self::BASE_DIR . DIRECTORY_SEPARATOR . $backup['backup_no'] . '_restore.sql';
        try {
            foreach ($parts as $part) {
                file_put_contents(
                    $mergedFile,
                    file_get_contents(runtime_path() . DIRECTORY_SEPARATOR . $part['file_path']),
                    FILE_APPEND
                );
            }
            $this->importSqlFile($mergedFile);
            @unlink($mergedFile);
            Db::name('sys_database_backup')->where('id', $backupId)->update([
                'status' => 3,
                'message' => '最近恢复时间：' . date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            @unlink($mergedFile);
            throw new ApiException('恢复失败：' . $e->getMessage());
        }

        return true;
    }

    public function delete(int $backupId): bool
    {
        $backup = Db::name('sys_database_backup')->where('id', $backupId)->whereNull('delete_time')->find();
        if (!$backup) {
            throw new ApiException('备份记录不存在');
        }
        $parts = $this->getParts($backupId);
        foreach ($parts as $part) {
            @unlink(runtime_path() . DIRECTORY_SEPARATOR . $part['file_path']);
        }
        $dir = runtime_path() . DIRECTORY_SEPARATOR . self::BASE_DIR . DIRECTORY_SEPARATOR . $backup['backup_no'];
        if (is_dir($dir)) {
            @rmdir($dir);
        }
        Db::name('sys_database_backup')->where('id', $backupId)->update([
            'delete_time' => date('Y-m-d H:i:s'),
            'update_time' => date('Y-m-d H:i:s'),
        ]);
        Db::name('sys_database_backup_part')->where('backup_id', $backupId)->delete();
        return true;
    }

    private function dumpTables(array $config, array $tables, string $dumpFile): void
    {
        $connection = $this->createMysqliConnection($config);
        try {
            $dump = new \MySQLDump($connection, $config['charset'] ?? 'utf8mb4');
            $dump->tables = ['*' => \MySQLDump::DROP | \MySQLDump::CREATE | \MySQLDump::DATA | \MySQLDump::TRIGGERS];
            $allTables = $this->allTables();
            if (array_diff($allTables, $tables) || array_diff($tables, $allTables)) {
                $dump->tables = ['*' => \MySQLDump::NONE];
                foreach ($tables as $table) {
                    $dump->tables[$table] = \MySQLDump::DROP | \MySQLDump::CREATE | \MySQLDump::DATA | \MySQLDump::TRIGGERS;
                }
            }

            $dump->save($dumpFile);
        } finally {
            $connection->close();
        }
    }

    private function importSqlFile(string $path): void
    {
        $connection = $this->createMysqliConnection($this->dbConfig());
        try {
            $import = new \MySQLImport($connection, $this->dbConfig()['charset'] ?? 'utf8mb4');
            $import->load($path);
        } finally {
            $connection->close();
        }
    }

    private function formatDumpException(\Throwable $e): string
    {
        $message = $e->getMessage();
        if (str_contains($message, 'Access denied')) {
            return '数据库账号权限不足，无法执行备份所需的表结构或锁表查询：' . $message;
        }
        if (str_contains($message, 'LOCK TABLES')) {
            return '数据库账号缺少 LOCK TABLES 权限，无法创建一致性备份：' . $message;
        }

        return $message;
    }

    private function createMysqliConnection(array $config): \mysqli
    {
        $connection = @new \mysqli(
            $config['hostname'],
            $config['username'],
            (string)$config['password'],
            $config['database'],
            (int)($config['hostport'] ?? 3306)
        );

        if ($connection->connect_errno) {
            throw new ApiException('数据库连接失败：' . $connection->connect_error);
        }

        return $connection;
    }

    private function splitDumpFile(int $backupId, string $backupNo, string $dumpFile, string $backupDir, string $relativeDir, int $partSize): array
    {
        $handle = fopen($dumpFile, 'rb');
        if (!$handle) {
            throw new ApiException('备份文件读取失败');
        }

        $parts = [];
        $partNo = 1;
        while (!feof($handle)) {
            $fileName = sprintf('%s_part_%03d.sql', $backupNo, $partNo);
            $partPath = $backupDir . DIRECTORY_SEPARATOR . $fileName;
            $out = fopen($partPath, 'wb');
            if (!$out) {
                fclose($handle);
                throw new ApiException('分卷文件写入失败');
            }
            $written = 0;
            while ($written < $partSize && !feof($handle)) {
                $chunk = fread($handle, min(1048576, $partSize - $written));
                if ($chunk === false) {
                    fclose($out);
                    fclose($handle);
                    throw new ApiException('备份文件分卷失败');
                }
                $written += strlen($chunk);
                fwrite($out, $chunk);
            }
            fclose($out);
            if ($written === 0) {
                @unlink($partPath);
                break;
            }

            $relativePath = $relativeDir . DIRECTORY_SEPARATOR . $fileName;
            $part = [
                'backup_id' => $backupId,
                'part_no' => $partNo,
                'file_name' => $fileName,
                'file_path' => $relativePath,
                'file_size' => filesize($partPath),
                'sha256' => hash_file('sha256', $partPath),
                'create_time' => date('Y-m-d H:i:s'),
            ];
            Db::name('sys_database_backup_part')->insert($part);
            $parts[] = $part;
            $partNo++;
        }
        fclose($handle);
        return $parts;
    }

    private function filterTables(array $tables): array
    {
        $validTables = $this->allTables();
        if (in_array('*', $tables, true)) {
            return $validTables;
        }

        return array_values(array_intersect(array_filter($tables, static function ($table) {
            return is_string($table) && preg_match('/^[a-zA-Z0-9_]+$/', $table);
        }), $validTables));
    }

    private function allTables(): array
    {
        return array_map(static function (array $row) {
            return (string)reset($row);
        }, Db::query('SHOW TABLES'));
    }

    private function dbConfig(): array
    {
        return config('think-orm.connections.mysql');
    }
}
