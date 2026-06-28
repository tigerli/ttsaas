<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: tool_crontab
 * 定时任务表
 */
final class CreateToolCrontab extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('tool_crontab')) {
            return;
        }

        $table = $this->table('tool_crontab', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '定时任务表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('name', 'string', ['limit' => 100, 'null' => true, 'comment' => '任务名称'])
            ->addColumn('type', 'integer', ['limit' => 6, 'null' => true, 'default' => 4, 'comment' => '任务类型'])
            ->addColumn('target', 'string', ['limit' => 500, 'null' => true, 'comment' => '调用任务字符串'])
            ->addColumn('parameter', 'string', ['limit' => 1000, 'null' => true, 'comment' => '调用任务参数'])
            ->addColumn('task_style', 'integer', ['limit' => 1, 'null' => true, 'comment' => '执行类型'])
            ->addColumn('rule', 'string', ['limit' => 32, 'null' => true, 'comment' => '任务执行表达式'])
            ->addColumn('singleton', 'integer', ['limit' => 6, 'null' => true, 'default' => 1, 'comment' => '是否单次执行'])
            ->addColumn('status', 'integer', ['limit' => 6, 'null' => true, 'default' => 1, 'comment' => '状态 (1正常 2停用)'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->create();
    }

    public function down(): void
    {
        $this->table('tool_crontab')->drop()->save();
    }
}
