<?php

namespace plugin\admin\app\model\msg;

use plugin\admin\basic\think\BaseModel;
use plugin\admin\app\model\mch\MchInfo;

/**
 * 商户消息表模型
 *
 * mch_message 商户消息表
 *
 * @property  $id 
 * @property  $mch_no 商户号
 * @property  $title 消息标题
 * @property  $content 消息内容
 * @property  $type 消息类型
 * @property  $level 消息级别
 * @property  $publish_time 发布时间
 * @property  $expire_time 过期时间
 * @property  $status 状态
 * @property  $create_time 创建时间
 * @property  $update_time 修改时间
 */
class MchMessage extends BaseModel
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
    protected $table = 'mch_message';

    /**
     * 关联商户
     */
    public function mch()
    {
        return $this->hasMany(MchInfo::class, 'mch_no', 'mch_no');
    }
}
