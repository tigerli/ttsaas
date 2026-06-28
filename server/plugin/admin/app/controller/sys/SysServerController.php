<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\app\controller\sys;

use OpenApi\Attributes as OA;
use plugin\admin\service\Permission;
use plugin\admin\basic\BaseController;
use plugin\admin\utils\ServerMonitor;
use support\think\Cache;
use support\Request;
use support\Response;
use Webman\ThinkCache\Driver;

/**
 * 邮件记录控制器
 */
#[OA\Tag(name: "服务监控", description: "服务器监控和缓存管理")]
class SysServerController extends BaseController
{
    /**
     * 构造
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/server/monitor",
        tags: ["服务监控"],
        summary: "服务监控",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('服务监控', 'core:server:monitor')]
    public function monitor(Request $request): Response
    {
        $service = new ServerMonitor();
        return $this->success([
            'memory' => $service->getMemoryInfo(),
            'disk' => $service->getDiskInfo(),
            'phpEnv' => $service->getPhpAndEnvInfo(),
        ]);
    }

    /**
     * 数据列表
     * @param Request $request
     * @return Response
     */
    #[OA\Get(
        path: "/admin/sys/server/cache",
        tags: ["服务监控"],
        summary: "缓存信息",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('缓存信息', 'core:server:cache')]
    public function cache(Request $request): Response
    {
        $menu_cache = config('plugin.admin.sys_cache.menu_cache', []);
        $button_cache = config('plugin.admin.sys_cache.button_cache', []);
        $config_cache = config('plugin.admin.sys_cache.config_cache', []);
        $dict_cache = config('plugin.admin.sys_cache.dict_cache', []);
        $reflection_cache = config('plugin.admin.sys_cache.reflection_cache', []);

        $driver = Cache::store();

        return $this->success([
            'menu_cache' => $this->formatCacheInfo($driver, $menu_cache),
            'button_cache' => $this->formatCacheInfo($driver, $button_cache),
            'config_cache' => $this->formatCacheInfo($driver, $config_cache),
            'dict_cache' => $this->formatCacheInfo($driver, $dict_cache),
            'reflection_cache' => $this->formatCacheInfo($driver, $reflection_cache),
        ]);
    }

    /**
     * 获取缓存标签的 key 数量和估算大小
     */
    private function formatCacheInfo(Driver $driver, array $config): array
    {
        $tagName = $config['tag'] ?? '';
        $result = $config;
        $result['count'] = 0;
        $result['size'] = '0 B';

        if (!empty($tagName)) {
            $tagItems = $driver->getTagItems($tagName);

            $totalSize = 0;
            foreach ($tagItems as $key) {
                $value = $driver->get($key);
                if ($value !== null) {
                    $totalSize += strlen(serialize($value));
                }
            }

            if (!in_array($tagName, $tagItems, true)) {
                $directValue = $driver->get($tagName);
                if ($directValue !== null) {
                    $tagItems[] = $tagName;
                    $totalSize += strlen(serialize($directValue));
                }
            }

            $result['count'] = count($tagItems);
            $result['size'] = $this->formatBytes($totalSize);
        }

        return $result;
    }

    /**
     * 格式化字节为可读格式
     */
    private function formatBytes($bytes, int $precision = 2): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $base = log($bytes, 1024);
        $suffixes = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB'];
        $class = min((int)floor($base), count($suffixes) - 1);
        return sprintf("%.{$precision}f", $bytes / pow(1024, $class)) . ' ' . $suffixes[$class];
    }

    /**
     * 删除数据
     * @param Request $request
     * @return Response
     */
    #[OA\Post(
        path: "/admin/sys/server/clear",
        tags: ["服务监控"],
        summary: "清除缓存",
        security: [["BearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "tag", type: "string", example: "menu_cache", description: "缓存标签名"),
                ]
            )
        ),
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('缓存数据清理', 'core:server:clear')]
    public function clear(Request $request): Response
    {
        $tag = $request->input('tag', '');
        if (empty($tag)) {
            return $this->fail('请选择要删除的缓存');
        }
        Cache::tag($tag)->clear();
        Cache::delete($tag);
        return $this->success('删除成功');
    }
}
