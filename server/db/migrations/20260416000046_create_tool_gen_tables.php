<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: tool_gen_tables
 * 代码生成表配置表
 */
final class CreateToolGenTables extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('tool_gen_tables')) {
            return;
        }

        $table = $this->table('tool_gen_tables', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '代码生成表配置表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('table_name', 'string', ['limit' => 200, 'comment' => '表名称'])
            ->addColumn('table_comment', 'string', ['limit' => 500, 'comment' => '表注释'])
            ->addColumn('class_name', 'string', ['limit' => 100, 'null' => true, 'comment' => '实体类名称'])
            ->addColumn('tpl_category', 'string', ['limit' => 200, 'null' => true, 'default' => 'crud', 'comment' => '使用的模板'])
            ->addColumn('package_name', 'string', ['limit' => 100, 'null' => true, 'comment' => '生成包路径'])
            ->addColumn('module_name', 'string', ['limit' => 30, 'null' => true, 'comment' => '生成模块名'])
            ->addColumn('business_name', 'string', ['limit' => 50, 'null' => true, 'comment' => '生成业务名'])
            ->addColumn('function_name', 'string', ['limit' => 50, 'null' => true, 'comment' => '生成功能名'])
            ->addColumn('author', 'string', ['limit' => 50, 'null' => true, 'comment' => '作者'])
            ->addColumn('generate_type', 'integer', ['limit' => 1, 'default' => 0, 'comment' => '生成方式: 0压缩包下载 1自定义路径'])
            ->addColumn('generate_path', 'string', ['limit' => 255, 'null' => true, 'comment' => '自定义生成路径'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['table_name'], ['name' => 'idx_table_name'])
            ->create();
    }

    public function down(): void
    {
        $this->table('tool_gen_tables')->drop()->save();
    }
}
