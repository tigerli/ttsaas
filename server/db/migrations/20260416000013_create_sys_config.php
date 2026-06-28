<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_config
 * 平台系统配置表
 */
final class CreateSysConfig extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_config')) {
            return;
        }

        $table = $this->table('sys_config', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台系统配置表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '编号'])
            ->addColumn('group_id', 'integer', ['null' => true, 'comment' => '组id'])
            ->addColumn('key', 'string', ['limit' => 32, 'comment' => '配置键名'])
            ->addColumn('value', 'text', ['null' => true, 'comment' => '配置值'])
            ->addColumn('name', 'string', ['limit' => 255, 'null' => true, 'comment' => '配置名称'])
            ->addColumn('input_type', 'string', ['limit' => 32, 'null' => true, 'comment' => '数据输入类型'])
            ->addColumn('config_select_data', 'string', ['limit' => 500, 'null' => true, 'comment' => '配置选项数据'])
            ->addColumn('sort', 'integer', ['limit' => 5, 'signed' => false, 'null' => true, 'default' => 0, 'comment' => '排序'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建人'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新人'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['group_id'], ['name' => 'idx_group_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_config')->drop()->save();
    }
}
