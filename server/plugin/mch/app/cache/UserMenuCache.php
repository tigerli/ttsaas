<?php
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
declare(strict_types=1);

namespace plugin\mch\app\cache;

use plugin\mch\app\logic\mch\MchMenuLogic;
use plugin\mch\app\model\mch\MchUser;
use plugin\mch\app\model\mch\MchUserRole;
use support\think\Cache;
use support\think\Db;

/**
 * 用户菜单缓存
 */
class UserMenuCache
{
    /**
     * 读取缓存配置
     * @return array
     */
    public static function cacheConfig(): array
    {
        return config('plugin.mch.sys_cache.menu_cache', [
            'prefix' => 'mch:menu_cache:user_',
            'expire' => 60 * 60 * 24 * 7,
            'tag' => 'mch:menu_cache',
        ]);
    }

    /**
     * 获取用户的菜单
     */
    public static function getUserMenu($uid): array
    {
        if (empty($uid)) {
            return [];
        }
        $cache = static::cacheConfig();
        $cacheKey = static::cacheKey($uid);
        $menu = Cache::get($cacheKey);
        if ($menu) {
            return $menu;
        }

        $menu = static::setUserMenu($uid);
        if ($menu) {
            return $menu;
        }

        return [];
    }

    /**
     * 设置用户菜单
     */
    public static function setUserMenu($uid): array
    {
        $cache = static::cacheConfig();
        $tag = [];
        $tag[] = $cache['tag'];
        $logic = new MchMenuLogic();

        // 商户侧通过 is_admin 字段判断商户管理员
        $userInfo = MchUser::find($uid);
        $mchNo = $userInfo ? (string)$userInfo->mch_no : '';
        if ($userInfo && $userInfo->is_admin == 1) {
            $data = $logic->getAllMenus($mchNo);
        } else {
            $roleIds = MchUserRole::getRoleIds($uid);
            $data = $logic->getMenuByRole($roleIds, $mchNo);
            if (empty($data)) {
                return [];
            }
        }

        Cache::tag($tag)->set(static::cacheKey($uid, $mchNo), $data, $cache['expire']);
        return $data;
    }

    /**
     * 清理用户菜单缓存
     */
    public static function clearUserMenu($uid): bool
    {
        return Cache::delete(static::cacheKey($uid));
    }

    /**
     * 清理所有菜单缓存
     * @return bool
     */
    public static function clearMenuCache(): bool
    {
        $cache = static::cacheConfig();
        return Cache::tag($cache['tag'])->clear();
    }

    private static function cacheKey($uid, ?string $mchNo = null): string
    {
        $cache = static::cacheConfig();
        if ($mchNo === null) {
            $userInfo = MchUser::find($uid);
            $mchNo = $userInfo ? (string)$userInfo->mch_no : '';
        }
        $version = static::authVersion($mchNo);
        return $cache['prefix'] . $mchNo . ':user_' . $uid . ':v' . $version;
    }

    private static function authVersion(string $mchNo): int
    {
        if ($mchNo === '') {
            return 1;
        }

        return (int)(Db::table('mch_info')->where('mch_no', $mchNo)->value('auth_version') ?: 1);
    }
}
