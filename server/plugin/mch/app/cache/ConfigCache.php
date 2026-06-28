<?php
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
declare(strict_types=1);

namespace plugin\mch\app\cache;

use plugin\mch\app\logic\sys\SysConfigLogic;
use support\think\Cache;

/**
 * 配置缓存
 */
class ConfigCache
{
    /**
     * 读取缓存配置
     * @return array
     */
    public static function cacheConfig(): array
    {
        return config('plugin.mch.sys_cache.config_cache', [
            'expire' => 60 * 60 * 24 * 365,
            'prefix' => 'mch:config_cache:config_',
            'tag' => 'mch:config_cache'
        ]);
    }

    /**
     * 获取配置信息
     */
    public static function getConfig(string $code = ''): array
    {
        if (empty($code)) {
            return [];
        }
        $cache = static::cacheConfig();
        $config = Cache::get($cache['prefix'] . md5($code));
        if ($config) {
            return $config;
        }

        $config = static::setConfig($code);
        if ($config) {
            return $config;
        }

        return [];
    }

    /**
     * 设置配置数据
     */
    public static function setConfig(string $code): array
    {
        $cache = static::cacheConfig();

        $data = (new SysConfigLogic())->getData($code);
        if (empty($data)) {
            return [];
        }

        $tag = [];
        $tag[] = $cache['tag'];

        Cache::tag($tag)->set($cache['prefix'] . md5($code), $data, $cache['expire']);
        return $data;
    }

    /**
     * 清理单个配置缓存
     */
    public static function clearConfig(string $code): bool
    {
        $cache = static::cacheConfig();
        return Cache::delete($cache['prefix'] . md5($code));
    }

    /**
     * 清理全部配置缓存
     * @return bool
     */
    public static function clear(): bool
    {
        $cache = static::cacheConfig();
        return Cache::tag($cache['tag'])->clear();
    }
}
