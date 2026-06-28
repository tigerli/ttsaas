<?php
namespace plugin\mch\basic;

use support\Request;
use support\Response;

/**
 * 开放控制器基类（无需登录即可访问）
 */
class OpenController
{
    /**
     * 构造方法
     * @access public
     */
    public function __construct()
    {
        // 控制器初始化
        $this->init();
    }

    /**
     * 成功返回json内容
     * @param array|string $data
     * @param string $msg
     * @param int $option
     * @return Response
     */
    public function success(array | string $data = [], string $msg = 'success', int $option = JSON_UNESCAPED_UNICODE): Response
    {
        if (is_string($data)) {
            $msg = $data;
        }
        return json(['code' => 200, 'message' => $msg, 'data' => $data], $option);
    }

    /**
     * 失败返回json内容
     * @param string $msg
     * @return Response
     */
    public function fail(string $msg = 'fail'): Response
    {
        return json(['code' => 400, 'message' => $msg]);
    }

    /**
     * 初始化
     */
    protected function init(): void
    {
        // TODO
    }
}
