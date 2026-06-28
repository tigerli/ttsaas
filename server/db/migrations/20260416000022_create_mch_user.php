<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: mch_user
 * 商户用户表
 */
final class CreateMchUser extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_user')) {
            return;
        }

        $table = $this->table('mch_user', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户用户表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('mch_no', 'string', ['limit' => 64, 'comment' => '所属商户号'])
            ->addColumn('username', 'string', ['limit' => 64, 'comment' => '登录用户名'])
            ->addColumn('realname', 'string', ['limit' => 64, 'null' => true, 'comment' => '真实姓名'])
            ->addColumn('phone', 'string', ['limit' => 32, 'null' => true, 'comment' => '手机号'])
            ->addColumn('email', 'string', ['limit' => 128, 'null' => true, 'comment' => '邮箱'])
            ->addColumn('avatar', 'string', ['limit' => 255, 'null' => true, 'comment' => '头像地址'])
            ->addColumn('user_no', 'string', ['limit' => 32, 'null' => true, 'comment' => '员工编号'])
            ->addColumn('is_admin', 'integer', ['limit' => 1, 'default' => 0, 'comment' => '是否管理员 (1=是, 0=否)'])
            ->addColumn('status', 'integer', ['limit' => 1, 'default' => 1, 'comment' => '状态 (1=启用, 0=禁用)'])
            ->addColumn('last_login_time', 'datetime', ['null' => true, 'comment' => '最后登录时间'])
            ->addColumn('last_login_ip', 'string', ['limit' => 45, 'null' => true, 'comment' => '最后登录IP'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['username'], ['unique' => true, 'name' => 'uk_username'])
            ->addIndex(['mch_no', 'phone'], ['unique' => true, 'name' => 'uk_mch_phone'])
            ->addIndex(['mch_no', 'user_no'], ['unique' => true, 'name' => 'uk_mch_userno'])
            ->addIndex(['mch_no'], ['name' => 'idx_mch_no'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_user')->drop()->save();
    }
}
