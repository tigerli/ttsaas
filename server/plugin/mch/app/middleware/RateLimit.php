<?php

declare(strict_types=1);

namespace plugin\mch\app\middleware;

use support\limiter\Limiter;
use Webman\Http\Request;
use Webman\Http\Response;
use Webman\MiddlewareInterface;

/**
 * 商户平台限流中间件
 */
class RateLimit implements MiddlewareInterface
{
    public function process(Request $request, callable $handler): Response
    {
        $config = config('plugin.mch.rate_limit', []);
        if (empty($config['enable'])) {
            return $handler($request);
        }

        $ip = $request->getRealIp();
        if (($config['respect_ip_whitelist'] ?? true) && Limiter::isIpWhiteListed($ip)) {
            return $handler($request);
        }

        $rule = $this->resolveRule($request, $config);
        if (empty($rule) || empty($rule['limit']) || empty($rule['ttl'])) {
            return $handler($request);
        }

        $key = $this->buildKey($request, $rule);
        Limiter::check($key, (int)$rule['limit'], (int)$rule['ttl'], (string)($rule['message'] ?? '请求过于频繁，请稍后再试'));

        return $handler($request);
    }

    /**
     * 匹配当前路由限流规则
     */
    private function resolveRule(Request $request, array $config): array
    {
        $default = $config['default'] ?? [];
        $routes = $config['routes'] ?? [];
        $current = strtoupper($request->method()) . ' ' . '/' . ltrim($request->path(), '/');

        foreach ($routes as $pattern => $rule) {
            if ($this->matchRoute($current, strtoupper((string)$pattern))) {
                return array_merge($default, $rule);
            }
        }

        return $default;
    }

    /**
     * 路由通配匹配
     */
    private function matchRoute(string $current, string $pattern): bool
    {
        $regex = '#^' . str_replace('\*', '.*', preg_quote($pattern, '#')) . '$#';
        return (bool)preg_match($regex, $current);
    }

    /**
     * 构建限流 key
     */
    private function buildKey(Request $request, array $rule): string
    {
        $token = getCurrentInfo();
        $token = is_array($token) ? $token : [];
        $type = $rule['key'] ?? 'mch_user_route';
        $route = strtoupper($request->method()) . ':' . '/' . ltrim($request->path(), '/');
        $ip = $request->getRealIp();
        $mchNo = (string)($token['mch_no'] ?? 'guest');
        $userId = (string)($token['id'] ?? 'guest');

        return match ($type) {
            'ip' => "mch:ip:$ip",
            'ip_route' => "mch:ip_route:$ip:$route",
            'mch' => "mch:mch:$mchNo",
            'mch_route' => "mch:mch_route:$mchNo:$route",
            'mch_user' => "mch:mch_user:$mchNo:$userId",
            default => "mch:mch_user_route:$mchNo:$userId:$route",
        };
    }
}
