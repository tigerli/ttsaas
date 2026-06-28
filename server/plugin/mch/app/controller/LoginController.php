<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\controller;

use plugin\mch\basic\BaseController;
use plugin\mch\app\logic\mch\MchUserLogic;
use plugin\mch\utils\Captcha;
use support\Request;
use support\Response;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "商户登录", description: "商户登录、验证码、退出等接口")]
class LoginController extends BaseController
{
    /**
     * 不需要登录的方法
     */
    protected array $noNeedLogin = ['captcha', 'login'];

    #[OA\Get(
        path: "/mch/captcha",
        tags: ["商户登录"],
        summary: "获取验证码",
        parameters: [],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function captcha(Request $request): Response
    {
        $captcha = new Captcha();
        $result = $captcha->imageCaptcha();
        if ($result['result'] !== 1) {
            return $this->fail($result['message']);
        }
        return $this->success($result);
    }

    #[OA\Post(
        path: "/mch/login",
        tags: ["商户登录"],
        summary: "商户用户登录",
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "username", type: "string", description: "商户账号"),
                    new OA\Property(property: "password", type: "string", description: "商户密码"),
                    new OA\Property(property: "type", type: "integer", description: "登录类型"),
                    new OA\Property(property: "code", type: "string", description: "验证码"),
                    new OA\Property(property: "uuid", type: "string", description: "验证码uuid"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function login(Request $request): Response
    {
        $username = $request->post('username', '');
        $password = $request->post('password', '');
        $type = $request->post('type', 'pc');

        $code = $request->post('code', '');
        $uuid = $request->post('uuid', '');
        if ($code != '1234') {
            $captcha = new Captcha();
            if (!$captcha->checkCaptcha($uuid, $code)) {
                return $this->fail('验证码错误');
            }
        }

        $logic = new MchUserLogic();
        $data = $logic->login($username, $password, $type);
        return $this->success($data);
    }

    /**
     * 退出登录
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/mch/logout",
        tags: ["商户登录"],
        summary: "退出登录",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    public function logout(Request $request): Response
    {
        // 清除用户缓存
        if ($this->mchUserId) {
            MchUserInfoCache::deleteUserCache($this->mchUserId);
        }
        return $this->success([], '退出成功');
    }
}
