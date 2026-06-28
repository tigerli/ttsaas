<?php

namespace plugin\mch\app\model\sys;

use plugin\mch\basic\think\BaseModel;

/**
 * 登录日志模型
 *
 * mch_login_log 商户登录日志表
 *
 * @property  $id 主键
 * @property  $mch_no 商户号
 * @property  $username 用户名
 * @property  $ip 登录IP地址
 * @property  $ip_location IP所属地
 * @property  $os 操作系统
 * @property  $browser 浏览器
 * @property  $status 登录状态
 * @property  $message 提示消息
 * @property  $login_time 登录时间
 * @property  $remark 备注
 * @property  $create_time 创建时间
 * @property  $update_time 更新时间
 */
class SysLoginLog extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    // 使用商户独立的登录日志表
    protected $table = 'mch_login_log';

    // 启用商户数据隔离
    protected $merchantScope = true;
    protected $mchField = 'mch_no';

    /**
     * 时间范围搜索
     */
    public function searchLoginTimeAttr($query, $value)
    {
        $query->whereTime('login_time', 'between', $value);
    }
}
