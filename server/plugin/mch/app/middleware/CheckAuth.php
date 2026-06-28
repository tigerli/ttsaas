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
use plugin\mch\app\cache\UserAuthCache;
use plugin\mch\app\cache\ReflectionCache;
use plugin\mch\app\logic\mch\MchMenuLogic;
use plugin\mch\app\model\mch\MchUser;
use plugin\mch\exception\SystemException;

/**
 * 权限检查中间件
 */
class CheckAuth implements MiddlewareInterface
{

    public function process(Request $request, callable $handler): Response
    {
        $controller = $request->controller;
        $action = $request->action;

        // 通过反射获取控制器哪些方法不需要登录
        $noNeedLogin = ReflectionCache::getNoNeedLogin($controller);

        // 不登录访问，无需权限验证
        if (in_array($action, $noNeedLogin)) {
            return $handler($request);
        }

        // 登录信息
        $token = getCurrentInfo();
        if ($token === false) {
            throw new SystemException('用户信息读取失败，无法访问或操作');
        }

        // 商户管理员无需角色权限验证，但仍需确认用户属于当前 token 商户，并受应用授权限制。
        $userQuery = MchUser::where('id', $token['id']);
        if (!empty($token['mch_no'])) {
            $userQuery->where('mch_no', $token['mch_no']);
        }
        $userInfo = $userQuery->find();

        // 2. 获取接口权限属性 (使用缓存类)
        $permissions = ReflectionCache::getPermissionAttributes($controller, $action);

        if (empty($permissions) || empty($permissions['slug'])) {
            return $handler($request);
        }

        $mchNo = (string)($token['mch_no'] ?? ($userInfo->mch_no ?? ''));
        if (!(new MchMenuLogic())->isPermissionAllowed($mchNo, (string)$permissions['slug'])) {
            throw new SystemException('应用未开通或已过期，请联系管理员');
        }

        if ($userInfo && $userInfo->is_admin == 1) {
            return $handler($request);
        }

        // 用户权限缓存
        $userPermissions = UserAuthCache::getUserAuth($token['id']);
        if (!$this->checkPermissions($permissions, $userPermissions)) {
            throw new SystemException('权限不足，无法访问或操作');
        }

        return $handler($request);
    }

    /**
     * 检查权限
     */
    private function checkPermissions(array $attr, array $userPermissions): bool
    {
        // 直接对比 slug
        return in_array($attr['slug'], $userPermissions);
    }
}
