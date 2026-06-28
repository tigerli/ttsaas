<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_user_role
 * 平台用户角色关联表
 */
final class CreateSysUserRole extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_user_role')) {
            return;
        }

        $table = $this->table('sys_user_role', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '用户角色关联',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('user_id', 'biginteger', ['null' => true, 'comment' => '用户ID'])
            ->addColumn('role_id', 'biginteger', ['null' => true, 'comment' => '角色ID'])
            ->addIndex(['user_id'], ['name' => 'idx_user_id'])
            ->addIndex(['role_id'], ['name' => 'idx_role_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_user_role')->drop()->save();
    }
}
