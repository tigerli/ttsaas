<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_role_dept
 * 平台角色部门关联表
 */
final class CreateSysRoleDept extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_role_dept')) {
            return;
        }

        $table = $this->table('sys_role_dept', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台角色部门关联表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('role_id', 'biginteger', ['signed' => false, 'comment' => '角色ID'])
            ->addColumn('dept_id', 'biginteger', ['signed' => false, 'comment' => '部门ID'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addIndex(['role_id'], ['name' => 'idx_role_id'])
            ->addIndex(['dept_id'], ['name' => 'idx_dept_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_role_dept')->drop()->save();
    }
}
