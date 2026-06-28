<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

/**
 * 种子数据: 平台应用和商户应用授权
 */
class SysAppSeeder extends AbstractSeed
{
    public function run(): void
    {
        $now = '2026-01-01 00:00:00';

        $this->table('sys_app')->insert([
            [
                'id' => 1,
                'app_code' => 'basic',
                'app_name' => '基础应用',
                'icon' => 'ri:apps-2-line',
                'description' => '商户平台基础功能包，包含当前模板的默认商户端功能。',
                'status' => 1,
                'sort' => 100,
                'created_by' => 1,
                'updated_by' => null,
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ],
            [
                'id' => 2,
                'app_code' => 'test_app',
                'app_name' => '测试应用',
                'icon' => 'ri:flask-line',
                'description' => '用于验证商户应用授权、菜单合并和接口权限的数据测试应用。',
                'status' => 1,
                'sort' => 90,
                'created_by' => 1,
                'updated_by' => null,
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ],
        ])->save();

        $testMenuIds = [110, 111, 112];
        $menuRows = $this->getAdapter()->fetchAll('SELECT id FROM mch_menu WHERE status = 1 AND id NOT IN (110, 111, 112)');
        $appMenus = [];
        $id = 1;
        foreach ($menuRows as $row) {
            $appMenus[] = [
                'id' => $id++,
                'app_id' => 1,
                'mch_menu_id' => (int)$row['id'],
                'create_time' => $now,
            ];
        }
        foreach ($testMenuIds as $menuId) {
            $appMenus[] = [
                'id' => $id++,
                'app_id' => 2,
                'mch_menu_id' => $menuId,
                'create_time' => $now,
            ];
        }
        if (!empty($appMenus)) {
            $this->table('sys_app_mch_menu')->insert($appMenus)->save();
        }

        $merchantRows = $this->getAdapter()->fetchAll('SELECT mch_no FROM mch_info');
        $authRows = [];
        $id = 1;
        foreach ($merchantRows as $row) {
            $authRows[] = [
                'id' => $id++,
                'mch_no' => $row['mch_no'],
                'app_id' => 1,
                'status' => 1,
                'start_time' => $now,
                'expire_time' => null,
                'remark' => '测试商户默认授权基础应用',
                'created_by' => 1,
                'updated_by' => null,
                'create_time' => $now,
                'update_time' => $now,
                'delete_time' => null,
            ];
        }
        if (!empty($authRows)) {
            $this->table('mch_app_auth')->insert($authRows)->save();
        }
    }
}
