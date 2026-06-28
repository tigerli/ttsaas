<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: mch_message
 * 商户消息表
 */
final class CreateMchMessage extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_message')) {
            return;
        }

        $table = $this->table('mch_message', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户消息表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('mch_no', 'string', ['limit' => 64, 'default' => '', 'comment' => '商户号'])
            ->addColumn('title', 'string', ['limit' => 128, 'default' => '', 'comment' => '消息标题'])
            ->addColumn('content', 'text', ['null' => true, 'comment' => '消息内容'])
            ->addColumn('type', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '消息类型: 1-系统通知, 2-业务消息'])
            ->addColumn('level', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '消息级别: 1-普通, 2-重要'])
            ->addColumn('publish_time', 'datetime', ['default' => null, 'comment' => '发布时间'])
            ->addColumn('expire_time', 'datetime', ['default' => null, 'comment' => '过期时间'])
            ->addColumn('status', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '状态: 1-启用, 0-停用'])
            ->addColumn('create_time', 'datetime', ['default' => null, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['default' => null, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['default' => null, 'comment' => '删除时间'])
            ->addIndex(['mch_no'], ['name' => 'idx_mch_no'])
            ->addIndex(['type'], ['name' => 'idx_type'])
            ->addIndex(['status'], ['name' => 'idx_status'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_message')->drop()->save();
    }
}
