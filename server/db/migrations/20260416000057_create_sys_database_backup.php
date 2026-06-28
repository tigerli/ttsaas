<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_database_backup
 * 数据库备份批次表
 */
final class CreateSysDatabaseBackup extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_database_backup')) {
            return;
        }

        $table = $this->table('sys_database_backup', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '数据库备份批次表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('backup_no', 'string', ['limit' => 64, 'comment' => '备份编号'])
            ->addColumn('database_name', 'string', ['limit' => 128, 'default' => '', 'comment' => '数据库名'])
            ->addColumn('backup_type', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '备份类型: 1-全量, 2-选表'])
            ->addColumn('tables', 'text', ['null' => true, 'comment' => '备份表JSON'])
            ->addColumn('part_size', 'biginteger', ['default' => 5242880, 'comment' => '分卷大小'])
            ->addColumn('part_count', 'integer', ['default' => 0, 'comment' => '分卷数量'])
            ->addColumn('total_size', 'biginteger', ['default' => 0, 'comment' => '总大小'])
            ->addColumn('status', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '状态: 1-成功, 2-失败, 3-已恢复'])
            ->addColumn('message', 'string', ['limit' => 255, 'null' => true, 'comment' => '状态说明'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'biginteger', ['signed' => false, 'null' => true, 'comment' => '创建人ID'])
            ->addColumn('created_name', 'string', ['limit' => 64, 'null' => true, 'comment' => '创建人'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['backup_no'], ['unique' => true, 'name' => 'uk_backup_no'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_database_backup')->drop()->save();
    }
}
