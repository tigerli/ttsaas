<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_role_dept
 */
class SysRoleDeptSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'id' => 1, 'role_id' => 2, 'dept_id' => 1, 'create_time' => '2026-01-01 00:00:00'
            ],
            [
                'id' => 2, 'role_id' => 2, 'dept_id' => 10, 'create_time' => '2026-01-01 00:00:00'
            ],
            [
                'id' => 3, 'role_id' => 2, 'dept_id' => 11, 'create_time' => '2026-01-01 00:00:00'
            ],
            [
                'id' => 4, 'role_id' => 3, 'dept_id' => 11, 'create_time' => '2026-01-01 00:00:00'
            ],
            [
                'id' => 5, 'role_id' => 4, 'dept_id' => 10, 'create_time' => '2026-01-01 00:00:00'
            ],
        ];

        $this->table('sys_role_dept')->insert($data)->save();
    }
}
