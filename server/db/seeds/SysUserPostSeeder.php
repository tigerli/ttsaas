<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_user_post
 */
class SysUserPostSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'id' => 1, 'user_id' => 2, 'post_id' => 1, 'create_time' => '2026-01-01 00:00:00'
            ],
            [
                'id' => 2, 'user_id' => 3, 'post_id' => 2, 'create_time' => '2026-01-01 00:00:00'
            ],
            [
                'id' => 3, 'user_id' => 4, 'post_id' => 3, 'create_time' => '2026-01-01 00:00:00'
            ],
        ];

        $this->table('sys_user_post')->insert($data)->save();
    }
}
