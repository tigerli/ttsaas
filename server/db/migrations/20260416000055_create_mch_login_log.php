<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建商户登录日志表
 */
final class CreateMchLoginLog extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_login_log')) {
            return;
        }

        $table = $this->table('mch_login_log', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户登录日志表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('mch_no', 'string', ['limit' => 64, 'comment' => '商户号'])
            ->addColumn('username', 'string', ['limit' => 20, 'null' => true, 'comment' => '用户名'])
            ->addColumn('ip', 'string', ['limit' => 45, 'null' => true, 'comment' => '登录IP地址'])
            ->addColumn('ip_location', 'string', ['limit' => 255, 'null' => true, 'comment' => 'IP所属地'])
            ->addColumn('os', 'string', ['limit' => 50, 'null' => true, 'comment' => '操作系统'])
            ->addColumn('browser', 'string', ['limit' => 50, 'null' => true, 'comment' => '浏览器'])
            ->addColumn('status', 'integer', ['limit' => 6, 'null' => true, 'default' => 1, 'comment' => '登录状态 (1成功 2失败)'])
            ->addColumn('message', 'string', ['limit' => 50, 'null' => true, 'comment' => '提示消息'])
            ->addColumn('login_time', 'datetime', ['null' => true, 'default' => 'CURRENT_TIMESTAMP', 'comment' => '登录时间'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['mch_no'], ['name' => 'idx_mch_no'])
            ->addIndex(['username'], ['name' => 'idx_username'])
            ->addIndex(['login_time'], ['name' => 'idx_login_time'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_login_log')->drop()->save();
    }
}
