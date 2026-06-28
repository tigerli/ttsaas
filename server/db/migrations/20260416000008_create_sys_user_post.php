<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_user_post
 * 平台用户岗位关联表
 */
final class CreateSysUserPost extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_user_post')) {
            return;
        }

        $table = $this->table('sys_user_post', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台用户岗位关联表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('user_id', 'biginteger', ['signed' => false, 'comment' => '用户ID'])
            ->addColumn('post_id', 'biginteger', ['signed' => false, 'comment' => '岗位ID'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addIndex(['user_id'], ['name' => 'idx_user_id'])
            ->addIndex(['post_id'], ['name' => 'idx_post_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_user_post')->drop()->save();
    }
}
