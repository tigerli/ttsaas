<?php

namespace plugin\admin\app\model\sys;

use think\model\Pivot;

/**
 * 用户岗位关联模型
 *
 * sys_user_post 用户与岗位关联表
 *
 * @property  $id 主键
 * @property  $user_id 用户主键
 * @property  $post_id 岗位主键
 */
class SysUserPost extends Pivot
{
    protected $pk = 'id';

    protected $table = 'sys_user_post';
}
