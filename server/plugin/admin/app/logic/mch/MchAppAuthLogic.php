<?php

namespace plugin\admin\app\logic\mch;

use plugin\admin\exception\ApiException;
use support\think\Db;

/**
 * 商户应用授权逻辑层
 */
class MchAppAuthLogic
{
    public function listByMerchantId(int $merchantId): array
    {
        $merchant = Db::table('mch_info')->where('id', $merchantId)->whereNull('delete_time')->find();
        if (!$merchant) {
            throw new ApiException('商户不存在');
        }

        $apps = Db::table('sys_app')
            ->whereNull('delete_time')
            ->order('sort', 'desc')
            ->order('id', 'asc')
            ->select()
            ->toArray();

        $authRows = Db::table('mch_app_auth')
            ->where('mch_no', $merchant['mch_no'])
            ->whereNull('delete_time')
            ->select()
            ->toArray();
        $authMap = [];
        foreach ($authRows as $row) {
            $authMap[(int)$row['app_id']] = $row;
        }

        foreach ($apps as &$app) {
            $auth = $authMap[(int)$app['id']] ?? null;
            $app['auth_id'] = $auth['id'] ?? null;
            $app['auth_status'] = $auth['status'] ?? 0;
            $app['start_time'] = $auth['start_time'] ?? null;
            $app['expire_time'] = $auth['expire_time'] ?? null;
            $app['auth_remark'] = $auth['remark'] ?? null;
            $app['is_authorized'] = $auth && (int)$auth['status'] === 1 ? 1 : 0;
        }

        return [
            'merchant' => $merchant,
            'apps' => $apps,
        ];
    }

    public function saveAuth(int $merchantId, array $items): bool
    {
        $merchant = Db::table('mch_info')->where('id', $merchantId)->whereNull('delete_time')->find();
        if (!$merchant) {
            throw new ApiException('商户不存在');
        }

        return Db::transaction(function () use ($merchant, $items) {
            $now = date('Y-m-d H:i:s');
            foreach ($items as $item) {
                $appId = (int)($item['app_id'] ?? 0);
                if ($appId <= 0) {
                    continue;
                }

                $status = (int)($item['status'] ?? 0);
                $data = [
                    'mch_no' => $merchant['mch_no'],
                    'app_id' => $appId,
                    'status' => $status,
                    'start_time' => $item['start_time'] ?? $now,
                    'expire_time' => $item['expire_time'] ?? null,
                    'remark' => $item['remark'] ?? null,
                    'update_time' => $now,
                    'delete_time' => null,
                ];

                $exists = Db::table('mch_app_auth')
                    ->where('mch_no', $merchant['mch_no'])
                    ->where('app_id', $appId)
                    ->find();
                if ($exists) {
                    Db::table('mch_app_auth')->where('id', $exists['id'])->update($data);
                } else {
                    $data['create_time'] = $now;
                    Db::table('mch_app_auth')->insert($data);
                }
            }

            Db::table('mch_info')
                ->where('mch_no', $merchant['mch_no'])
                ->update(['auth_version' => Db::raw('auth_version + 1')]);
            return true;
        });
    }
}
