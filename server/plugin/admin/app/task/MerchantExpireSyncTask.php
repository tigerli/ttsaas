<?php

namespace plugin\admin\app\task;

use support\think\Db;

/**
 * 商户到期状态同步任务
 */
class MerchantExpireSyncTask
{
    public function run(?string $parameter = null): string
    {
        $now = date('Y-m-d H:i:s');

        $expiredCount = Db::name('mch_info')
            ->whereNull('delete_time')
            ->where('state', 1)
            ->whereNotNull('expire_time')
            ->where('expire_time', '<=', $now)
            ->update([
                'state' => 0,
                'disable_type' => 'expired',
                'disable_reason' => '商户已到期，请联系管理员',
                'disabled_at' => $now,
                'update_time' => $now,
            ]);

        $recoveredCount = Db::name('mch_info')
            ->whereNull('delete_time')
            ->where('state', 0)
            ->where('disable_type', 'expired')
            ->where(function ($query) use ($now) {
                $query->whereNull('expire_time')->whereOr('expire_time', '>', $now);
            })
            ->update([
                'state' => 1,
                'disable_type' => null,
                'disable_reason' => null,
                'enabled_at' => $now,
                'update_time' => $now,
            ]);

        return json_encode([
            'message' => '商户到期状态同步完成',
            'expired_count' => $expiredCount,
            'recovered_count' => $recoveredCount,
        ], JSON_UNESCAPED_UNICODE);
    }
}
