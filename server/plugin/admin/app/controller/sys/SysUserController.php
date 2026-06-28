<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\cache\UserAuthCache;
use plugin\admin\app\cache\UserMenuCache;
use plugin\admin\basic\BaseController;
use plugin\admin\app\cache\UserInfoCache;
use plugin\admin\app\logic\sys\SysUserLogic;
use plugin\admin\app\validate\sys\SysUserValidate;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 用户信息控制器
 */
#[OA\Tag(name: "用户管理", description: "用户信息、权限、密码等管理接口")]
class SysUserController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysUserLogic();
        $this->validate = new SysUserValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/user/index",
        tags: ["用户管理"],
        summary: "获取用户列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "username", in: "query", description: "用户名", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "phone", in: "query", description: "手机号", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "email", in: "query", description: "邮箱", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "status", in: "query", description: "状态", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "dept_id", in: "query", description: "部门ID", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "create_time", in: "query", description: "创建时间", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('用户数据列表', 'core:user:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['username', ''],
            ['phone', ''],
            ['email', ''],
            ['status', ''],
            ['dept_id', ''],
            ['create_time', ''],
        ]);
        $data = $this->logic->indexList($where);
        return $this->success($data);
    }

    /**
     * 读取数据
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/user/read",
        tags: ["用户管理"],
        summary: "获取用户详情",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "query", description: "用户ID", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('用户数据读取', 'core:user:read')]
    public function read(Request $request): Response
    {
        $id = $request->input('id', '');
        $model = $this->logic->read($id);
        if ($model) {
            $data = is_array($model) ? $model : $model->toArray();
            return $this->success($data);
        } else {
            return $this->fail('未查找到信息');
        }
    }

    /**
     * 保存数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/user/save",
        tags: ["用户管理"],
        summary: "添加用户",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "username", type: "string", description: "用户名"),
                    new OA\Property(property: "password", type: "string", description: "密码"),
                    new OA\Property(property: "realname", type: "string", description: "真实姓名"),
                    new OA\Property(property: "phone", type: "string", description: "手机号"),
                    new OA\Property(property: "email", type: "string", description: "邮箱"),
                    new OA\Property(property: "status", type: "integer", description: "状态"),
                    new OA\Property(property: "dept_id", type: "integer", description: "部门ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('用户数据保存', 'core:user:save')]
    public function save(Request $request): Response
    {
        $data = $request->post();
        $this->validate('save', $data);
        $result = $this->logic->add($data);
        if ($result) {
            return $this->success('添加成功');
        } else {
            return $this->fail('添加失败');
        }
    }

    /**
     * 更新数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/user/update",
        tags: ["用户管理"],
        summary: "更新用户",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "用户ID"),
                    new OA\Property(property: "username", type: "string", description: "用户名"),
                    new OA\Property(property: "realname", type: "string", description: "真实姓名"),
                    new OA\Property(property: "phone", type: "string", description: "手机号"),
                    new OA\Property(property: "email", type: "string", description: "邮箱"),
                    new OA\Property(property: "status", type: "integer", description: "状态"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('用户数据更新', 'core:user:update')]
    public function update(Request $request): Response
    {
        $data = $request->post();
        $this->validate('update', $data);
        $result = $this->logic->edit($data['id'], $data);
        if ($result) {
            return $this->success('修改成功');
        } else {
            return $this->fail('修改失败');
        }
    }

    /**
     * 删除数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/user/destroy",
        tags: ["用户管理"],
        summary: "删除用户",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "ids", type: "string", description: "用户ID，多个用逗号分隔"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('用户数据删除', 'core:user:destroy')]
    public function destroy(Request $request): Response
    {
        $ids = $request->input('ids', '');
        if (!empty($ids)) {
            $this->logic->destroy($ids);
            return $this->success('操作成功');
        } else {
            return $this->fail('参数错误，请检查');
        }
    }

    /**
     * 清理用户缓存
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/user/clearCache",
        tags: ["用户管理"],
        summary: "清理用户缓存",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "用户ID"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('清理用户缓存', 'core:user:cache')]
    public function clearCache(Request $request): Response
    {
        $id = $request->post('id', '');
        UserInfoCache::clearUserInfo($id);
        UserAuthCache::clearUserAuth($id);
        UserMenuCache::clearUserMenu($id);
        return $this->success('操作成功');
    }

    /**
     * 修改用户密码
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/user/initUserPassword",
        tags: ["用户管理"],
        summary: "初始化用户密码",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "用户ID"),
                    new OA\Property(property: "password", type: "string", description: "新密码"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('修改用户密码', 'core:user:password')]
    public function initUserPassword(Request $request): Response
    {
        $id = $request->post('id', '');
        $password = $request->post('password', '');
        if ($id == 1) {
            return $this->fail('超级管理员不允许重置密码');
        }
        $data = ['password' => password_hash($password, PASSWORD_DEFAULT)];
        $this->logic->authEdit($id, $data);
        UserInfoCache::clearUserInfo($id);
        return $this->success('操作成功');
    }

    /**
     * 设置用户首页
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/user/setHomePage",
        tags: ["用户管理"],
        summary: "设置用户首页",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "id", type: "integer", description: "用户ID"),
                    new OA\Property(property: "dashboard", type: "string", description: "首页标识"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('设置用户首页', 'core:user:home')]
    public function setHomePage(Request $request): Response
    {
        $id = $request->post('id', '');
        $dashboard = $request->post('dashboard', '');
        $data = ['dashboard' => $dashboard];
        $this->logic->authEdit($id, $data);
        UserInfoCache::clearUserInfo($id);
        return $this->success('操作成功');
    }

    /**
     * 更新资料
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/user/updateInfo",
        tags: ["用户管理"],
        summary: "更新用户信息",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "realname", type: "string", description: "真实姓名"),
                    new OA\Property(property: "phone", type: "string", description: "手机号"),
                    new OA\Property(property: "email", type: "string", description: "邮箱"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('用户修改资料')]
    public function updateInfo(Request $request): Response
    {
        $data = $request->post();
        unset($data['deptList']);
        unset($data['postList']);
        unset($data['roleList']);
        $result = $this->logic->updateInfo($this->adminId, $data);
        if ($result) {
            UserInfoCache::clearUserInfo($this->adminId);
            return $this->success('操作成功');
        } else {
            return $this->fail('操作失败');
        }
    }

    /**
     * 修改密码
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/user/modifyPassword",
        tags: ["用户管理"],
        summary: "修改密码",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "oldPassword", type: "string", description: "旧密码"),
                    new OA\Property(property: "newPassword", type: "string", description: "新密码"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('用户修改密码')]
    public function modifyPassword(Request $request): Response
    {
        $oldPassword = $request->input('oldPassword');
        $newPassword = $request->input('newPassword');
        $this->logic->modifyPassword($this->adminId, $oldPassword, $newPassword);
        UserInfoCache::clearUserInfo($this->adminId);
        return $this->success('修改成功');
    }
}
