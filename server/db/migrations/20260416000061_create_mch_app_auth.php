<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: mch_app_auth
 * 商户应用授权表
 */
final class CreateMchAppAuth extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_app_auth')) {
            return;
        }

        $table = $this->table('mch_app_auth', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户应用授权表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('mch_no', 'string', ['limit' => 64, 'default' => '', 'comment' => '商户号'])
            ->addColumn('app_id', 'integer', ['signed' => false, 'comment' => '应用ID'])
            ->addColumn('status', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '状态: 0-禁用, 1-正常, 2-过期'])
            ->addColumn('start_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '生效时间'])
            ->addColumn('expire_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '到期时间，为空表示长期有效'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'default' => null, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'default' => null, 'signed' => false, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'default' => null, 'signed' => false, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '更新时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '删除时间'])
            ->addIndex(['mch_no', 'app_id'], ['unique' => true, 'name' => 'uk_mch_app'])
            ->addIndex(['app_id', 'status'], ['name' => 'idx_app_status'])
            ->addIndex(['mch_no', 'status'], ['name' => 'idx_mch_status'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_app_auth')->drop()->save();
    }
}
