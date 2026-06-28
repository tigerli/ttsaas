<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_post
 */
class SysPostSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'name' => '平台管理员', 'code' => 'platform_admin', 'sort' => 100, 'status' => 1, 'remark' => '平台管理岗位', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 2, 'name' => '运营专员', 'code' => 'operator', 'sort' => 90, 'status' => 1, 'remark' => '商户运营岗位', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 3, 'name' => '观察员', 'code' => 'viewer', 'sort' => 80, 'status' => 1, 'remark' => '只读查看岗位', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ]
            ];

        $this->table('sys_post')->insert($data)->save();
    }
}
