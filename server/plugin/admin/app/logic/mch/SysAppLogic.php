<?php

namespace plugin\admin\app\logic\mch;

use plugin\admin\app\model\mch\SysApp;
use plugin\admin\basic\think\BaseLogic;
use plugin\admin\exception\ApiException;
use support\think\Db;

/**
 * 平台应用逻辑层
 */
class SysAppLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new SysApp();
        $this->orderField = 'sort';
        $this->orderType = 'desc';
    }

    public function add(array $data): mixed
    {
        $this->assertUniqueCode((string)($data['app_code'] ?? ''));
        return parent::add($this->normalize($data));
    }

    public function edit($id, array $data): mixed
    {
        $app = SysApp::find($id);
        if (!$app) {
            throw new ApiException('应用不存在');
        }
        $appCode = (string)($data['app_code'] ?? $app->app_code);
        $this->assertUniqueCode($appCode, (int)$id);

        return parent::edit($id, $this->normalize($data));
    }

    public function destroy($ids): bool
    {
        $ids = is_array($ids) ? $ids : explode(',', (string)$ids);
        $authCount = Db::table('mch_app_auth')->whereIn('app_id', $ids)->whereNull('delete_time')->count();
        if ($authCount > 0) {
            throw new ApiException('应用已有商户授权，请先取消授权或禁用应用');
        }

        return parent::destroy($ids);
    }

    public function getMenuIds(int $appId): array
    {
        return array_map('intval', Db::table('sys_app_mch_menu')->where('app_id', $appId)->column('mch_menu_id'));
    }

    public function bindMenus(int $appId, array $menuIds): bool
    {
        $app = SysApp::find($appId);
        if (!$app) {
            throw new ApiException('应用不存在');
        }

        $menuIds = array_values(array_unique(array_filter(array_map('intval', $menuIds))));

        return Db::transaction(function () use ($appId, $menuIds) {
            Db::table('sys_app_mch_menu')->where('app_id', $appId)->delete();
            if (!empty($menuIds)) {
                $rows = [];
                $now = date('Y-m-d H:i:s');
                foreach ($menuIds as $menuId) {
                    $rows[] = [
                        'app_id' => $appId,
                        'mch_menu_id' => $menuId,
                        'create_time' => $now,
                    ];
                }
                Db::table('sys_app_mch_menu')->insertAll($rows);
            }

            $this->refreshAuthorizedMerchantVersion($appId);
            return true;
        });
    }

    private function normalize(array $data): array
    {
        return [
            'app_code' => trim((string)($data['app_code'] ?? '')),
            'app_name' => trim((string)($data['app_name'] ?? '')),
            'icon' => $data['icon'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => (int)($data['status'] ?? 1),
            'sort' => (int)($data['sort'] ?? 0),
        ];
    }

    private function assertUniqueCode(string $appCode, int $ignoreId = 0): void
    {
        if ($appCode === '') {
            throw new ApiException('应用编码不能为空');
        }

        $query = SysApp::where('app_code', $appCode);
        if ($ignoreId > 0) {
            $query->where('id', '<>', $ignoreId);
        }
        if ($query->find()) {
            throw new ApiException('应用编码已存在');
        }
    }

    private function refreshAuthorizedMerchantVersion(int $appId): void
    {
        $mchNos = Db::table('mch_app_auth')
            ->where('app_id', $appId)
            ->whereNull('delete_time')
            ->column('mch_no');
        if (empty($mchNos)) {
            return;
        }

        Db::table('mch_info')
            ->whereIn('mch_no', array_unique($mchNos))
            ->update(['auth_version' => Db::raw('auth_version + 1')]);
    }
}
