<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: mch_user_role
 * 商户用户角色关联表
 */
final class CreateMchUserRole extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_user_role')) {
            return;
        }

        $table = $this->table('mch_user_role', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户用户角色关联表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('user_id', 'biginteger', ['signed' => false, 'comment' => '用户ID'])
            ->addColumn('role_id', 'biginteger', ['signed' => false, 'comment' => '角色ID'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addIndex(['user_id'], ['name' => 'idx_user_id'])
            ->addIndex(['role_id'], ['name' => 'idx_role_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_user_role')->drop()->save();
    }
}
