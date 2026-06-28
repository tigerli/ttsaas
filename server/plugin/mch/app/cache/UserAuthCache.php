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
 * 用户权限缓存
 */
class UserAuthCache
{
    /**
     * 读取缓存配置
     * @return array
     */
    public static function cacheConfig(): array
    {
        return config('plugin.mch.sys_cache.button_cache', [
            'prefix' => 'mch:button_cache:user_',
            'expire' => 60 * 60 * 2,
            'all' => 'mch:button_cache:all',
            'role' => 'mch:button_cache:role_',
            'tag' => 'mch:button_cache',
        ]);
    }

    /**
     * 获取用户的权限
     */
    public static function getUserAuth($uid): array
    {
        if (empty($uid)) {
            return [];
        }
        $cache = static::cacheConfig();
        $cacheKey = static::cacheKey($uid);
        $auth = Cache::get($cacheKey);
        if ($auth) {
            return $auth;
        }

        $auth = static::setUserAuth($uid);
        if ($auth) {
            return $auth;
        }

        return [];
    }

    /**
     * 设置用户的权限
     */
    public static function setUserAuth($uid): array
    {
        $userInfo = MchUser::find($uid);
        $mchNo = $userInfo ? (string)$userInfo->mch_no : '';
        $roleIds = [];

        if ($userInfo && (int)$userInfo->is_admin === 1) {
            $data = (new MchMenuLogic())->getAllAuth($mchNo);
        } else {
            $roleIds = MchUserRole::getRoleIds($uid);
            $data = (new MchMenuLogic())->getAuthByRole($roleIds, $mchNo);
        }
        if (empty($data)) {
            return [];
        }

        $cache = static::cacheConfig();

        $tag = [];
        $tag[] = $cache['tag'];
        if (!empty($roleIds)) {
            foreach ($roleIds as $role) {
                $tag[] = $cache['role'] . $role;
            }
        }

        Cache::tag($tag)->set(static::cacheKey($uid, $mchNo), $data, $cache['expire']);
        return $data;
    }

    /**
     * 获取全部权限
     */
    public static function getAllAuth(): array
    {
        $cache = static::cacheConfig();
        $auth = Cache::get($cache['all']);
        if ($auth) {
            return $auth;
        }

        $all = (new MchMenuLogic())->getAllAuth();

        Cache::tag($cache['tag'])->set($cache['all'], $all, $cache['expire']);

        return $all;
    }

    /**
     * 清理缓存
     */
    public static function clearUserAuth($uid): bool
    {
        return Cache::delete(static::cacheKey($uid));
    }

    /**
     * 清理角色缓存
     */
    public static function clearUserAuthByRoleId($role_id): bool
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

    /**
     * 清理所有用户缓存
     * @return bool
     */
    public static function clear(): bool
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
