<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: mch_message_read
 * 商户消息已读表
 */
final class CreateMchMessageRead extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_message_read')) {
            return;
        }

        $table = $this->table('mch_message_read', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户消息已读表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('message_id', 'biginteger', ['signed' => false, 'comment' => '消息ID'])
            ->addColumn('mch_no', 'string', ['limit' => 64, 'default' => '', 'comment' => '商户号'])
            ->addColumn('mch_user_id', 'biginteger', ['signed' => false, 'comment' => '商户用户ID'])
            ->addColumn('read_time', 'datetime', ['default' => null, 'comment' => '阅读时间'])
            ->addColumn('create_time', 'datetime', ['default' => null, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['default' => null, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['default' => null, 'comment' => '删除时间'])
            ->addIndex(['message_id', 'mch_user_id'], ['unique' => true, 'name' => 'uk_message_user'])
            ->addIndex(['mch_no'], ['name' => 'idx_mch_no'])
            ->addIndex(['mch_user_id'], ['name' => 'idx_mch_user_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_message_read')->drop()->save();
    }
}
