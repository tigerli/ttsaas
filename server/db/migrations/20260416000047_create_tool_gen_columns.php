<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: tool_gen_columns
 * 代码生成字段配置表
 */
final class CreateToolGenColumns extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('tool_gen_columns')) {
            return;
        }

        $table = $this->table('tool_gen_columns', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '代码生成字段配置表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('table_id', 'integer', ['signed' => false, 'comment' => '表ID'])
            ->addColumn('column_name', 'string', ['limit' => 200, 'comment' => '字段名称'])
            ->addColumn('column_comment', 'string', ['limit' => 500, 'null' => true, 'comment' => '字段注释'])
            ->addColumn('column_type', 'string', ['limit' => 100, 'comment' => '字段类型'])
            ->addColumn('attr_name', 'string', ['limit' => 200, 'comment' => '字段属性名'])
            ->addColumn('attr_type', 'string', ['limit' => 100, 'comment' => '字段属性类型'])
            ->addColumn('is_pk', 'integer', ['limit' => 1, 'default' => 2, 'comment' => '是否主键 (1是 2否)'])
            ->addColumn('is_increment', 'integer', ['limit' => 1, 'default' => 2, 'comment' => '是否自增 (1是 2否)'])
            ->addColumn('is_required', 'integer', ['limit' => 1, 'default' => 2, 'comment' => '是否必填 (1是 2否)'])
            ->addColumn('is_insert', 'integer', ['limit' => 1, 'default' => 2, 'comment' => '是否插入字段 (1是 2否)'])
            ->addColumn('is_edit', 'integer', ['limit' => 1, 'default' => 2, 'comment' => '是否编辑字段 (1是 2否)'])
            ->addColumn('is_list', 'integer', ['limit' => 1, 'default' => 2, 'comment' => '是否列表字段 (1是 2否)'])
            ->addColumn('is_query', 'integer', ['limit' => 1, 'default' => 2, 'comment' => '是否查询字段 (1是 2否)'])
            ->addColumn('query_type', 'string', ['limit' => 100, 'null' => true, 'default' => 'EQ', 'comment' => '查询方式'])
            ->addColumn('html_type', 'string', ['limit' => 200, 'comment' => '显示类型'])
            ->addColumn('dict_type', 'string', ['limit' => 200, 'null' => true, 'comment' => '字典类型'])
            ->addColumn('sort', 'integer', ['null' => true, 'default' => 0, 'comment' => '排序'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['table_id'], ['name' => 'idx_table_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('tool_gen_columns')->drop()->save();
    }
}
