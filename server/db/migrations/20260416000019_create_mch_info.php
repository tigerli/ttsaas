<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: mch_info
 * 商户信息表
 */
final class CreateMchInfo extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('mch_info')) {
            return;
        }

        $table = $this->table('mch_info', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '商户信息表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('mch_no', 'string', ['limit' => 64, 'default' => '', 'comment' => '商户号'])
            ->addColumn('mch_name', 'string', ['limit' => 64, 'default' => '', 'comment' => '商户名称'])
            ->addColumn('mch_short_name', 'string', ['limit' => 32, 'default' => '', 'comment' => '商户简称'])
            ->addColumn('type', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '类型: 1-普通商户'])
            ->addColumn('contact_name', 'string', ['limit' => 32, 'default' => null, 'comment' => '联系人姓名'])
            ->addColumn('contact_tel', 'string', ['limit' => 32, 'default' => null, 'comment' => '联系人手机号'])
            ->addColumn('contact_email', 'string', ['limit' => 32, 'default' => null, 'comment' => '联系人邮箱'])
            ->addColumn('state', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '商户状态: 0-停用, 1-正常'])
            ->addColumn('expire_time', 'datetime', ['default' => null, 'comment' => '到期时间，为空表示长期有效'])
            ->addColumn('disable_type', 'string', ['limit' => 32, 'default' => null, 'comment' => '禁用类型: manual-手动, expired-到期, arrears-欠费, maintenance-维护'])
            ->addColumn('disable_reason', 'string', ['limit' => 255, 'default' => null, 'comment' => '禁用原因'])
            ->addColumn('disabled_at', 'datetime', ['default' => null, 'comment' => '禁用时间'])
            ->addColumn('enabled_at', 'datetime', ['default' => null, 'comment' => '恢复启用时间'])
            ->addColumn('auth_version', 'integer', ['limit' => 11, 'default' => 1, 'comment' => '应用授权版本号'])
            ->addColumn('remark', 'string', ['limit' => 128, 'default' => null, 'comment' => '商户备注'])
            ->addColumn('init_user_id', 'biginteger', ['default' => null, 'signed' => false, 'comment' => '初始用户ID（创建商户时，允许商户登录的用户）'])
            ->addColumn('created_uid', 'biginteger', ['default' => null, 'signed' => false, 'comment' => '创建者用户ID'])
            ->addColumn('created_by', 'string', ['limit' => 64, 'default' => null, 'comment' => '创建者姓名'])
            ->addColumn('create_time', 'datetime', ['default' => null, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['default' => null, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['default' => null, 'comment' => '删除时间'])
            ->addIndex(['mch_no'], ['unique' => true, 'name' => 'uk_mch_no'])
            ->create();
    }

    public function down(): void
    {
        $this->table('mch_info')->drop()->save();
    }
}
