<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 商户信息表模型
 *
 * mch_info 商户信息表
 *
 * @property  $id 
 * @property  $mch_no 商户号
 * @property  $mch_name 商户名称
 * @property  $mch_short_name 商户简称
 * @property  $type 类型: 1-普通商户
 * @property  $contact_name 联系人姓名
 * @property  $contact_tel 联系人手机号
 * @property  $contact_email 联系人邮箱
 * @property  $state 商户状态: 0-停用, 1-正常
 * @property  $expire_time 到期时间
 * @property  $disable_type 禁用类型
 * @property  $disable_reason 禁用原因
 * @property  $disabled_at 禁用时间
 * @property  $enabled_at 恢复启用时间
 * @property  $remark 商户备注
 * @property  $init_user_id 初始用户ID（创建商户时，允许商户登录的用户）
 * @property  $created_uid 创建者用户ID
 * @property  $created_by 创建者姓名
 * @property  $create_time 创建时间
 * @property  $update_time 修改时间
 */
class MchInfo extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    /**
     * 数据库表名称
     * @var string
     */
    protected $table = 'mch_info';

    /**
     * 商户名称 搜索
     */
    public function searchMchNameAttr($query, $value)
    {
        $query->where('mch_name', 'like', '%' . $value . '%');
    }

    /**
     * 商户简称 搜索
     */
    public function searchMchShortNameAttr($query, $value)
    {
        $query->where('mch_short_name', 'like', '%' . $value . '%');
    }

    /**
     * 联系人姓名 搜索
     */
    public function searchContactNameAttr($query, $value)
    {
        $query->where('contact_name', 'like', '%' . $value . '%');
    }

    /**
     * 商户业务状态 搜索
     */
    public function searchMchStatusAttr($query, $value)
    {
        $now = date('Y-m-d H:i:s');
        match ($value) {
            'normal' => $query->where('state', 1)->where(function ($query) use ($now) {
                $query->whereNull('expire_time')->whereOr('expire_time', '>', $now);
            }),
            'expired' => $query->where(function ($query) use ($now) {
                $query->where('disable_type', 'expired')->whereOr(function ($query) use ($now) {
                    $query->where('state', 1)->whereNotNull('expire_time')->where('expire_time', '<=', $now);
                });
            }),
            'arrears' => $query->where('state', 0)->where('disable_type', 'arrears'),
            'disabled' => $query->where('state', 0)->where(function ($query) {
                $query->whereNull('disable_type')->whereOr('disable_type', 'manual')->whereOr('disable_type', '');
            }),
            default => null,
        };
    }
}
