<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_dept
 * 平台部门表
 */
final class CreateSysDept extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_dept')) {
            return;
        }

        $table = $this->table('sys_dept', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台部门表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('parent_id', 'biginteger', ['signed' => false, 'default' => 0, 'comment' => '父级ID，0为根节点'])
            ->addColumn('name', 'string', ['limit' => 64, 'comment' => '部门名称'])
            ->addColumn('code', 'string', ['limit' => 64, 'null' => true, 'comment' => '部门编码'])
            ->addColumn('leader_id', 'biginteger', ['signed' => false, 'null' => true, 'comment' => '部门负责人ID'])
            ->addColumn('level', 'string', ['limit' => 255, 'null' => true, 'default' => '', 'comment' => '祖级列表'])
            ->addColumn('sort', 'integer', ['null' => true, 'default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'integer', ['limit' => 1, 'null' => true, 'default' => 1, 'comment' => '状态: 1启用, 0禁用'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['parent_id'], ['name' => 'idx_parent_id'])
            ->addIndex(['level'], ['name' => 'idx_level'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_dept')->drop()->save();
    }
}
