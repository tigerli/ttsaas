<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_database_backup_part
 * 数据库备份分卷表
 */
final class CreateSysDatabaseBackupPart extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_database_backup_part')) {
            return;
        }

        $table = $this->table('sys_database_backup_part', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '数据库备份分卷表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('backup_id', 'biginteger', ['signed' => false, 'comment' => '备份ID'])
            ->addColumn('part_no', 'integer', ['default' => 1, 'comment' => '分卷序号'])
            ->addColumn('file_name', 'string', ['limit' => 128, 'comment' => '文件名'])
            ->addColumn('file_path', 'string', ['limit' => 255, 'comment' => '相对路径'])
            ->addColumn('file_size', 'biginteger', ['default' => 0, 'comment' => '文件大小'])
            ->addColumn('sha256', 'string', ['limit' => 64, 'comment' => '文件SHA256'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addIndex(['backup_id'], ['name' => 'idx_backup_id'])
            ->addIndex(['backup_id', 'part_no'], ['unique' => true, 'name' => 'uk_backup_part'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_database_backup_part')->drop()->save();
    }
}
