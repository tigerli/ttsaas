<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_role
 */
class SysRoleSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'name' => '超级管理员', 'code' => 'super_admin', 'level' => 100, 'data_scope' => 1, 'remark' => '系统维护者，拥有所有权限', 'sort' => 100, 'status' => 1, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 2, 'name' => '平台管理员', 'code' => 'platform_admin', 'level' => 80, 'data_scope' => 1, 'remark' => '负责平台日常管理和租户维护', 'sort' => 90, 'status' => 1, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 3, 'name' => '运营人员', 'code' => 'operator', 'level' => 50, 'data_scope' => 2, 'remark' => '负责商户运营、消息和附件等日常操作', 'sort' => 80, 'status' => 1, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 4, 'name' => '只读观察员', 'code' => 'viewer', 'level' => 20, 'data_scope' => 2, 'remark' => '仅查看基础数据和日志', 'sort' => 70, 'status' => 1, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ]
            ];

        $this->table('sys_role')->insert($data)->save();
    }
}
