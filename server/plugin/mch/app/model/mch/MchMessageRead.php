<?php

namespace plugin\mch\app\model\mch;

use plugin\mch\basic\think\BaseModel;

/**
 * 商户消息已读表模型
 *
 * mch_message_read 商户消息已读表
 *
 * @property  $id 主键ID
 * @property  $message_id 消息ID
 * @property  $mch_no 商户号
 * @property  $mch_user_id 商户用户ID
 * @property  $read_time 阅读时间
 */
class MchMessageRead extends BaseModel
{
    protected $pk = 'id';

    protected $table = 'mch_message_read';

    protected $merchantScope = true;
    protected $mchField = 'mch_no';

    public function user()
    {
        return $this->belongsTo(MchUser::class, 'mch_user_id', 'id');
    }
}
