<?php
namespace plugin\admin\app\logic\mch;

use plugin\admin\basic\think\BaseLogic;

/**
 * 首页统计逻辑层
 */
class MainChartLogic extends BaseLogic
{
    /**
     * 统计数字面板
     * @return array
     */
    public function getNumCount(): array
    {
        return [
            'mch_count' => 0,
            'user_count' => 0,
            'role_count' => 0,
            'notify_record_count' => 0,
        ];
    }
}
