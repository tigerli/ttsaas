<?php

namespace plugin\admin\app\controller;

use support\Request;
use support\Response;
use OpenApi\Attributes as OA;
use plugin\admin\utils\Captcha;
use plugin\admin\basic\BaseController;
use plugin\admin\app\logic\sys\SysUserLogic;

#[OA\Tag(name: "登录认证", description: "管理员登录、验证码等接口")]
class LoginController extends BaseController
{

    /**
     * 不需要登录的方法
     */
    protected array $noNeedLogin = ['captcha', 'login'];


    #[OA\Get(
        path: "/admin/captcha",
        tags: ["登录认证"],
        summary: "获取图形验证码",
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function captcha(): Response
    {
        $captcha = new Captcha();
        $result = $captcha->imageCaptcha();
        if ($result['result'] !== 1) {
            return $this->fail($result['message']);
        }
        return $this->success($result);
    }


    #[OA\Post(
        path: "/admin/login",
        tags: ["登录认证"],
        summary: "管理员登录",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "username", type: "string", example: "admin", description: "管理员账号"),
                    new OA\Property(property: "password", type: "string", example: "admin123", description: "管理员密码"),
                    new OA\Property(property: "type", type: "integer", example: 1, description: "登录类型"),
                    new OA\Property(property: "code", type: "string", example: "1234", description: "验证码"),
                    new OA\Property(property: "uuid", type: "string", example: "uuid", description: "验证码uuid")
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "登录成功")]
    )]
    public function login(Request $request): Response
    {
        $username = $request->post('username', '');
        $password = $request->post('password', '');
        $type = $request->post('type', 'pc');

        $code = $request->post('code', '');
        $uuid = $request->post('uuid', '');
        // 开发环境下输入 1234 免去验证码校验
        $isDev = config('app.debug', false);
        if (!$isDev || $code !== '1234') {
            $captcha = new Captcha();
            if (!$captcha->checkCaptcha($uuid, $code)) {
                return $this->fail('验证码错误');
            }
        }
        $logic = new SysUserLogic();
        $data = $logic->login($username, $password, $type);
        return $this->success($data);
    }
}
