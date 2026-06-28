<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_user_role
 */
class SysUserRoleSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'user_id' => 1, 'role_id' => 1
                ],
                [
                    'id' => 2, 'user_id' => 2, 'role_id' => 2
                ],
                [
                    'id' => 3, 'user_id' => 3, 'role_id' => 3
                ],
                [
                    'id' => 4, 'user_id' => 4, 'role_id' => 4
                ]
            ];

        $this->table('sys_user_role')->insert($data)->save();
    }
}
