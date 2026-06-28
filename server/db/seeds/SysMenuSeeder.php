<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_menu
 */
class SysMenuSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            ['id' => 1, 'parent_id' => 0, 'name' => '仪表盘', 'code' => 'Dashboard', 'slug' => null, 'type' => 1, 'path' => '/dashboard', 'component' => null, 'method' => null, 'icon' => 'ri:pie-chart-line', 'sort' => 100, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 2, 'parent_id' => 1, 'name' => '工作台', 'code' => 'Console', 'slug' => null, 'type' => 2, 'path' => 'console', 'component' => '/dashboard/console', 'method' => null, 'icon' => 'ri:home-smile-2-line', 'sort' => 100, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 1, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 21, 'parent_id' => 1, 'name' => '个人中心', 'code' => 'UserCenter', 'slug' => null, 'type' => 2, 'path' => 'user-center', 'component' => '/dashboard/user-center/index', 'method' => null, 'icon' => 'ri:user-2-line', 'sort' => 100, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 1, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],

            ['id' => 3, 'parent_id' => 0, 'name' => '系统管理', 'code' => 'System', 'slug' => null, 'type' => 1, 'path' => '/system', 'component' => null, 'method' => null, 'icon' => 'ri:user-3-line', 'sort' => 70, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 4, 'parent_id' => 3, 'name' => '用户管理', 'code' => 'User', 'slug' => null, 'type' => 2, 'path' => 'user', 'component' => '/system/user', 'method' => null, 'icon' => 'ri:user-line', 'sort' => 100, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 5, 'parent_id' => 3, 'name' => '部门管理', 'code' => 'Dept', 'slug' => null, 'type' => 2, 'path' => 'dept', 'component' => '/system/dept', 'method' => null, 'icon' => 'ri:node-tree', 'sort' => 90, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 6, 'parent_id' => 3, 'name' => '角色管理', 'code' => 'Role', 'slug' => null, 'type' => 2, 'path' => 'role', 'component' => '/system/role', 'method' => null, 'icon' => 'ri:admin-line', 'sort' => 80, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 7, 'parent_id' => 3, 'name' => '岗位管理', 'code' => 'Post', 'slug' => null, 'type' => 2, 'path' => 'post', 'component' => '/system/post', 'method' => null, 'icon' => 'ri:signpost-line', 'sort' => 70, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 8, 'parent_id' => 3, 'name' => '菜单管理', 'code' => 'Menu', 'slug' => null, 'type' => 2, 'path' => 'menu', 'component' => '/system/menu', 'method' => null, 'icon' => 'ri:menu-line', 'sort' => 60, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 18, 'parent_id' => 3, 'name' => '系统设置', 'code' => 'Config', 'slug' => null, 'type' => 2, 'path' => 'config', 'component' => '/system/config', 'method' => null, 'icon' => 'ri:settings-4-line', 'sort' => 50, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],

            ['id' => 1000, 'parent_id' => 0, 'name' => '商户管理', 'code' => 'Merchant', 'slug' => null, 'type' => 1, 'path' => '/mch', 'component' => null, 'method' => null, 'icon' => 'ri:store-2-line', 'sort' => 90, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-04-08 16:28:25', 'update_time' => '2026-04-08 16:28:25', 'delete_time' => null],
            ['id' => 1132, 'parent_id' => 1000, 'name' => '商户列表', 'code' => 'mch-info', 'slug' => null, 'type' => 2, 'path' => 'mch-info', 'component' => '/plugin/mch/mch-info', 'method' => null, 'icon' => 'ri:store-line', 'sort' => 100, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 2, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-04-08 16:28:25', 'update_time' => '2026-04-08 16:28:25', 'delete_time' => null],
            ['id' => 1200, 'parent_id' => 1000, 'name' => '应用管理', 'code' => 'mch-app', 'slug' => null, 'type' => 2, 'path' => 'mch-app', 'component' => '/plugin/mch/mch-app', 'method' => null, 'icon' => 'ri:apps-2-line', 'sort' => 90, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-04-08 16:28:25', 'update_time' => '2026-04-08 16:28:25', 'delete_time' => null],
            ['id' => 1210, 'parent_id' => 1000, 'name' => '商户菜单', 'code' => 'mch-menu', 'slug' => null, 'type' => 2, 'path' => 'mch-menu', 'component' => '/plugin/mch/mch-menu/index', 'method' => null, 'icon' => 'ri:menu-2-line', 'sort' => 80, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-04-08 16:28:25', 'update_time' => '2026-04-08 16:28:25', 'delete_time' => null],
            ['id' => 1220, 'parent_id' => 1000, 'name' => '商户消息', 'code' => 'mch-message', 'slug' => null, 'type' => 2, 'path' => 'mch-message', 'component' => '/plugin/mch/mch-message', 'method' => null, 'icon' => 'ri:notification-3-line', 'sort' => 70, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-04-08 16:28:25', 'update_time' => '2026-04-08 16:28:25', 'delete_time' => null],
            ['id' => 1230, 'parent_id' => 1000, 'name' => '商户登录日志', 'code' => 'mch-login-log', 'slug' => null, 'type' => 2, 'path' => 'mch-login-log', 'component' => '/plugin/mch/mch-login-log', 'method' => null, 'icon' => 'ri:login-circle-line', 'sort' => 60, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-04-08 16:28:25', 'update_time' => '2026-04-08 16:28:25', 'delete_time' => null],
            ['id' => 1240, 'parent_id' => 1000, 'name' => '商户操作日志', 'code' => 'mch-oper-log', 'slug' => null, 'type' => 2, 'path' => 'mch-oper-log', 'component' => '/plugin/mch/mch-oper-log', 'method' => null, 'icon' => 'ri:shield-keyhole-line', 'sort' => 50, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-04-08 16:28:25', 'update_time' => '2026-04-08 16:28:25', 'delete_time' => null],

            ['id' => 10, 'parent_id' => 0, 'name' => '运维管理', 'code' => 'Safeguard', 'slug' => null, 'type' => 1, 'path' => '/safeguard', 'component' => null, 'method' => null, 'icon' => 'ri:shield-check-line', 'sort' => 80, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 11, 'parent_id' => 10, 'name' => '缓存管理', 'code' => 'Cache', 'slug' => null, 'type' => 2, 'path' => 'cache', 'component' => '/safeguard/cache', 'method' => null, 'icon' => 'ri:keyboard-box-line', 'sort' => 100, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 12, 'parent_id' => 10, 'name' => '数据字典', 'code' => 'Dict', 'slug' => null, 'type' => 2, 'path' => 'dict', 'component' => '/safeguard/dict', 'method' => null, 'icon' => 'ri:database-2-line', 'sort' => 90, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 13, 'parent_id' => 10, 'name' => '附件管理', 'code' => 'Attachment', 'slug' => null, 'type' => 2, 'path' => 'attachment', 'component' => '/safeguard/attachment', 'method' => null, 'icon' => 'ri:file-cloud-line', 'sort' => 80, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 14, 'parent_id' => 10, 'name' => '数据表维护', 'code' => 'Database', 'slug' => null, 'type' => 2, 'path' => 'database', 'component' => '/safeguard/database', 'method' => null, 'icon' => 'ri:database-line', 'sort' => 70, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 71, 'parent_id' => 10, 'name' => '数据库备份', 'code' => 'DatabaseBackup', 'slug' => null, 'type' => 2, 'path' => 'database-backup', 'component' => '/safeguard/database-backup', 'method' => null, 'icon' => 'ri:archive-drawer-line', 'sort' => 65, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 15, 'parent_id' => 10, 'name' => '登录日志', 'code' => 'LoginLog', 'slug' => null, 'type' => 2, 'path' => 'login-log', 'component' => '/safeguard/login-log', 'method' => null, 'icon' => 'ri:login-circle-line', 'sort' => 60, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 16, 'parent_id' => 10, 'name' => '操作日志', 'code' => 'OperLog', 'slug' => null, 'type' => 2, 'path' => 'oper-log', 'component' => '/safeguard/oper-log', 'method' => null, 'icon' => 'ri:shield-keyhole-line', 'sort' => 50, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 17, 'parent_id' => 10, 'name' => '邮件日志', 'code' => 'EmailLog', 'slug' => null, 'type' => 2, 'path' => 'email-log', 'component' => '/safeguard/email-log', 'method' => null, 'icon' => 'ri:mail-line', 'sort' => 40, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 70, 'parent_id' => 10, 'name' => '服务监控', 'code' => 'Server', 'slug' => null, 'type' => 2, 'path' => 'server', 'component' => '/safeguard/server', 'method' => null, 'icon' => 'ri:server-line', 'sort' => 30, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],

            ['id' => 19, 'parent_id' => 0, 'name' => '接口文档', 'code' => 'Document', 'slug' => null, 'type' => 4, 'path' => null, 'component' => null, 'method' => null, 'icon' => 'ri:file-copy-2-fill', 'sort' => 50, 'link_url' => 'http://127.0.0.1:8787/admin/swagger', 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],

            ['id' => 80, 'parent_id' => 0, 'name' => '工具', 'code' => 'Tool', 'slug' => null, 'type' => 1, 'path' => '/tool', 'component' => null, 'method' => null, 'icon' => 'ri:tools-line', 'sort' => 60, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 81, 'parent_id' => 80, 'name' => '代码生成', 'code' => 'Code', 'slug' => null, 'type' => 2, 'path' => 'code', 'component' => '/tool/code', 'method' => null, 'icon' => 'ri:code-s-slash-line', 'sort' => 100, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
            ['id' => 82, 'parent_id' => 80, 'name' => '定时任务', 'code' => 'Crontab', 'slug' => null, 'type' => 2, 'path' => 'crontab', 'component' => '/tool/crontab', 'method' => null, 'icon' => 'ri:time-line', 'sort' => 90, 'link_url' => null, 'is_iframe' => 2, 'is_keep_alive' => 2, 'is_hidden' => 2, 'is_fixed_tab' => 2, 'is_full_page' => 2, 'generate_id' => 0, 'generate_key' => null, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null],
        ];

        $permissions = [
            4 => [
                [2101, '用户列表', 'core:user:index'],
                [2102, '用户读取', 'core:user:read'],
                [2103, '用户新增', 'core:user:save'],
                [2104, '用户修改', 'core:user:update'],
                [2105, '用户删除', 'core:user:destroy'],
                [2106, '用户缓存', 'core:user:cache'],
                [2107, '修改密码', 'core:user:password'],
                [2108, '设置首页', 'core:user:home'],
                [2109, '用户选择', 'core:system:user'],
            ],
            5 => [
                [2111, '部门列表', 'core:dept:index'],
                [2112, '部门读取', 'core:dept:read'],
                [2113, '部门新增', 'core:dept:save'],
                [2114, '部门修改', 'core:dept:update'],
                [2115, '部门删除', 'core:dept:destroy'],
            ],
            6 => [
                [2121, '角色列表', 'core:role:index'],
                [2122, '角色读取', 'core:role:read'],
                [2123, '角色新增', 'core:role:save'],
                [2124, '角色修改', 'core:role:update'],
                [2125, '角色删除', 'core:role:destroy'],
                [2126, '角色菜单权限', 'core:role:menu'],
                [2127, '角色数据权限', 'core:role:dataPermission'],
            ],
            7 => [
                [2131, '岗位列表', 'core:post:index'],
                [2132, '岗位读取', 'core:post:read'],
                [2133, '岗位新增', 'core:post:save'],
                [2134, '岗位修改', 'core:post:update'],
                [2135, '岗位删除', 'core:post:destroy'],
                [2136, '岗位导入', 'core:post:import'],
                [2137, '岗位导出', 'core:post:export'],
            ],
            8 => [
                [2141, '菜单列表', 'core:menu:index'],
                [2142, '菜单读取', 'core:menu:read'],
                [2143, '菜单新增', 'core:menu:save'],
                [2144, '菜单修改', 'core:menu:update'],
                [2145, '菜单删除', 'core:menu:destroy'],
            ],
            18 => [
                [2151, '系统设置列表', 'core:config:index'],
                [2152, '系统设置管理', 'core:config:edit'],
                [2153, '系统设置修改', 'core:config:update'],
            ],
            1132 => [
                [2201, '商户列表', 'mch:MchInfo:mch:index'],
                [2202, '商户读取', 'mch:MchInfo:mch:read'],
                [2203, '商户新增', 'mch:MchInfo:mch:save'],
                [2204, '商户修改', 'mch:MchInfo:mch:update'],
                [2205, '商户删除', 'mch:MchInfo:mch:destroy'],
                [2206, '商户应用授权读取', 'mch:app-auth:read'],
                [2207, '商户应用授权保存', 'mch:app-auth:save'],
            ],
            1200 => [
                [2251, '应用列表', 'mch:app:index'],
                [2252, '应用读取', 'mch:app:read'],
                [2253, '应用新增', 'mch:app:save'],
                [2254, '应用修改', 'mch:app:update'],
                [2255, '应用删除', 'mch:app:destroy'],
                [2256, '应用绑定菜单', 'mch:app:menu'],
            ],
            1210 => [
                [2211, '商户菜单列表', 'core:mch-menu:index'],
                [2212, '商户菜单读取', 'core:mch-menu:read'],
                [2213, '商户菜单新增', 'core:mch-menu:save'],
                [2214, '商户菜单修改', 'core:mch-menu:update'],
                [2215, '商户菜单删除', 'core:mch-menu:destroy'],
            ],
            1220 => [
                [2221, '商户消息列表', 'mch_message:index'],
                [2222, '商户消息读取', 'mch_message:read'],
                [2223, '商户消息发布', 'mch_message:save'],
                [2224, '商户消息修改', 'mch_message:update'],
                [2225, '商户消息删除', 'mch_message:destroy'],
            ],
            1230 => [
                [2231, '商户登录日志列表', 'mch:login-log:index'],
                [2232, '商户登录日志删除', 'mch:login-log:delete'],
            ],
            1240 => [
                [2241, '商户操作日志列表', 'mch:oper-log:index'],
                [2242, '商户操作日志删除', 'mch:oper-log:delete'],
            ],
            11 => [
                [2301, '缓存信息', 'core:server:cache'],
                [2302, '缓存清理', 'core:server:clear'],
            ],
            12 => [
                [2311, '字典列表', 'core:dict:index'],
                [2312, '字典管理', 'core:dict:edit'],
            ],
            13 => [
                [2321, '附件列表', 'core:attachment:index'],
                [2322, '附件管理', 'core:attachment:edit'],
                [2323, '附件资源', 'core:system:resource'],
                [2324, '上传图片', 'core:system:uploadImage'],
                [2325, '上传文件', 'core:system:uploadFile'],
                [2326, '分片上传', 'core:system:chunkUpload'],
            ],
            14 => [
                [2331, '数据表列表', 'core:database:index'],
                [2332, '数据表维护', 'core:database:edit'],
                [2333, '回收站列表', 'core:recycle:index'],
                [2334, '回收站维护', 'core:recycle:edit'],
            ],
            71 => [
                [2335, '数据库备份列表', 'core:database:backup:list'],
                [2336, '数据库创建备份', 'core:database:backup:create'],
                [2337, '数据库备份下载', 'core:database:backup:download'],
                [2338, '数据库恢复备份', 'core:database:backup:restore'],
                [2339, '数据库删除备份', 'core:database:backup:delete'],
            ],
            15 => [
                [2341, '登录日志列表', 'core:logs:login'],
                [2342, '登录日志删除', 'core:logs:deleteLogin'],
            ],
            16 => [
                [2351, '操作日志列表', 'core:logs:Oper'],
                [2352, '操作日志删除', 'core:logs:deleteOper'],
            ],
            17 => [
                [2361, '邮件日志列表', 'core:email:index'],
                [2362, '邮件日志删除', 'core:email:destroy'],
            ],
            70 => [
                [2371, '服务监控', 'core:server:monitor'],
            ],
            81 => [
                [2401, '代码生成列表', 'tool:code:index'],
                [2402, '代码生成维护', 'tool:code:edit'],
            ],
            82 => [
                [2411, '定时任务列表', 'tool:crontab:index'],
                [2412, '定时任务维护', 'tool:crontab:edit'],
                [2413, '定时任务执行', 'tool:crontab:run'],
            ],
            2 => [
                [2501, '工作台统计', 'core:console:list'],
                [2502, '统计数字', 'main_chart:num_count'],
            ],
        ];

        foreach ($permissions as $parentId => $items) {
            foreach ($items as [$id, $name, $slug]) {
                $data[] = [
                    'id' => $id,
                    'parent_id' => $parentId,
                    'name' => $name,
                    'code' => null,
                    'slug' => $slug,
                    'type' => 3,
                    'path' => null,
                    'component' => null,
                    'method' => null,
                    'icon' => null,
                    'sort' => 0,
                    'link_url' => null,
                    'is_iframe' => 2,
                    'is_keep_alive' => 2,
                    'is_hidden' => 2,
                    'is_fixed_tab' => 2,
                    'is_full_page' => 2,
                    'generate_id' => 0,
                    'generate_key' => null,
                    'status' => 1,
                    'remark' => null,
                    'created_by' => 1,
                    'updated_by' => 1,
                    'create_time' => '2026-01-01 00:00:00',
                    'update_time' => '2026-01-01 00:00:00',
                    'delete_time' => null,
                ];
            }
        }

        $this->table('sys_menu')->insert($data)->save();
    }
}
