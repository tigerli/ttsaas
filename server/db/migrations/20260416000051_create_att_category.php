<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: att_category
 * 附件分类表
 */
final class CreateAttCategory extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('att_category')) {
            return;
        }

        $table = $this->table('att_category', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '附件分类表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('parent_id', 'integer', ['null' => true, 'default' => 0, 'comment' => '父id'])
            ->addColumn('level', 'string', ['limit' => 255, 'null' => true, 'comment' => '组集关系'])
            ->addColumn('category_name', 'string', ['limit' => 100, 'null' => true, 'default' => '', 'comment' => '分类名称'])
            ->addColumn('sort', 'integer', ['null' => true, 'default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'integer', ['null' => true, 'default' => 1, 'comment' => '状态'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['parent_id'], ['name' => 'idx_parent_id'])
            ->addIndex(['sort'], ['name' => 'idx_sort'])
            ->create();
    }

    public function down(): void
    {
        $this->table('att_category')->drop()->save();
    }
}
