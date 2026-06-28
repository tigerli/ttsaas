<?php
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
declare(strict_types=1);

namespace plugin\mch\app\cache;

use plugin\mch\app\logic\mch\MchUserLogic;
use support\think\Cache;

/**
 * 商户用户信息缓存
 */
class MchUserInfoCache
{
    /**
     * 读取缓存配置
     * @return array
     */
    public static function cacheConfig(): array
    {
        return config('plugin.mch.sys_cache.user_cache', [
            'prefix' => 'mch:user_cache:info_',
            'expire' => 60 * 60 * 4,
            'role' => 'mch:user_cache:role_',
        ]);
    }

    /**
     * 通过id获取缓存商户用户信息
     */
    public static function getUserInfo($uid): array
    {
        if (empty($uid)) {
            return [];
        }
        $cache = static::cacheConfig();
        // 直接从缓存获取
        $userInfo = Cache::get($cache['prefix'] . $uid);

        if ($userInfo) {
            return $userInfo;
        }

        // 获取缓存信息并返回
        $userInfo = static::setUserInfo($uid);
        if ($userInfo) {
            return $userInfo;
        }

        return [];
    }

    /**
     * 设置用户信息
     */
    public static function setUserInfo($uid, $userData = null): array
    {
        if ($userData === null) {
            $userData = (new MchUserLogic())->getUser($uid);
        }
        $cache = static::cacheConfig();

        $tags = [];
        if (!empty($userData['roleList'])) {
            foreach ($userData['roleList'] as $role) {
                $tags[] = $cache['role'] . $role['id'];
            }
        }
        Cache::tag($tags)->set($cache['prefix'] . $uid, $userData, $cache['expire']);
        return $userData;
    }

    /**
     * 清理用户信息缓存
     */
    public static function deleteUserCache($uid): bool
    {
        $cache = static::cacheConfig();
        return Cache::delete($cache['prefix'] . $uid);
    }

    /**
     * 清理角色下所有用户缓存
     */
    public static function clearUserInfoByRoleId($role_id): bool
    {
        $cache = static::cacheConfig();
        if (is_array($role_id)) {
            $tags = [];
            foreach ($role_id as $id) {
                $tags[] = $cache['role'] . $id;
            }
        } else {
            $tags = $cache['role'] . $role_id;
        }
        return Cache::tag($tags)->clear();
    }
}
