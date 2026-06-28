<?php

namespace plugin\mch\app\middleware;

use Webman\Http\Request;
use Webman\Http\Response;
use Webman\MiddlewareInterface;
use Tinywan\Jwt\JwtToken;
use plugin\mch\app\cache\ReflectionCache;
use plugin\mch\exception\ApiException;
use support\think\Db;

/**
 * 登录检查中间件
 */
class CheckLogin implements MiddlewareInterface
{
    public function process(Request $request, callable $handler): Response
    {
        // 通过反射获取控制器哪些方法不需要登录
        $noNeedLogin = ReflectionCache::getNoNeedLogin($request->controller);

        // 访问的方法需要登录
        if (!in_array($request->action, $noNeedLogin)) {
            try {
                $token = JwtToken::getExtend();
            } catch (\Throwable $e) {
                throw new ApiException('您的登录凭证错误或者已过期，请重新登录', 401);
            }

            if ($token['plat'] !== 'mch') {
                throw new ApiException('登录凭证校验失败');
            }

            $user = Db::name('mch_user')
                ->where('id', $token['id'])
                ->whereNull('delete_time')
                ->find();
            if (!$user || (int)$user['status'] !== 1) {
                throw new ApiException('您已被禁止登录', 401);
            }

            $mchInfo = Db::name('mch_info')
                ->where('mch_no', $user['mch_no'])
                ->whereNull('delete_time')
                ->find();
            if (!$mchInfo || (int)$mchInfo['state'] !== 1) {
                $reason = $mchInfo ? $this->getDisableMessage($mchInfo) : '商户不存在或已删除';
                throw new ApiException($reason, 401);
            }
            if (!empty($mchInfo['expire_time']) && strtotime($mchInfo['expire_time']) <= time()) {
                throw new ApiException('商户已到期，请联系管理员', 401);
            }

            $request->setHeader('check_login', true);
            $request->setHeader('check_mch_user', $token);
        }
        return $handler($request);
    }

    /**
     * 获取商户停用提示
     */
    private function getDisableMessage(array $mchInfo): string
    {
        if (!empty($mchInfo['disable_reason'])) {
            return $mchInfo['disable_reason'];
        }

        return match ($mchInfo['disable_type'] ?? '') {
            'expired' => '商户已到期，请联系管理员',
            'arrears' => '商户欠费停用，请联系管理员',
            default => '商户已被禁用',
        };
    }
}
