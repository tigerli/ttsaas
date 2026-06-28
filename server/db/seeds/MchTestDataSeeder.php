<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: 商户测试数据
 */
class MchTestDataSeeder extends AbstractSeed
{
    private const DEFAULT_AVATAR = 'http://127.0.0.1:8787/storage/default/avatar-default.png';

    public function run(): void
    {
        $now = '2026-01-01 00:00:00';
        $password = password_hash('admin', PASSWORD_DEFAULT);

        $this->table('mch_info')->insert([
            [
                'id' => 1,
                'mch_no' => 'M10001',
                'mch_name' => '星云科技有限公司',
                'mch_short_name' => '星云科技',
                'type' => 1,
                'contact_name' => '陈星',
                'contact_tel' => '13900010001',
                'contact_email' => 'contact@nebula.test',
                'state' => 1,
                'expire_time' => null,
                'disable_type' => null,
                'disable_reason' => null,
                'disabled_at' => null,
                'enabled_at' => $now,
                'auth_version' => 1,
                'remark' => '长期有效测试商户',
                'init_user_id' => 1,
                'created_uid' => 1,
                'created_by' => 'admin',
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ],
            [
                'id' => 2,
                'mch_no' => 'M10002',
                'mch_name' => '青禾零售有限公司',
                'mch_short_name' => '青禾零售',
                'type' => 1,
                'contact_name' => '林青',
                'contact_tel' => '13900010002',
                'contact_email' => 'contact@green.test',
                'state' => 1,
                'expire_time' => '2026-07-15 23:59:59',
                'disable_type' => null,
                'disable_reason' => null,
                'disabled_at' => null,
                'enabled_at' => $now,
                'auth_version' => 1,
                'remark' => '即将到期测试商户',
                'init_user_id' => 4,
                'created_uid' => 1,
                'created_by' => 'admin',
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ],
            [
                'id' => 3,
                'mch_no' => 'M10003',
                'mch_name' => '远山服务有限公司',
                'mch_short_name' => '远山服务',
                'type' => 1,
                'contact_name' => '周远',
                'contact_tel' => '13900010003',
                'contact_email' => 'contact@mountain.test',
                'state' => 0,
                'expire_time' => '2026-08-31 23:59:59',
                'disable_type' => 'manual',
                'disable_reason' => '测试禁用商户',
                'disabled_at' => $now,
                'enabled_at' => null,
                'auth_version' => 1,
                'remark' => '禁用状态测试商户',
                'init_user_id' => 7,
                'created_uid' => 1,
                'created_by' => 'admin',
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ],
        ])->save();

        $this->table('mch_user')->insert([
            $this->user(1, 'M10001', 'm10001_admin', '星云管理员', '13910010001', 'admin@nebula.test', 'U1000101', 1),
            $this->user(2, 'M10001', 'm10001_operator', '星云运营', '13910010002', 'operator@nebula.test', 'U1000102', 0),
            $this->user(3, 'M10001', 'm10001_viewer', '星云观察员', '13910010003', 'viewer@nebula.test', 'U1000103', 0),
            $this->user(4, 'M10002', 'm10002_admin', '青禾管理员', '13910020001', 'admin@green.test', 'U1000201', 1),
            $this->user(5, 'M10002', 'm10002_operator', '青禾运营', '13910020002', 'operator@green.test', 'U1000202', 0),
            $this->user(6, 'M10002', 'm10002_viewer', '青禾观察员', '13910020003', 'viewer@green.test', 'U1000203', 0),
            $this->user(7, 'M10003', 'm10003_admin', '远山管理员', '13910030001', 'admin@mountain.test', 'U1000301', 1, 1),
            $this->user(8, 'M10003', 'm10003_operator', '远山运营', '13910030002', 'operator@mountain.test', 'U1000302', 0, 1),
        ])->save();

        $authRows = [];
        foreach ([
            1 => 'm10001_admin',
            2 => 'm10001_operator',
            3 => 'm10001_viewer',
            4 => 'm10002_admin',
            5 => 'm10002_operator',
            6 => 'm10002_viewer',
            7 => 'm10003_admin',
            8 => 'm10003_operator',
        ] as $userId => $username) {
            $authRows[] = [
                'id' => $userId,
                'mch_user_id' => $userId,
                'identity_type' => 'password',
                'identifier' => $username,
                'credential' => $password,
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ];
        }
        $this->table('mch_user_auth')->insert($authRows)->save();

        $roles = [];
        $roleId = 1;
        foreach ([
            'M10001' => '星云',
            'M10002' => '青禾',
            'M10003' => '远山',
        ] as $mchNo => $prefix) {
            $roles[] = $this->role($roleId++, $mchNo, '商户管理员', 'mch_admin', "{$prefix}商户管理员");
            $roles[] = $this->role($roleId++, $mchNo, '运营人员', 'operator', "{$prefix}运营人员");
            $roles[] = $this->role($roleId++, $mchNo, '只读观察员', 'viewer', "{$prefix}只读观察员");
        }
        $this->table('mch_role')->insert($roles)->save();

        $this->table('mch_user_role')->insert([
            $this->userRole(1, 1, 1),
            $this->userRole(2, 2, 2),
            $this->userRole(3, 3, 3),
            $this->userRole(4, 4, 4),
            $this->userRole(5, 5, 5),
            $this->userRole(6, 6, 6),
            $this->userRole(7, 7, 7),
            $this->userRole(8, 8, 8),
        ])->save();

        $allMenuIds = $this->getAdapter()->fetchAll('SELECT id FROM mch_menu WHERE status = 1');
        $allMenuIds = array_map(static fn(array $row) => (int)$row['id'], $allMenuIds);
        $operatorMenuIds = [1, 2, 3, 40, 41, 42, 50, 58, 59, 62, 63, 70, 71, 72, 73, 74, 75, 80, 81, 82, 83, 84, 91, 92];
        $viewerMenuIds = [1, 2, 3, 40, 41, 42, 50, 58, 59, 62, 63, 70, 71, 72, 73, 74, 75, 80, 81, 82, 91];

        $roleMenus = [];
        $roleMenuId = 1;
        foreach ([1, 4, 7] as $adminRoleId) {
            foreach ($allMenuIds as $menuId) {
                $roleMenus[] = $this->roleMenu($roleMenuId++, $adminRoleId, $menuId);
            }
        }
        foreach ([2, 5, 8] as $operatorRoleId) {
            foreach ($operatorMenuIds as $menuId) {
                $roleMenus[] = $this->roleMenu($roleMenuId++, $operatorRoleId, $menuId);
            }
        }
        foreach ([3, 6, 9] as $viewerRoleId) {
            foreach ($viewerMenuIds as $menuId) {
                $roleMenus[] = $this->roleMenu($roleMenuId++, $viewerRoleId, $menuId);
            }
        }
        $this->table('mch_role_menu')->insert($roleMenus)->save();

        $this->table('mch_login_log')->insert([
            $this->loginLog(1, 'M10001', 'm10001_admin', 1, '登录成功', '2026-06-25 09:10:00'),
            $this->loginLog(2, 'M10001', 'm10001_operator', 1, '登录成功', '2026-06-25 09:35:00'),
            $this->loginLog(3, 'M10002', 'm10002_admin', 1, '登录成功', '2026-06-25 10:05:00'),
            $this->loginLog(4, 'M10002', 'm10002_viewer', 2, '账号或密码错误', '2026-06-25 10:12:00'),
            $this->loginLog(5, 'M10003', 'm10003_admin', 2, '测试禁用商户', '2026-06-25 10:30:00'),
        ])->save();

        $this->table('mch_oper_log')->insert([
            $this->operLog(1, 'M10001', 'm10001_admin', '商户用户列表', '/mch/mch/user/index', '2026-06-25 09:20:00'),
            $this->operLog(2, 'M10001', 'm10001_operator', '消息列表', '/mch/mch/message/index', '2026-06-25 09:45:00'),
            $this->operLog(3, 'M10002', 'm10002_admin', '商户角色列表', '/mch/mch/role/index', '2026-06-25 10:08:00'),
            $this->operLog(4, 'M10002', 'm10002_viewer', '工作台', '/mch/system/workbench', '2026-06-25 10:15:00'),
        ])->save();

        $this->table('mch_message')->insert([
            [
                'id' => 1,
                'mch_no' => '',
                'title' => '平台维护通知',
                'content' => '测试环境将在今晚进行例行维护。',
                'type' => 1,
                'level' => 2,
                'publish_time' => '2026-06-25 08:00:00',
                'expire_time' => null,
                'status' => 1,
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ],
            [
                'id' => 2,
                'mch_no' => 'M10002',
                'title' => '商户即将到期提醒',
                'content' => '青禾零售测试商户即将到期，请关注续期流程。',
                'type' => 2,
                'level' => 2,
                'publish_time' => '2026-06-25 08:30:00',
                'expire_time' => '2026-07-15 23:59:59',
                'status' => 1,
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ],
        ])->save();

        $this->table('mch_message_read')->insert([
            [
                'id' => 1,
                'message_id' => 1,
                'mch_no' => 'M10001',
                'mch_user_id' => 1,
                'read_time' => '2026-06-25 09:12:00',
                'create_time' => '2026-06-25 09:12:00',
                'update_time' => null,
                'delete_time' => null,
            ],
        ])->save();
    }

    private function user(
        int $id,
        string $mchNo,
        string $username,
        string $realname,
        string $phone,
        string $email,
        string $userNo,
        int $isAdmin,
        int $status = 1
    ): array {
        return [
            'id' => $id,
            'mch_no' => $mchNo,
            'username' => $username,
            'realname' => $realname,
            'phone' => $phone,
            'email' => $email,
            'avatar' => self::DEFAULT_AVATAR,
            'user_no' => $userNo,
            'is_admin' => $isAdmin,
            'status' => $status,
            'last_login_time' => null,
            'last_login_ip' => null,
            'remark' => '测试用户，密码 admin',
            'create_time' => '2026-01-01 00:00:00',
            'update_time' => '2026-01-01 00:00:00',
            'delete_time' => null,
        ];
    }

    private function role(int $id, string $mchNo, string $name, string $code, string $remark): array
    {
        return [
            'id' => $id,
            'mch_no' => $mchNo,
            'name' => $name,
            'code' => $code,
            'data_scope' => 1,
            'remark' => $remark,
            'sort' => 100,
            'status' => 1,
            'create_time' => '2026-01-01 00:00:00',
            'update_time' => '2026-01-01 00:00:00',
            'delete_time' => null,
        ];
    }

    private function userRole(int $id, int $userId, int $roleId): array
    {
        return [
            'id' => $id,
            'user_id' => $userId,
            'role_id' => $roleId,
            'create_time' => '2026-01-01 00:00:00',
            'update_time' => '2026-01-01 00:00:00',
        ];
    }

    private function roleMenu(int $id, int $roleId, int $menuId): array
    {
        return [
            'id' => $id,
            'role_id' => $roleId,
            'menu_id' => $menuId,
            'create_time' => '2026-01-01 00:00:00',
        ];
    }

    private function loginLog(int $id, string $mchNo, string $username, int $status, string $message, string $time): array
    {
        return [
            'id' => $id,
            'mch_no' => $mchNo,
            'username' => $username,
            'ip' => '127.0.0.1',
            'ip_location' => '本地测试',
            'os' => 'Windows',
            'browser' => 'Chrome',
            'status' => $status,
            'message' => $message,
            'login_time' => $time,
            'remark' => '测试登录日志',
            'create_time' => $time,
            'update_time' => null,
            'delete_time' => null,
        ];
    }

    private function operLog(int $id, string $mchNo, string $username, string $serviceName, string $router, string $time): array
    {
        return [
            'id' => $id,
            'mch_no' => $mchNo,
            'username' => $username,
            'app' => 'mch',
            'method' => 'GET',
            'router' => $router,
            'service_name' => $serviceName,
            'ip' => '127.0.0.1',
            'ip_location' => '本地测试',
            'request_data' => json_encode(['page' => 1, 'limit' => 10], JSON_UNESCAPED_UNICODE),
            'remark' => '测试操作日志',
            'create_time' => $time,
            'update_time' => null,
            'delete_time' => null,
        ];
    }
}
