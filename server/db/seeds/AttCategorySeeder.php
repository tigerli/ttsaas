<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: att_category
 */
class AttCategorySeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'parent_id' => 0, 'level' => '0,', 'category_name' => '全部分类', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 2, 'parent_id' => 1, 'level' => '0,1,', 'category_name' => '图片分类', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 3, 'parent_id' => 1, 'level' => '0,1,', 'category_name' => '文件分类', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 4, 'parent_id' => 1, 'level' => '0,1,', 'category_name' => '系统图片', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 5, 'parent_id' => 1, 'level' => '0,1,', 'category_name' => '其他分类', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ]
            ];

        $this->table('att_category')->insert($data)->save();
    }
}
