<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_mail
 * 平台邮件记录表
 */
final class CreateSysMail extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_mail')) {
            return;
        }

        $table = $this->table('sys_mail', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台邮件记录表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '编号'])
            ->addColumn('gateway', 'string', ['limit' => 50, 'null' => true, 'comment' => '网关'])
            ->addColumn('from', 'string', ['limit' => 50, 'null' => true, 'comment' => '发送人'])
            ->addColumn('email', 'string', ['limit' => 50, 'null' => true, 'comment' => '接收人'])
            ->addColumn('code', 'string', ['limit' => 20, 'null' => true, 'comment' => '验证码'])
            ->addColumn('content', 'string', ['limit' => 500, 'null' => true, 'comment' => '邮箱内容'])
            ->addColumn('status', 'string', ['limit' => 20, 'null' => true, 'comment' => '发送状态'])
            ->addColumn('response', 'string', ['limit' => 500, 'null' => true, 'comment' => '返回结果'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['create_time'], ['name' => 'idx_create_time'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_mail')->drop()->save();
    }
}
