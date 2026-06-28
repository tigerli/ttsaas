<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: sys_menu
 * 平台菜单表
 */
final class CreateSysMenu extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('sys_menu')) {
            return;
        }

        $table = $this->table('sys_menu', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '平台菜单表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('parent_id', 'biginteger', ['signed' => false, 'default' => 0, 'comment' => '父级ID'])
            ->addColumn('name', 'string', ['limit' => 64, 'comment' => '菜单名称'])
            ->addColumn('code', 'string', ['limit' => 64, 'null' => true, 'comment' => '组件名称'])
            ->addColumn('slug', 'string', ['limit' => 100, 'null' => true, 'comment' => '权限标识'])
            ->addColumn('type', 'integer', ['limit' => 1, 'default' => 1, 'comment' => '类型: 1目录, 2菜单, 3按钮/API'])
            ->addColumn('path', 'string', ['limit' => 255, 'null' => true, 'comment' => '路由地址'])
            ->addColumn('component', 'string', ['limit' => 255, 'null' => true, 'comment' => '前端组件路径'])
            ->addColumn('method', 'string', ['limit' => 10, 'null' => true, 'comment' => '请求方式'])
            ->addColumn('icon', 'string', ['limit' => 64, 'null' => true, 'comment' => '图标'])
            ->addColumn('sort', 'integer', ['null' => true, 'default' => 100, 'comment' => '排序'])
            ->addColumn('link_url', 'string', ['limit' => 255, 'null' => true, 'comment' => '外部链接'])
            ->addColumn('is_iframe', 'integer', ['limit' => 1, 'null' => true, 'default' => 2, 'comment' => '是否iframe'])
            ->addColumn('is_keep_alive', 'integer', ['limit' => 1, 'null' => true, 'default' => 2, 'comment' => '是否缓存'])
            ->addColumn('is_hidden', 'integer', ['limit' => 1, 'null' => true, 'default' => 2, 'comment' => '是否隐藏'])
            ->addColumn('is_fixed_tab', 'integer', ['limit' => 1, 'null' => true, 'default' => 2, 'comment' => '是否固定标签页'])
            ->addColumn('is_full_page', 'integer', ['limit' => 1, 'null' => true, 'default' => 2, 'comment' => '是否全屏'])
            ->addColumn('generate_id', 'integer', ['null' => true, 'default' => 0, 'comment' => '生成id'])
            ->addColumn('generate_key', 'string', ['limit' => 255, 'null' => true, 'comment' => '生成key'])
            ->addColumn('status', 'integer', ['limit' => 1, 'null' => true, 'default' => 1, 'comment' => '状态'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['parent_id'], ['name' => 'idx_parent_id'])
            ->addIndex(['slug'], ['name' => 'idx_slug'])
            ->create();
    }

    public function down(): void
    {
        $this->table('sys_menu')->drop()->save();
    }
}
