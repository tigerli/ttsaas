<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_user
 * 平台用户表
 */
final class CreateSysUser extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_user')) {
            return;
        }

        $table = $this->table('sys_user', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台用户表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('username', 'string', ['limit' => 64, 'comment' => '登录账号'])
            ->addColumn('password', 'string', ['limit' => 255, 'comment' => '加密密码'])
            ->addColumn('realname', 'string', ['limit' => 64, 'null' => true, 'comment' => '真实姓名'])
            ->addColumn('gender', 'string', ['limit' => 10, 'null' => true, 'comment' => '性别'])
            ->addColumn('avatar', 'string', ['limit' => 255, 'null' => true, 'comment' => '头像'])
            ->addColumn('email', 'string', ['limit' => 128, 'null' => true, 'comment' => '邮箱'])
            ->addColumn('phone', 'string', ['limit' => 20, 'null' => true, 'comment' => '手机号'])
            ->addColumn('signed', 'string', ['limit' => 255, 'null' => true, 'comment' => '个性签名'])
            ->addColumn('dashboard', 'string', ['limit' => 255, 'null' => true, 'default' => 'work', 'comment' => '工作台'])
            ->addColumn('dept_id', 'biginteger', ['signed' => false, 'null' => true, 'comment' => '主归属部门'])
            ->addColumn('is_super', 'integer', ['limit' => 1, 'null' => true, 'default' => 0, 'comment' => '是否超级管理员'])
            ->addColumn('status', 'integer', ['limit' => 1, 'null' => true, 'default' => 1, 'comment' => '状态: 1启用, 0禁用'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('login_time', 'timestamp', ['null' => true, 'comment' => '最后登录时间'])
            ->addColumn('login_ip', 'string', ['limit' => 45, 'null' => true, 'comment' => '最后登录IP'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['username'], ['unique' => true, 'name' => 'uk_username'])
            ->addIndex(['dept_id'], ['name' => 'idx_dept_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_user')->drop()->save();
    }
}
