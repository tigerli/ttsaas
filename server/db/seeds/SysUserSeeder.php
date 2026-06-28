<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_user
 */
class SysUserSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'username' => 'admin', 'password' => '$2y$10$sM3punLsfw7naRKwKMZgzu4RLBc0g..sv5.RHrUoVqgFn4U3VdgdG', 'realname' => '管理员', 'gender' => 2, 'avatar' => 'http://127.0.0.1:8787/storage/default/avatar-default.png', 'email' => 'admin@example.com', 'phone' => 15888888888, 'signed' => 'SaaS 模板管理员账号', 'dashboard' => 'statistics', 'dept_id' => 1, 'is_super' => 1, 'status' => 1, 'remark' => null, 'login_time' => '2026-05-13 15:37:29', 'login_ip' => '127.0.0.1', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-05-13 15:37:30', 'delete_time' => null
                ],
                [
                    'id' => 2, 'username' => 'manager', 'password' => '$2y$10$sM3punLsfw7naRKwKMZgzu4RLBc0g..sv5.RHrUoVqgFn4U3VdgdG', 'realname' => '平台管理员', 'gender' => 1, 'avatar' => 'http://127.0.0.1:8787/storage/default/avatar-default.png', 'email' => 'manager@example.com', 'phone' => 15888888888, 'signed' => '负责平台日常管理', 'dashboard' => 'work', 'dept_id' => 1, 'is_super' => 0, 'status' => 1, 'remark' => null, 'login_time' => null, 'login_ip' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 3, 'username' => 'operator', 'password' => '$2y$10$sM3punLsfw7naRKwKMZgzu4RLBc0g..sv5.RHrUoVqgFn4U3VdgdG', 'realname' => '运营人员', 'gender' => null, 'avatar' => 'http://127.0.0.1:8787/storage/default/avatar-default.png', 'email' => 'operator@example.com', 'phone' => 15888888888, 'signed' => '负责商户运营和消息处理', 'dashboard' => 'work', 'dept_id' => 11, 'is_super' => 0, 'status' => 1, 'remark' => null, 'login_time' => null, 'login_ip' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 4, 'username' => 'viewer', 'password' => '$2y$10$sM3punLsfw7naRKwKMZgzu4RLBc0g..sv5.RHrUoVqgFn4U3VdgdG', 'realname' => '只读观察员', 'gender' => null, 'avatar' => 'http://127.0.0.1:8787/storage/default/avatar-default.png', 'email' => 'viewer@example.com', 'phone' => 15888888888, 'signed' => '查看平台基础数据', 'dashboard' => 'work', 'dept_id' => 10, 'is_super' => 0, 'status' => 1, 'remark' => null, 'login_time' => null, 'login_ip' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ]
            ];

        $this->table('sys_user')->insert($data)->save();
    }
}
