<?php

declare(strict_types=1);

namespace plugin\admin\app\controller;

use OpenApi\Attributes as OA;
use support\Request;
use support\Response;
use support\SwaggerTrait;

/**
 * Admin 运营平台 API 文档
 */
#[OA\Info(
    title: '运营平台 API 文档',
    version: '1.0.0',
    description: '平台方管理后台接口',
    contact: new OA\Contact(name: 'Dev Team', email: 'admin@example.com')
)]
#[OA\Server(url: 'http://localhost:8787', description: '本地开发环境')]
#[OA\SecurityScheme(
    securityScheme: 'BearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'JWT Bearer Token，格式：Bearer {token}'
)]
class SwaggerController
{
    use SwaggerTrait;

    protected array $noNeedLogin = ['json', 'ui'];

    /**
     * 生成 OpenAPI JSON 文档（仅 dev/test 可访问）
     */
    public function json(Request $request): Response
    {
        if ($res = $this->forbidIfProd()) {
            return $res;
        }

        return $this->renderJson([
            realpath(base_path() . '/plugin/admin/app/controller'),
        ]);
    }

    /**
     * Swagger UI 页面（仅 dev/test 可访问）
     */
    public function ui(Request $request): Response
    {
        if ($res = $this->forbidIfProd()) {
            return $res;
        }

        return $this->renderUi('运营平台 API 文档', '/admin/swagger.json');
    }
}
