<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\controller;

use plugin\mch\basic\BaseController;
use plugin\mch\app\cache\DictCache;
use plugin\mch\app\cache\MchUserInfoCache;
use plugin\mch\app\cache\ReflectionCache;
use plugin\mch\app\cache\UserAuthCache;
use plugin\mch\app\cache\UserMenuCache;
use plugin\mch\app\logic\mch\MchUserLogic;
use plugin\mch\app\model\mch\MchUser;
use plugin\mch\app\model\mch\MchUserAuth;
use plugin\mch\app\logic\sys\SysLoginLogLogic;
use plugin\mch\app\logic\sys\SysOperLogLogic;
use plugin\mch\app\service\Permission;
use plugin\mch\utils\Arr;
use support\Request;
use support\Response;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "商户系统", description: "商户用户信息、菜单、字典、日志、缓存等系统接口")]
class SystemController extends BaseController
{
    #[OA\Get(
        path: "/mch/system/user",
        tags: ["商户系统"],
        summary: "获取用户信息",
        security: [["BearerAuth" => []]],
        parameters: [],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function userInfo(Request $request): Response
    {
        $info = [];
        $info['id'] = $this->mchUserId;
        $info['username'] = $this->mchUserName;
        $info['mch_no'] = $this->mchNo;
        $info['nickname'] = $this->mchUserInfo['realname'] ?? $this->mchUserName;
        $info['realname'] = $this->mchUserInfo['realname'] ?? '';
        $info['avatar'] = $this->mchUserInfo['avatar'] ?? '';
        $info['phone'] = $this->mchUserInfo['phone'] ?? '';
        $info['email'] = $this->mchUserInfo['email'] ?? '';
        $info['dashboard'] = 'work';


        // 商户侧使用 is_admin 判断管理员
        $isSuper = $this->mchUserInfo['is_admin'] ?? 0;

        if ($isSuper == 1) {
            $info['buttons'] = ['*'];
            $info['roles'] = ['super_admin'];
        } else {
            $info['buttons'] = UserAuthCache::getUserAuth($this->mchUserId);
            $info['roles'] = Arr::getArrayColumn($this->mchUserInfo['roleList'] ?? [], 'code');
        }

        return $this->success($info);
    }

    #[OA\Get(
        path: "/mch/system/menu",
        tags: ["商户系统"],
        summary: "获取菜单列表",
        security: [["BearerAuth" => []]],
        parameters: [],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function menu(Request $request): Response
    {
        $data = UserMenuCache::getUserMenu($this->mchUserId);
        return $this->success($data);
    }

    #[OA\Get(
        path: "/mch/system/dictAll",
        tags: ["商户系统"],
        summary: "全部字典数据",
        security: [["BearerAuth" => []]],
        parameters: [],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function dictAll(): Response
    {
        $dict = DictCache::getDictAll();
        return $this->success($dict);
    }

    #[OA\Get(
        path: "/mch/system/getLoginLogList",
        tags: ["商户系统"],
        summary: "获取登录日志",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "login_time", in: "query", description: "登录时间", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "username", in: "query", description: "用户名", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "ip", in: "query", description: "IP地址", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户登录日志', 'mch:log:login')]
    public function getLoginLogList(Request $request): Response
    {
        $where = $request->more([
            ['login_time', ''],
            ['username', ''],
            ['status', ''],
            ['ip', ''],
        ]);

        // 强制添加商户号过滤
        $where['mch_no'] = $this->mchNo;

        $logic = new SysLoginLogLogic();
        $query = $logic->search($where);
        $data = $logic->getList($query);

        return $this->success($data);
    }

    #[OA\Get(
        path: "/mch/system/getOperationLogList",
        tags: ["商户系统"],
        summary: "获取操作日志",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "create_time", in: "query", description: "创建时间", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "username", in: "query", description: "用户名", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "service_name", in: "query", description: "服务名称", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "router", in: "query", description: "路由", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "ip", in: "query", description: "IP地址", schema: new OA\Schema(type: "string")),
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户操作日志', 'mch:log:operate')]
    public function getOperationLogList(Request $request): Response
    {
        $where = $request->more([
            ['create_time', ''],
            ['username', ''],
            ['service_name', ''],
            ['router', ''],
            ['ip', ''],
        ]);

        // 强制添加商户号过滤
        $where['mch_no'] = $this->mchNo;

        $logic = new SysOperLogLogic();
        $query = $logic->search($where);
        $data = $logic->getList($query);

        return $this->success($data);
    }


    #[OA\Get(
        path: "/mch/system/clearAllCache",
        tags: ["商户系统"],
        summary: "清理缓存",
        security: [["BearerAuth" => []]],
        parameters: [],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function clearAllCache(Request $request): Response
    {
        // 清除反射缓存（控制器注解变更后必须清除）
        ReflectionCache::clear();
        // 清除全量权限缓存和角色权限缓存
        UserAuthCache::clear();
        if ($this->mchUserId) {
            MchUserInfoCache::deleteUserCache($this->mchUserId);
            UserAuthCache::clearUserAuth($this->mchUserId);
            UserMenuCache::clearUserMenu($this->mchUserId);
        }
        return $this->success([], '缓存清理成功');
    }

    #[OA\Get(
        path: "/mch/system/getResourceCategory",
        tags: ["商户系统"],
        summary: "获取资源分类",
        security: [["BearerAuth" => []]],
        parameters: [],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function getResourceCategory(Request $request): Response
    {
        return $this->success([]);
    }

    #[OA\Get(
        path: "/mch/system/getResourceList",
        tags: ["商户系统"],
        summary: "获取资源列表",
        security: [["BearerAuth" => []]],
        parameters: [],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function getResourceList(Request $request): Response
    {
        return $this->success([
            'list' => [],
            'total' => 0,
            'page' => 1,
            'pageSize' => 10,
        ]);
    }

    #[OA\Post(
        path: "/mch/system/uploadImage",
        tags: ["商户系统"],
        summary: "上传图片",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function uploadImage(Request $request): Response
    {
        return $this->success([
            'url' => '',
            'message' => '上传功能待实现'
        ]);
    }

    #[OA\Post(
        path: "/mch/system/uploadFile",
        tags: ["商户系统"],
        summary: "上传文件",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function uploadFile(Request $request): Response
    {
        return $this->success([
            'url' => '',
            'message' => '上传功能待实现'
        ]);
    }

    #[OA\Post(
        path: "/mch/system/chunkUpload",
        tags: ["商户系统"],
        summary: "切片上传",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function chunkUpload(Request $request): Response
    {
        return $this->success([
            'url' => '',
            'message' => '上传功能待实现'
        ]);
    }

    #[OA\Get(
        path: "/mch/system/getUserList",
        tags: ["商户系统"],
        summary: "获取用户列表",
        security: [["BearerAuth" => []]],
        parameters: [],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function getUserList(Request $request): Response
    {
        return $this->success([
            'list' => [],
            'total' => 0,
            'page' => 1,
            'pageSize' => 10,
        ]);
    }

    #[OA\Post(
        path: "/mch/user/updateInfo",
        tags: ["商户系统"],
        summary: "修改用户信息",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function updateInfo(Request $request): Response
    {
        $data = $request->post();
        $allowFields = ['realname', 'phone', 'email', 'avatar'];
        $update = array_intersect_key($data, array_flip($allowFields));

        $user = MchUser::where('id', $this->mchUserId)
            ->where('mch_no', $this->mchNo)
            ->findOrEmpty();
        if ($user->isEmpty()) {
            return $this->fail('用户不存在');
        }

        if ($update) {
            $update['update_time'] = date('Y-m-d H:i:s');
            $user->save($update);
            MchUserInfoCache::deleteUserCache($this->mchUserId);
        }

        return $this->success([], '修改成功');
    }

    #[OA\Post(
        path: "/mch/user/modifyPassword",
        tags: ["商户系统"],
        summary: "修改密码",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function modifyPassword(Request $request): Response
    {
        $oldPassword = (string)$request->post('oldPassword', '');
        $newPassword = (string)$request->post('newPassword', '');

        if ($oldPassword === '' || $newPassword === '') {
            return $this->fail('密码不能为空');
        }

        $auth = MchUserAuth::where('mch_user_id', $this->mchUserId)
            ->where('identity_type', 'password')
            ->findOrEmpty();
        if ($auth->isEmpty() || !password_verify($oldPassword, (string)$auth['credential'])) {
            return $this->fail('当前密码不正确');
        }

        (new MchUserLogic())->resetPassword((int)$this->mchUserId, $newPassword);

        return $this->success([], '修改成功');
    }
}
