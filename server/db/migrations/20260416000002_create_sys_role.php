<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_role
 * 平台角色表
 */
final class CreateSysRole extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_role')) {
            return;
        }

        $table = $this->table('sys_role', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台角色表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('name', 'string', ['limit' => 64, 'comment' => '角色名称'])
            ->addColumn('code', 'string', ['limit' => 64, 'comment' => '角色标识(英文唯一)'])
            ->addColumn('level', 'integer', ['null' => true, 'default' => 1, 'comment' => '角色级别(1-100)'])
            ->addColumn('data_scope', 'integer', ['limit' => 4, 'null' => true, 'default' => 1, 'comment' => '数据范围: 1全部, 2本部门及下属, 3本部门, 4仅本人, 5自定义'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('sort', 'integer', ['null' => true, 'default' => 100, 'comment' => '排序'])
            ->addColumn('status', 'integer', ['limit' => 1, 'null' => true, 'default' => 1, 'comment' => '状态: 1启用, 0禁用'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['code'], ['unique' => true, 'name' => 'uk_code'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_role')->drop()->save();
    }
}
