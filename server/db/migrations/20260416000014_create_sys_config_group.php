<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_config_group
 * 平台系统配置分组表
 */
final class CreateSysConfigGroup extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_config_group')) {
            return;
        }

        $table = $this->table('sys_config_group', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台系统配置分组表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('name', 'string', ['limit' => 50, 'null' => true, 'comment' => '分组名称'])
            ->addColumn('code', 'string', ['limit' => 100, 'null' => true, 'comment' => '分组标示'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建人'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新人'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_config_group')->drop()->save();
    }
}
