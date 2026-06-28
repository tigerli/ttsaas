<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_app_mch_menu
 * 应用商户菜单关联表
 */
final class CreateSysAppMchMenu extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_app_mch_menu')) {
            return;
        }

        $table = $this->table('sys_app_mch_menu', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '应用商户菜单关联表',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('app_id', 'integer', ['signed' => false, 'comment' => '应用ID'])
            ->addColumn('mch_menu_id', 'integer', ['signed' => false, 'comment' => '商户菜单ID'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'default' => null, 'comment' => '创建时间'])
            ->addIndex(['app_id', 'mch_menu_id'], ['unique' => true, 'name' => 'uk_app_menu'])
            ->addIndex(['mch_menu_id'], ['name' => 'idx_mch_menu_id'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_app_mch_menu')->drop()->save();
    }
}
