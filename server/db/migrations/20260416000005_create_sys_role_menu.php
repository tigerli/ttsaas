<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_role_menu
 * 平台角色菜单关联表
 */
final class CreateSysRoleMenu extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_role_menu')) {
            return;
        }

        $table = $this->table('sys_role_menu', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台角色菜单关联表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('role_id', 'biginteger', ['signed' => false, 'comment' => '角色ID'])
            ->addColumn('menu_id', 'biginteger', ['signed' => false, 'comment' => '菜单ID'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addIndex(['role_id'], ['name' => 'idx_role_id'])
            ->addIndex(['menu_id'], ['name' => 'idx_menu_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_role_menu')->drop()->save();
    }
}
