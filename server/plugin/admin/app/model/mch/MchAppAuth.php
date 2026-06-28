<?php

namespace plugin\admin\app\model\mch;

use plugin\admin\basic\think\BaseModel;

/**
 * 商户应用授权表模型
 */
class MchAppAuth extends BaseModel
{
    protected $pk = 'id';

    protected $table = 'mch_app_auth';
}
