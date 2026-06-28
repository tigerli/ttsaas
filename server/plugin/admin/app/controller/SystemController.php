<?php
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller;

use plugin\admin\app\cache\DictCache;
use plugin\admin\app\cache\UserAuthCache;
use plugin\admin\app\cache\UserInfoCache;
use plugin\admin\app\cache\UserMenuCache;
use plugin\admin\app\logic\sys\SysCategoryLogic;
use plugin\admin\app\logic\sys\SysLoginLogLogic;
use plugin\admin\app\logic\sys\SysOperLogLogic;
use plugin\admin\app\logic\dashboard\DashboardStatisticsLogic;
use plugin\admin\app\logic\dashboard\DashboardWorkbenchLogic;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysUserLogic;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;
use OpenApi\Attributes as OA;
use plugin\admin\app\logic\att\AttAttachmentLogic;
use plugin\admin\app\logic\att\AttCategoryLogic;
use plugin\admin\utils\Arr;
use Tinywan\Storage\Storage;


#[OA\Tag(name: "系统设置", description: "系统配置、用户信息等接口")]
class SystemController extends BaseController
{

    #[OA\Get(
        path: "/admin/system/user",
        tags: ["系统设置"],
        summary: "获取当前登录用户信息",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function userInfo(): Response
    {
        $info['user'] = $this->adminInfo;
        $info = [];
        $info['id'] = $this->adminInfo['id'];
        $info['username'] = $this->adminInfo['username'];
        $info['dashboard'] = $this->adminInfo['dashboard'];
        $info['avatar'] = $this->adminInfo['avatar'];
        $info['email'] = $this->adminInfo['email'];
        $info['phone'] = $this->adminInfo['phone'];
        $info['gender'] = $this->adminInfo['gender'];
        $info['signed'] = $this->adminInfo['signed'];
        $info['realname'] = $this->adminInfo['realname'];
        $info['department'] = $this->adminInfo['deptList'];
        if ($this->adminInfo['id'] === 1) {
            $info['buttons'] = ['*'];
            $info['roles'] = ['super_admin'];
        } else {
            $info['buttons'] = UserAuthCache::getUserAuth($this->adminInfo['id']);
            $info['roles'] = Arr::getArrayColumn($this->adminInfo['roleList'], 'code');
        }
        return $this->success($info);
    }

    /**
     * 全部字典数据
     */
    #[OA\Get(
        path: "/admin/system/dictAll",
        tags: ["系统设置"],
        summary: "获取全部字典数据",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function dictAll(): Response
    {
        $dict = DictCache::getDictAll();
        return $this->success($dict);
    }

    /**
     * 菜单数据
     * @return Response
     */
    #[OA\Get(
        path: "/admin/system/menu",
        tags: ["系统设置"],
        summary: "获取当前用户菜单数据",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function menu(): Response
    {
        $data = UserMenuCache::getUserMenu($this->adminInfo['id']);
        return $this->success($data);
    }

    /**
     * 获取资源列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/system/getResourceCategory",
        tags: ["系统设置"],
        summary: "获取资源分类列表",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件列表读取', 'core:system:resource')]
    public function getResourceCategory(Request $request): Response
    {
        $logic = new AttCategoryLogic();
        $data = $logic->tree([]);
        return $this->success($data);
    }

    /**
     * 获取资源列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/system/getResourceList",
        tags: ["系统设置"],
        summary: "获取附件资源列表",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('附件列表读取', 'core:system:resource')]
    public function getResourceList(Request $request): Response
    {
        $logic = new AttAttachmentLogic();
        $where = $request->more([
            ['origin_name', ''],
            ['category_id', ''],
        ]);
        $query = $logic->search($where);
        $query->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
        $data = $logic->getList($query);
        return $this->success($data);
    }

    /**
     * 获取用户列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/system/getUserList",
        tags: ["系统设置"],
        summary: "获取用户列表",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('用户列表读取', 'core:system:user')]
    public function getUserList(Request $request): Response
    {
        $logic = new SysUserLogic();
        $where = $request->more([
            ['keyword', ''],
            ['dept_id', ''],
        ]);
        $data = $logic->openUserList($where);
        return $this->success($data);
    }

    /**
     * 下载网络图片
     */ #[OA\Post(
        path: "/admin/system/saveNetworkImage",
        tags: ["系统设置"],
        summary: "保存网络图片到本地",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('上传网络图片', 'core:system:uploadImage')]
    public function saveNetworkImage(Request $request): Response
    {
        $url = $request->input('url', '');
        $config = Storage::getConfig('local');
        $logic = new AttAttachmentLogic();
        $data = $logic->saveNetworkImage($url, $config);
        return $this->success($data, '操作成功');
    }

    /**
     * 上传图片
     */ #[OA\Post(
        path: "/admin/system/uploadImage",
        tags: ["系统设置"],
        summary: "上传图片文件",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('上传图片', 'core:system:uploadImage')]
    public function uploadImage(Request $request): Response
    {
        $logic = new AttAttachmentLogic();
        $type = $request->input('mode', 'system');
        if ($type == 'local') {
            return $this->success($logic->uploadBase('image', true));
        }
        return $this->success($logic->uploadBase('image'));
    }

    /**
     * 上传文件
     */ #[OA\Post(
        path: "/admin/system/uploadFile",
        tags: ["系统设置"],
        summary: "上传文件",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('上传文件', 'core:system:uploadFile')]
    public function uploadFile(Request $request): Response
    {
        $logic = new AttAttachmentLogic();
        $type = $request->input('mode', 'system');
        if ($type == 'local') {
            return $this->success($logic->uploadBase('file', true));
        }
        return $this->success($logic->uploadBase('file'));
    }

    /**
     * 切片上传
     */ #[OA\Post(
        path: "/admin/system/chunkUpload",
        tags: ["系统设置"],
        summary: "分片上传文件",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('上传文件', 'core:system:chunkUpload')]
    public function chunkUpload(Request $request): Response
    {
        $logic = new AttAttachmentLogic();
        $data = $request->post();
        $result = $logic->chunkUpload($data);
        return $this->success($result);
    }

    /**
     * 获取登录日志
     * @return Response
     */ #[OA\Get(
        path: "/admin/system/loginLog",
        tags: ["系统设置"],
        summary: "获取当前用户登录日志",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function getLoginLogList(): Response
    {
        $logic = new SysLoginLogLogic();
        $logic->init($this->adminInfo);
        $query = $logic->search(['username' => $this->adminName]);
        $data = $logic->getList($query);
        return $this->success($data);
    }

    /**
     * 获取操作日志
     * @return Response
     */ #[OA\Get(
        path: "/admin/system/operLog",
        tags: ["系统设置"],
        summary: "获取当前用户操作日志",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function getOperationLogList(): Response
    {
        $logic = new SysOperLogLogic();
        $logic->init($this->adminInfo);
        $data = $logic->getOwnOperLogList(['username' => $this->adminName]);
        return $this->success($data);
    }

    /**
     * 清除缓存
     * @return Response
     */ #[OA\Post(
        path: "/admin/system/clearCache",
        tags: ["系统设置"],
        summary: "清除当前用户缓存",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function clearAllCache(): Response
    {
        UserInfoCache::clearUserInfo($this->adminId);
        UserAuthCache::clearUserAuth($this->adminId);
        UserMenuCache::clearUserMenu($this->adminId);
        DictCache::clear();
        return $this->success([], '清除缓存成功!');
    }

    /**
     * 基本统计
     * @return Response
     */ #[OA\Get(
        path: "/admin/system/statistics",
        tags: ["系统设置"],
        summary: "获取基本统计数据",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('工作台数据统计', 'core:console:list')]
    public function statistics(): Response
    {
        $logic = new DashboardStatisticsLogic();
        return $this->success($logic->getStatistics());
    }

    /**
     * 个人工作台
     * @return Response
     */ #[OA\Get(
        path: "/admin/system/workbench",
        tags: ["系统设置"],
        summary: "获取个人工作台数据",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('工作台数据统计', 'core:console:list')]
    public function workbench(): Response
    {
        $logic = new DashboardWorkbenchLogic();
        return $this->success($logic->getWorkbench($this->adminInfo));
    }

    /**
     * 登录统计曲线图
     * @return Response
     */ #[OA\Get(
        path: "/admin/system/loginChart",
        tags: ["系统设置"],
        summary: "获取登录统计曲线图数据",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('工作台数据统计', 'core:console:list')]
    public function loginChart(): Response
    {
        $logic = new SysLoginLogLogic();
        $data = $logic->loginChart();
        return $this->success($data);
    }

    /**
     * 登录统计柱状图
     * @return Response
     */ #[OA\Get(
        path: "/admin/system/loginBarChart",
        tags: ["系统设置"],
        summary: "获取登录统计柱状图数据",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('工作台数据统计', 'core:console:list')]
    public function loginBarChart(): Response
    {
        $logic = new SysLoginLogLogic();
        $data = $logic->loginBarChart();
        return $this->success($data);
    }
}
