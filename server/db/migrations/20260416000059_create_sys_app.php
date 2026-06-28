<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_app
 * 平台应用定义表
 */
final class CreateSysApp extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_app')) {
            return;
        }

        $table = $this->table('sys_app', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台应用定义表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('app_code', 'string', ['limit' => 64, 'default' => '', 'comment' => '应用编码'])
            ->addColumn('app_name', 'string', ['limit' => 64, 'default' => '', 'comment' => '应用名称'])
            ->addColumn('icon', 'string', ['limit' => 100, 'null' => true, 'default' => null, 'comment' => '应用图标'])
            ->addColumn('description', 'string', ['limit' => 255, 'null' => true, 'default' => null, 'comment' => '应用描述'])
            ->addColumn('status', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '状态: 0-禁用, 1-正常'])
            ->addColumn('sort', 'integer', ['limit' => 11, 'default' => 0, 'comment' => '排序'])
            ->addColumn('created_by', 'integer', ['null' => true, 'default' => null, 'signed' => false, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'default' => null, 'signed' => false, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '删除时间'])
            ->addIndex(['app_code'], ['unique' => true, 'name' => 'uk_app_code'])
            ->addIndex(['status', 'sort'], ['name' => 'idx_status_sort'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_app')->drop()->save();
    }
}
