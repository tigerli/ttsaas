<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: sys_config
 */
class SysConfigSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [

                [
                    'id' => 1, 'group_id' => 1, 'key' => 'site_name', 'value' => 'SaaS Template', 'name' => '网站名称', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 100, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 2, 'group_id' => 1, 'key' => 'site_desc', 'value' => '基于vue3 + webman 的极速开发框架', 'name' => '网站描述', 'input_type' => 'textarea', 'config_select_data' => null, 'sort' => 90, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 3, 'group_id' => 1, 'key' => 'site_keywords', 'value' => '后台管理系统', 'name' => '网站关键字', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 80, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 4, 'group_id' => 1, 'key' => 'site_copyright', 'value' => 'Copyright 2026 SaaS Template', 'name' => '版权信息', 'input_type' => 'textarea', 'config_select_data' => null, 'sort' => 70, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 5, 'group_id' => 1, 'key' => 'site_record_number', 'value' => null, 'name' => '网站备案号', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 60, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 6, 'group_id' => 2, 'key' => 'upload_mode', 'value' => 1, 'name' => '上传模式', 'input_type' => 'select', 'config_select_data' => '[{"label":"本地上传","value":"1"},{"label":"阿里云OSS","value":"2"},{"label":"七牛云","value":"3"},{"label":"腾讯云COS","value":"4"},{"label":"亚马逊S3","value":"5"}]', 'sort' => 100, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 7, 'group_id' => 2, 'key' => 'upload_allow_image', 'value' => 'jpg,jpeg,png,gif,svg,bmp', 'name' => '图片类型', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 90, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 8, 'group_id' => 2, 'key' => 'upload_allow_file', 'value' => 'txt,doc,docx,xls,xlsx,ppt,pptx,rar,zip,7z,gz,pdf,wps,md,jpg,png,jpeg,mp4,pem,crt', 'name' => '文件类型', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 80, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 9, 'group_id' => 2, 'key' => 'upload_size', 'value' => 52428800, 'name' => '上传大小', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 70, 'remark' => '单位Byte,1MB=1024*1024Byte', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 10, 'group_id' => 2, 'key' => 'local_domain', 'value' => 'http://127.0.0.1:8787', 'name' => '本地存储域名', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 60, 'remark' => 'http://127.0.0.1:8787', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 11, 'group_id' => 2, 'key' => 'local_root', 'value' => 'public/storage/', 'name' => '本地存储路径', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 50, 'remark' => '本地存储文件路径', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 12, 'group_id' => 2, 'key' => 'local_uri', 'value' => '/storage/', 'name' => '本地访问路径', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 40, 'remark' => '访问是通过domain + uri', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 13, 'group_id' => 3, 'key' => 'host', 'value' => 'smtp.qq.com', 'name' => 'SMTP服务器', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 100, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 14, 'group_id' => 3, 'key' => 'port', 'value' => 465, 'name' => 'SMTP端口', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 100, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 15, 'group_id' => 3, 'key' => 'username', 'value' => null, 'name' => 'SMTP用户名', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 100, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 16, 'group_id' => 3, 'key' => 'password', 'value' => null, 'name' => 'SMTP密码', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 100, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 17, 'group_id' => 3, 'key' => 'smtp_secure', 'value' => 'ssl', 'name' => 'SMTP验证方式', 'input_type' => 'radio', 'config_select_data' => '{"label":"ssl","value":"ssl"},{"label":"tsl","value":"tsl"}', 'sort' => 100, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 18, 'group_id' => 3, 'key' => 'from', 'value' => null, 'name' => '默认发件人', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 100, 'remark' => '默认发件的邮箱地址', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 19, 'group_id' => 3, 'key' => 'from_name', 'value' => 'SaaS Template', 'name' => '默认发件名称', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 100, 'remark' => null, 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 20, 'group_id' => 2, 'key' => 'qiniu_accessKey', 'value' => '', 'name' => '七牛key', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '七牛云存储secretId', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 21, 'group_id' => 2, 'key' => 'qiniu_secretKey', 'value' => '', 'name' => '七牛secret', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '七牛云存储secretKey', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 22, 'group_id' => 2, 'key' => 'qiniu_bucket', 'value' => '', 'name' => '七牛bucket', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '七牛云存储bucket', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 23, 'group_id' => 2, 'key' => 'qiniu_dirname', 'value' => '', 'name' => '七牛dirname', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '七牛云存储dirname', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 24, 'group_id' => 2, 'key' => 'qiniu_domain', 'value' => '', 'name' => '七牛domain', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '七牛云存储domain', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 25, 'group_id' => 2, 'key' => 'cos_secretId', 'value' => '', 'name' => '腾讯Id', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '腾讯云存储secretId', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 26, 'group_id' => 2, 'key' => 'cos_secretKey', 'value' => '', 'name' => '腾讯key', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '腾讯云secretKey', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 27, 'group_id' => 2, 'key' => 'cos_bucket', 'value' => '', 'name' => '腾讯bucket', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '腾讯云存储bucket', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 28, 'group_id' => 2, 'key' => 'cos_dirname', 'value' => '', 'name' => '腾讯dirname', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '腾讯云存储dirname', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 29, 'group_id' => 2, 'key' => 'cos_domain', 'value' => '', 'name' => '腾讯domain', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '腾讯云存储domain', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 30, 'group_id' => 2, 'key' => 'cos_region', 'value' => '', 'name' => '腾讯region', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '腾讯云存储region', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 31, 'group_id' => 2, 'key' => 'oss_accessKeyId', 'value' => '', 'name' => '阿里Id', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '阿里云存储accessKeyId', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 32, 'group_id' => 2, 'key' => 'oss_accessKeySecret', 'value' => '', 'name' => '阿里Secret', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '阿里云存储accessKeySecret', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 33, 'group_id' => 2, 'key' => 'oss_bucket', 'value' => '', 'name' => '阿里bucket', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '阿里云存储bucket', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 34, 'group_id' => 2, 'key' => 'oss_dirname', 'value' => '', 'name' => '阿里dirname', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '阿里云存储dirname', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 35, 'group_id' => 2, 'key' => 'oss_domain', 'value' => '', 'name' => '阿里domain', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '阿里云存储domain', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 36, 'group_id' => 2, 'key' => 'oss_endpoint', 'value' => '', 'name' => '阿里endpoint', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 0, 'remark' => '阿里云存储endpoint', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 37, 'group_id' => 2, 'key' => 's3_key', 'value' => '', 'name' => 'key', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 38, 'group_id' => 2, 'key' => 's3_secret', 'value' => '', 'name' => 'secret', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 39, 'group_id' => 2, 'key' => 's3_bucket', 'value' => '', 'name' => 'bucket', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 40, 'group_id' => 2, 'key' => 's3_dirname', 'value' => '', 'name' => 'dirname', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 41, 'group_id' => 2, 'key' => 's3_domain', 'value' => '', 'name' => 'domain', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 42, 'group_id' => 2, 'key' => 's3_region', 'value' => '', 'name' => 'region', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 43, 'group_id' => 2, 'key' => 's3_version', 'value' => '', 'name' => 'version', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 44, 'group_id' => 2, 'key' => 's3_use_path_style_endpoint', 'value' => '', 'name' => 'path_style_endpoint', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 45, 'group_id' => 2, 'key' => 's3_endpoint', 'value' => '', 'name' => 'endpoint', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 46, 'group_id' => 2, 'key' => 's3_acl', 'value' => '', 'name' => 'acl', 'input_type' => 'input', 'config_select_data' => '', 'sort' => 0, 'remark' => '', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 47, 'group_id' => 4, 'key' => 'maintenance_enable', 'value' => '0', 'name' => '维护模式', 'input_type' => 'select', 'config_select_data' => '[{"label":"关闭","value":"0"},{"label":"开启","value":"1"}]', 'sort' => 100, 'remark' => '开启后商户平台接口统一返回维护提示，不影响后台管理', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 48, 'group_id' => 4, 'key' => 'maintenance_message', 'value' => '系统维护中，请稍后再试', 'name' => '维护提示', 'input_type' => 'textarea', 'config_select_data' => null, 'sort' => 90, 'remark' => '商户平台维护模式开启后的接口提示文案', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ],
                [
                    'id' => 49, 'group_id' => 4, 'key' => 'maintenance_contact', 'value' => '', 'name' => '联系说明', 'input_type' => 'input', 'config_select_data' => null, 'sort' => 80, 'remark' => '可填写客服电话、微信或其他维护联系信息', 'created_by' => 1, 'updated_by' => 1, 'create_time' => '2026-01-01 00:00:00', 'update_time' => '2026-01-01 00:00:00', 'delete_time' => null
                ]
            ];

        $this->table('sys_config')->insert($data)->save();
    }
}
