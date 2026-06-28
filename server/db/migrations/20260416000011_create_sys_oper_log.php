<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_oper_log
 * 平台操作日志表
 */
final class CreateSysOperLog extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_oper_log')) {
            return;
        }

        $table = $this->table('sys_oper_log', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台操作日志表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('username', 'string', ['limit' => 20, 'null' => true, 'comment' => '用户名'])
            ->addColumn('app', 'string', ['limit' => 50, 'null' => true, 'comment' => '应用名称'])
            ->addColumn('method', 'string', ['limit' => 20, 'null' => true, 'comment' => '请求方式'])
            ->addColumn('router', 'string', ['limit' => 500, 'null' => true, 'comment' => '请求路由'])
            ->addColumn('service_name', 'string', ['limit' => 30, 'null' => true, 'comment' => '业务名称'])
            ->addColumn('ip', 'string', ['limit' => 45, 'null' => true, 'comment' => '请求IP地址'])
            ->addColumn('ip_location', 'string', ['limit' => 255, 'null' => true, 'comment' => 'IP所属地'])
            ->addColumn('request_data', 'text', ['null' => true, 'comment' => '请求数据'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['username'], ['name' => 'idx_username'])
            ->addIndex(['create_time'], ['name' => 'idx_create_time'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_oper_log')->drop()->save();
    }
}
