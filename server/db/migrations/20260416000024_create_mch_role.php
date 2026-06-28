<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: mch_role
 * 商户角色表
 */
final class CreateMchRole extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_role')) {
            return;
        }

        $table = $this->table('mch_role', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户角色表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('mch_no', 'string', ['limit' => 64, 'comment' => '所属商户号'])
            ->addColumn('name', 'string', ['limit' => 64, 'comment' => '角色名称'])
            ->addColumn('code', 'string', ['limit' => 64, 'comment' => '角色标识'])
            ->addColumn('data_scope', 'integer', ['limit' => 4, 'null' => true, 'default' => 1, 'comment' => '数据范围'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('sort', 'integer', ['null' => true, 'default' => 100, 'comment' => '排序'])
            ->addColumn('status', 'integer', ['limit' => 1, 'null' => true, 'default' => 1, 'comment' => '状态: 1启用, 0禁用'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['mch_no'], ['name' => 'idx_mch_no'])
            ->addIndex(['mch_no', 'code'], ['unique' => true, 'name' => 'uk_mch_role_code'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_role')->drop()->save();
    }
}
