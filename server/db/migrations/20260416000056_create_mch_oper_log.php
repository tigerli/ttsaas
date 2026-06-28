<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建商户操作日志表
 */
final class CreateMchOperLog extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_oper_log')) {
            return;
        }

        $table = $this->table('mch_oper_log', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户操作日志表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键'])
            ->addColumn('mch_no', 'string', ['limit' => 64, 'comment' => '商户号'])
            ->addColumn('username', 'string', ['limit' => 20, 'null' => true, 'comment' => '用户名'])
            ->addColumn('app', 'string', ['limit' => 50, 'null' => true, 'comment' => '应用名称'])
            ->addColumn('method', 'string', ['limit' => 20, 'null' => true, 'comment' => '请求方式'])
            ->addColumn('router', 'string', ['limit' => 500, 'null' => true, 'comment' => '请求路由'])
            ->addColumn('service_name', 'string', ['limit' => 30, 'null' => true, 'comment' => '业务名称'])
            ->addColumn('ip', 'string', ['limit' => 45, 'null' => true, 'comment' => '请求IP地址'])
            ->addColumn('ip_location', 'string', ['limit' => 255, 'null' => true, 'comment' => 'IP所属地'])
            ->addColumn('request_data', 'text', ['null' => true, 'comment' => '请求数据'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['mch_no'], ['name' => 'idx_mch_no'])
            ->addIndex(['username'], ['name' => 'idx_username'])
            ->addIndex(['create_time'], ['name' => 'idx_create_time'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_oper_log')->drop()->save();
    }
}
