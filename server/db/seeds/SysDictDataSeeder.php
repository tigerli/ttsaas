<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_dict_data
 */
class SysDictDataSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'type_id' => 1, 'label' => '本地存储', 'value' => 1, 'color' => '#5d87ff', 'code' => 'upload_mode', 'sort' => 10, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 2, 'type_id' => 1, 'label' => '阿里云OSS', 'value' => 2, 'color' => '#f9901f', 'code' => 'upload_mode', 'sort' => 20, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 3, 'type_id' => 1, 'label' => '七牛云', 'value' => 3, 'color' => '#00ced1', 'code' => 'upload_mode', 'sort' => 30, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 4, 'type_id' => 1, 'label' => '腾讯云COS', 'value' => 4, 'color' => '#1d84ff', 'code' => 'upload_mode', 'sort' => 40, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 5, 'type_id' => 2, 'label' => '正常', 'value' => 1, 'color' => '#13deb9', 'code' => 'data_status', 'sort' => 100, 'status' => 1, 'remark' => '1为正常', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 6, 'type_id' => 2, 'label' => '停用', 'value' => 0, 'color' => '#ff4d4f', 'code' => 'data_status', 'sort' => 90, 'status' => 1, 'remark' => '0为停用', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 7, 'type_id' => 3, 'label' => '男', 'value' => 1, 'color' => '#5d87ff', 'code' => 'gender', 'sort' => 0, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 8, 'type_id' => 3, 'label' => '女', 'value' => 2, 'color' => '#ff4500', 'code' => 'gender', 'sort' => 0, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 9, 'type_id' => 3, 'label' => '未知', 'value' => 3, 'color' => '#b48df3', 'code' => 'gender', 'sort' => 0, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 10, 'type_id' => 4, 'label' => '目录', 'value' => 1, 'color' => '#909399', 'code' => 'menu_type', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 11, 'type_id' => 4, 'label' => '菜单', 'value' => 2, 'color' => '#1e90ff', 'code' => 'menu_type', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 12, 'type_id' => 4, 'label' => '按钮', 'value' => 3, 'color' => '#ff4500', 'code' => 'menu_type', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 13, 'type_id' => 4, 'label' => '外链', 'value' => 4, 'color' => '#00ced1', 'code' => 'menu_type', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 14, 'type_id' => 5, 'label' => '是', 'value' => 1, 'color' => '#60c041', 'code' => 'yes_or_no', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 15, 'type_id' => 5, 'label' => '否', 'value' => 2, 'color' => '#ff4500', 'code' => 'yes_or_no', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 16, 'type_id' => 6, 'label' => '图片', 'value' => 'image', 'color' => '#60c041', 'code' => 'attachment_type', 'sort' => 10, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 17, 'type_id' => 6, 'label' => '文档', 'value' => 'text', 'color' => '#1d84ff', 'code' => 'attachment_type', 'sort' => 20, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 18, 'type_id' => 6, 'label' => '视频', 'value' => 'video', 'color' => '#ff4500', 'code' => 'attachment_type', 'sort' => 30, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 19, 'type_id' => 7, 'label' => '普通商户', 'value' => 1, 'color' => '#5d87ff', 'code' => 'mch_type', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 20, 'type_id' => 8, 'label' => '统计工作台', 'value' => 'statistics', 'color' => '#5d87ff', 'code' => 'dashboard', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 21, 'type_id' => 8, 'label' => '工作台', 'value' => 'work', 'color' => '#13deb9', 'code' => 'dashboard', 'sort' => 90, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 22, 'type_id' => 1, 'label' => 'S3兼容存储', 'value' => 5, 'color' => '#6b7280', 'code' => 'upload_mode', 'sort' => 50, 'status' => 1, 'remark' => 'S3、MinIO 等兼容存储', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 23, 'type_id' => 9, 'label' => 'URL任务GET', 'value' => 1, 'color' => '#5d87ff', 'code' => 'crontab_task_type', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 24, 'type_id' => 9, 'label' => 'URL任务POST', 'value' => 2, 'color' => '#00ced1', 'code' => 'crontab_task_type', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 25, 'type_id' => 9, 'label' => '类任务', 'value' => 3, 'color' => '#ff8c00', 'code' => 'crontab_task_type', 'sort' => 100, 'status' => 1, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 26, 'type_id' => 10, 'label' => '正常', 'value' => 'normal', 'color' => '#13deb9', 'code' => 'mch_status', 'sort' => 100, 'status' => 1, 'remark' => '允许商户正常登录和使用', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 27, 'type_id' => 10, 'label' => '禁用', 'value' => 'disabled', 'color' => '#ff4d4f', 'code' => 'mch_status', 'sort' => 90, 'status' => 1, 'remark' => '手动停用商户', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 28, 'type_id' => 10, 'label' => '到期', 'value' => 'expired', 'color' => '#ff8c00', 'code' => 'mch_status', 'sort' => 80, 'status' => 1, 'remark' => '商户已到期停用', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 29, 'type_id' => 10, 'label' => '欠费停用', 'value' => 'arrears', 'color' => '#fa896b', 'code' => 'mch_status', 'sort' => 70, 'status' => 1, 'remark' => '欠费原因停用商户', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
            ];

        $this->table('sys_dict_data')->insert($data)->save();
    }
}
