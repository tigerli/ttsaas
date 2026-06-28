<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: mch_user_auth
 * 商户用户认证表
 */
final class CreateMchUserAuth extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_user_auth')) {
            return;
        }

        $table = $this->table('mch_user_auth', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户用户认证表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('mch_user_id', 'integer', ['signed' => false, 'comment' => '商户用户ID'])
            ->addColumn('identity_type', 'string', ['limit' => 32, 'comment' => '认证类型'])
            ->addColumn('identifier', 'string', ['limit' => 128, 'null' => true, 'comment' => '认证标识'])
            ->addColumn('credential', 'string', ['limit' => 255, 'null' => true, 'comment' => '凭证'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['mch_user_id'], ['name' => 'idx_mch_user_id'])
            ->addIndex(['identity_type'], ['name' => 'idx_identity_type'])
            ->addIndex(['identity_type', 'identifier'], ['unique' => true, 'name' => 'uk_identity_identifier'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_user_auth')->drop()->save();
    }
}
