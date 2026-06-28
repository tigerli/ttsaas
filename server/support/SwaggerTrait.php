<?php

declare(strict_types=1);

namespace support;

use OpenApi\Generator;
use support\Response;

/**
 * Swagger 文档控制器公共逻辑
 *
 * 每个插件（admin/mch）各有一个 SwaggerController，通过该 trait 复用
 * JSON 生成和 UI 渲染逻辑。同时提供环境隔离：仅 dev/test 可访问。
 */
trait SwaggerTrait
{
    /**
     * 判断是否为生产环境
     */
    private function isProdEnv(): bool
    {
        $env = strtolower(getenv('APP_ENV') ?: 'dev');
        return in_array($env, ['prod', 'production'], true);
    }

    /**
     * 生产环境拒绝访问
     */
    private function forbidIfProd(): ?Response
    {
        if ($this->isProdEnv()) {
            return response('', 404);
        }
        return null;
    }

    /**
     * 生成 OpenAPI JSON 文档
     *
     * @param string[] $scanPaths 需要扫描的控制器目录绝对路径列表
     */
    private function renderJson(array $scanPaths): Response
    {
        $generator = new Generator();
        $openapi   = $generator->generate($scanPaths);

        return response(
            $openapi->toJson(JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            200,
            ['Content-Type' => 'application/json']
        );
    }

    /**
     * 渲染 Swagger UI 页面
     *
     * @param string $title   HTML 页面标题
     * @param string $jsonUrl JSON 文档的 URL 路径（例如 /admin/swagger.json）
     */
    private function renderUi(string $title, string $jsonUrl): Response
    {
        $html = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>{$title}</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <style>
        html { box-sizing: border-box; overflow: -moz-scrollbars-vertical; overflow-y: scroll; }
        *, *:before, *:after { box-sizing: inherit; }
        .topbar { display: none; }
    </style>
</head>
<body>
    <div id="swagger-ui"></div>
    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = function() {
            SwaggerUIBundle({
                url: '{$jsonUrl}',
                dom_id: '#swagger-ui',
                deepLinking: true,
                presets: [SwaggerUIBundle.presets.apis, SwaggerUIStandalonePreset],
                plugins: [SwaggerUIBundle.plugins.DownloadUrl],
                layout: "StandaloneLayout",
                docExpansion: "list",
                filter: true,
                displayRequestDuration: true,
                tryItOutEnabled: true
            });
        };
    </script>
</body>
</html>
HTML;

        return response($html, 200, ['Content-Type' => 'text/html; charset=utf-8']);
    }
}
