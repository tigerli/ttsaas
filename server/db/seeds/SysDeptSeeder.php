<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_dept
 */
class SysDeptSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'parent_id' => 0, 'name' => '总部', 'code' => 'HQ', 'leader_id' => 1, 'level' => 0, 'sort' => 100, 'status' => 1, 'remark' => '平台管理组织根节点', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 10, 'parent_id' => 1, 'name' => '产品技术部', 'code' => 'PRODUCT_TECH', 'leader_id' => null, 'level' => '0,1,', 'sort' => 90, 'status' => 1, 'remark' => '负责产品、技术和系统配置', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 11, 'parent_id' => 1, 'name' => '运营支持部', 'code' => 'OPERATIONS', 'leader_id' => null, 'level' => '0,1,', 'sort' => 80, 'status' => 1, 'remark' => '负责商户运营、内容和客户支持', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ]
            ];

        $this->table('sys_dept')->insert($data)->save();
    }
}
