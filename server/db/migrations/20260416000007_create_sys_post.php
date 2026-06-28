<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_post
 * 平台岗位表
 */
final class CreateSysPost extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_post')) {
            return;
        }

        $table = $this->table('sys_post', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台岗位表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('name', 'string', ['limit' => 50, 'null' => true, 'comment' => '岗位名称'])
            ->addColumn('code', 'string', ['limit' => 100, 'null' => true, 'comment' => '岗位代码'])
            ->addColumn('sort', 'integer', ['limit' => 5, 'signed' => false, 'null' => true, 'default' => 0, 'comment' => '排序'])
            ->addColumn('status', 'integer', ['limit' => 6, 'null' => true, 'default' => 1, 'comment' => '状态 (1正常 2停用)'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_post')->drop()->save();
    }
}
