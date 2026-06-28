<?php

declare(strict_types=1);

namespace plugin\mch\app\middleware;

use plugin\mch\exception\ApiException;
use Webman\Http\Request;
use Webman\Http\Response;
use Webman\MiddlewareInterface;

/**
 * 商户平台维护模式中间件
 */
class MaintenanceMode implements MiddlewareInterface
{
    public function process(Request $request, callable $handler): Response
    {
        $config = $this->getMaintenanceConfig();
        if (($config['maintenance_enable'] ?? '0') !== '1') {
            return $handler($request);
        }

        $message = trim((string)($config['maintenance_message'] ?? '系统维护中，请稍后再试'));
        $contact = trim((string)($config['maintenance_contact'] ?? ''));
        if ($contact !== '') {
            $message .= '，' . $contact;
        }
        throw new ApiException($message ?: '系统维护中，请稍后再试', 503);
    }

    /**
     * 系统配置表读取出来是列表，这里转换成 key => value。
     */
    private function getMaintenanceConfig(): array
    {
        $rows = function_exists('getConfigGroup') ? getConfigGroup('maintenance_config') : [];
        $config = [];
        foreach ($rows as $row) {
            if (!isset($row['key'])) {
                continue;
            }
            $config[$row['key']] = $row['value'] ?? null;
        }
        return $config;
    }
}
