<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\middleware;

use Webman\Http\Request;
use Webman\Http\Response;
use Webman\MiddlewareInterface;
use plugin\mch\app\cache\MchUserInfoCache;
use plugin\mch\exception\ApiException;

/**
 * 商户登录检查中间件
 */
class MchCheckAuth implements MiddlewareInterface
{
    public function process(Request $request, callable $handler): Response
    {
        // 获取 Token
        $token = $request->header('Authorization', '');

        if (empty($token)) {
            throw new ApiException('请先登录', 401);
        }

        // 验证 Token（简单实现，实际应使用 JWT）
        // TODO: 实现 Token 验证逻辑
        // 这里暂时跳过验证，直接从缓存获取用户信息

        // 从请求中获取用户ID（实际应该从Token中解析）
        $userId = $request->header('X-User-Id', 0);

        if (!$userId) {
            throw new ApiException('登录凭证无效', 401);
        }

        // 获取用户信息
        $userInfo = MchUserInfoCache::getUserInfo($userId);

        if (!$userInfo) {
            throw new ApiException('用户信息不存在，请重新登录', 401);
        }

        // 检查用户状态
        if ($userInfo['status'] != 1) {
            throw new ApiException('用户已被禁用', 403);
        }

        // 将用户信息存入请求头
        $request->setHeader('check_login', true);
        $request->setHeader('check_mch_user', $userInfo);

        return $handler($request);
    }
}
