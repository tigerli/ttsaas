<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_dict_type
 */
class SysDictTypeSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'name' => '上传模式', 'code' => 'upload_mode', 'status' => 1, 'remark' => '上传文件存储模式', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 2, 'name' => '数据状态', 'code' => 'data_status', 'status' => 1, 'remark' => '通用数据状态', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 3, 'name' => '性别', 'code' => 'gender', 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 4, 'name' => '菜单类型', 'code' => 'menu_type', 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 5, 'name' => '是否', 'code' => 'yes_or_no', 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 6, 'name' => '附件类型', 'code' => 'attachment_type', 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 7, 'name' => '商户类型', 'code' => 'mch_type', 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 8, 'name' => '工作台', 'code' => 'dashboard', 'status' => 1, 'remark' => '用户首页工作台类型', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 9, 'name' => '定时任务类型', 'code' => 'crontab_task_type', 'status' => 1, 'remark' => '定时任务类型', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 10, 'name' => '商户状态', 'code' => 'mch_status', 'status' => 1, 'remark' => '商户业务状态', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
            ];

        $this->table('sys_dict_type')->insert($data)->save();
    }
}
