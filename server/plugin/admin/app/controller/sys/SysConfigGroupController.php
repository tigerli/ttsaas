<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\app\cache\ConfigCache;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysConfigGroupLogic;
use plugin\admin\app\validate\sys\SysConfigGroupValidate;
use plugin\admin\service\Permission;
use plugin\admin\utils\Arr;
use support\Request;
use support\Response;
use plugin\admin\service\EmailService;
use plugin\admin\app\model\sys\SysMail;

/**
 * 配置控制器
 */
#[OA\Tag(name: "配置分组", description: "系统配置分组管理")]
class SysConfigGroupController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        $this->logic = new SysConfigGroupLogic();
        $this->validate = new SysConfigGroupValidate;
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/configGroup/index",
        tags: ["配置分组"],
        summary: "配置分组列表",
        security: [["BearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "name", in: "query", description: "分组名称", required: false, schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "code", in: "query", description: "分组编码", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置列表', 'core:config:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['name', ''],
            ['code', ''],
        ]);
        $query = $this->logic->search($where);
        $data = $this->logic->getAll($query);
        return $this->success($data);
    }

    /**
     * 保存数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/configGroup/save",
        tags: ["配置分组"],
        summary: "添加配置分组",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "name", type: "string", example: "基础配置", description: "分组名称"),
                    new OA\Property(property: "code", type: "string", example: "base", description: "分组编码"),
                    new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                    new OA\Property(property: "sort", type: "integer", example: 0, description: "排序"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置管理', 'core:config:edit')]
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
        path: "/admin/sys/configGroup/update",
        tags: ["配置分组"],
        summary: "修改配置分组",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(type: "object",
            properties: [

                new OA\Property(property: "id", type: "integer", example: 1, description: "分组ID"),
                new OA\Property(property: "name", type: "string", example: "基础配置", description: "分组名称"),
                new OA\Property(property: "code", type: "string", example: "base", description: "分组编码"),
                new OA\Property(property: "status", type: "string", example: "1", description: "状态"),
                new OA\Property(property: "sort", type: "integer", example: 0, description: "排序")
            
            ])
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置管理', 'core:config:edit')]
    public function update(Request $request): Response
    {
        $data = $request->post();
        $this->validate('update', $data);
        $result = $this->logic->edit($data['id'], $data);
        if ($result) {
            ConfigCache::clearConfig($data['code']);
            \plugin\mch\app\cache\ConfigCache::clearConfig($data['code']);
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
        path: "/admin/sys/configGroup/destroy",
        tags: ["配置分组"],
        summary: "删除配置分组",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(type: "object",
            properties: [

                new OA\Property(property: "ids", type: "string", example: "1,2,3", description: "分组ID数组")
            
            ])
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置管理', 'core:config:edit')]
    public function destroy(Request $request): Response
    {
        $ids = $request->post('ids', '');
        if (empty($ids)) {
            return $this->fail('请选择要删除的数据');
        }
        $result = $this->logic->destroy($ids);
        if ($result) {
            return $this->success('删除成功');
        } else {
            return $this->fail('删除失败');
        }
    }

    /**
     * 邮件测试
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/configGroup/email",
        tags: ["配置分组"],
        summary: "邮件测试",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "email", type: "string", example: "test@example.com", description: "测试邮箱地址"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('系统设置修改', 'core:config:update')]
    public function email(Request $request): Response
    {
        $email = $request->input('email', '');
        if (empty($email)) {
            return $this->fail('请输入邮箱');
        }
        $subject = "测试邮件";
        $code = "9527";
        $content = "<h1>验证码：{code}</h1><p>这是一封测试邮件,请忽略</p>";
        $template = [
            'code' => $code
        ];
        $config = EmailService::getConfig();
        $model = SysMail::create([
            'gateway' => Arr::getConfigValue($config, 'Host'),
            'from' => Arr::getConfigValue($config, 'From'),
            'email' => $email,
            'code' => $code,
        ]);
        try {
            $result = EmailService::sendByTemplate($email, $subject, $content, $template);
            if (!empty($result)) {
                $model->status = 'failure';
                $model->response = $result;
                $model->save();
                return $this->fail('发送失败，请查看日志');
            } else {
                $model->status = 'success';
                $model->save();
                return $this->success([], '发送成功');
            }
        } catch (\Exception $e) {
            $model->status = 'failure';
            $model->response = $e->getMessage();
            $model->save();
            return $this->fail($e->getMessage());
        }
    }
}
