<?php

namespace plugin\admin\app\task;

use support\think\Db;

/**
 * 商户应用授权到期同步任务
 */
class MchAppAuthExpireSyncTask
{
    public function run(?string $parameter = null): string
    {
        $now = date('Y-m-d H:i:s');

        $expiredMchNos = Db::name('mch_app_auth')
            ->whereNull('delete_time')
            ->where('status', 1)
            ->whereNotNull('expire_time')
            ->where('expire_time', '<=', $now)
            ->distinct(true)
            ->column('mch_no');

        $expiredCount = Db::name('mch_app_auth')
            ->whereNull('delete_time')
            ->where('status', 1)
            ->whereNotNull('expire_time')
            ->where('expire_time', '<=', $now)
            ->update([
                'status' => 2,
                'update_time' => $now,
            ]);

        $recoveredMchNos = Db::name('mch_app_auth')
            ->whereNull('delete_time')
            ->where('status', 2)
            ->where(function ($query) use ($now) {
                $query->whereNull('expire_time')->whereOr('expire_time', '>', $now);
            })
            ->distinct(true)
            ->column('mch_no');

        $recoveredCount = Db::name('mch_app_auth')
            ->whereNull('delete_time')
            ->where('status', 2)
            ->where(function ($query) use ($now) {
                $query->whereNull('expire_time')->whereOr('expire_time', '>', $now);
            })
            ->update([
                'status' => 1,
                'update_time' => $now,
            ]);

        $affectedMchNos = array_values(array_unique(array_filter(array_merge($expiredMchNos, $recoveredMchNos))));
        if (!empty($affectedMchNos)) {
            Db::name('mch_info')
                ->whereNull('delete_time')
                ->whereIn('mch_no', $affectedMchNos)
                ->update([
                    'auth_version' => Db::raw('auth_version + 1'),
                    'update_time' => $now,
                ]);
        }

        return json_encode([
            'message' => '商户应用授权到期同步完成',
            'expired_count' => $expiredCount,
            'recovered_count' => $recoveredCount,
            'affected_merchant_count' => count($affectedMchNos),
        ], JSON_UNESCAPED_UNICODE);
    }
}
