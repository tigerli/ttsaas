<?php

namespace plugin\admin\app\model\sys;

use plugin\admin\basic\think\BaseModel;

/**
 * 数据库备份模型
 *
 * sys_database_backup 数据库备份批次表
 */
class SysDatabaseBackup extends BaseModel
{
    protected $pk = 'id';

    protected $table = 'sys_database_backup';

    public function searchBackupNoAttr($query, $value): void
    {
        $query->where('backup_no', 'like', '%' . $value . '%');
    }

    public function searchDatabaseNameAttr($query, $value): void
    {
        $query->where('database_name', 'like', '%' . $value . '%');
    }

    public function searchStatusAttr($query, $value): void
    {
        $query->where('status', $value);
    }

    public function searchBackupTypeAttr($query, $value): void
    {
        $query->where('backup_type', $value);
    }

    public function searchRemarkAttr($query, $value): void
    {
        $query->where('remark', 'like', '%' . $value . '%');
    }
}
