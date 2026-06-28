<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: tool_crontab_log
 * 定时任务日志表
 */
final class CreateToolCrontabLog extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('tool_crontab_log')) {
            return;
        }

        $table = $this->table('tool_crontab_log', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '定时任务日志表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('crontab_id', 'integer', ['signed' => false, 'comment' => '任务ID'])
            ->addColumn('name', 'string', ['limit' => 100, 'null' => true, 'comment' => '任务名称'])
            ->addColumn('target', 'string', ['limit' => 500, 'null' => true, 'comment' => '调用任务字符串'])
            ->addColumn('parameter', 'string', ['limit' => 1000, 'null' => true, 'comment' => '调用任务参数'])
            ->addColumn('status', 'integer', ['limit' => 6, 'null' => true, 'default' => 1, 'comment' => '执行状态 (1成功 2失败)'])
            ->addColumn('return_data', 'text', ['null' => true, 'comment' => '返回数据'])
            ->addColumn('error_msg', 'text', ['null' => true, 'comment' => '错误信息'])
            ->addColumn('run_time', 'datetime', ['null' => true, 'comment' => '执行时间'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['crontab_id'], ['name' => 'idx_crontab_id'])
            ->addIndex(['create_time'], ['name' => 'idx_create_time'])
            ->create();
    }

    public function down(): void
    {
        $this->table('tool_crontab_log')->drop()->save();
    }
}
