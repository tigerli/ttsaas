<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_login_log
 * 平台登录日志表
 */
final class CreateSysLoginLog extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_login_log')) {
            return;
        }

        $table = $this->table('sys_login_log', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台登录日志表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('username', 'string', ['limit' => 20, 'null' => true, 'comment' => '用户名'])
            ->addColumn('ip', 'string', ['limit' => 45, 'null' => true, 'comment' => '登录IP地址'])
            ->addColumn('ip_location', 'string', ['limit' => 255, 'null' => true, 'comment' => 'IP所属地'])
            ->addColumn('os', 'string', ['limit' => 50, 'null' => true, 'comment' => '操作系统'])
            ->addColumn('browser', 'string', ['limit' => 50, 'null' => true, 'comment' => '浏览器'])
            ->addColumn('status', 'integer', ['limit' => 6, 'null' => true, 'default' => 1, 'comment' => '登录状态 (1成功 2失败)'])
            ->addColumn('message', 'string', ['limit' => 50, 'null' => true, 'comment' => '提示消息'])
            ->addColumn('login_time', 'datetime', ['null' => true, 'default' => 'CURRENT_TIMESTAMP', 'comment' => '登录时间'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['username'], ['name' => 'idx_username'])
            ->addIndex(['create_time'], ['name' => 'idx_create_time'])
            ->addIndex(['login_time'], ['name' => 'idx_login_time'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_login_log')->drop()->save();
    }
}
