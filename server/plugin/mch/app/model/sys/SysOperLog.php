<?php

namespace plugin\mch\app\model\sys;

use plugin\mch\basic\think\BaseModel;

/**
 * 操作日志模型
 *
 * mch_oper_log 商户操作日志表
 *
 * @property  $id 主键
 * @property  $mch_no 商户号
 * @property  $username 用户名
 * @property  $app 应用名称
 * @property  $method 请求方式
 * @property  $router 请求路由
 * @property  $service_name 业务名称
 * @property  $ip 请求IP地址
 * @property  $ip_location IP所属地
 * @property  $request_data 请求数据
 * @property  $remark 备注
 * @property  $create_time 创建时间
 * @property  $update_time 更新时间
 */
class SysOperLog extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    // 使用商户独立的操作日志表
    protected $table = 'mch_oper_log';

    // 启用商户数据隔离
    protected $merchantScope = true;
    protected $mchField = 'mch_no';
}
