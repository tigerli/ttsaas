<?php

namespace plugin\admin\app\controller\mch;

use OpenApi\Attributes as OA;
use plugin\admin\app\logic\mch\MchLoginLogLogic;
use plugin\admin\app\logic\mch\MchOperLogLogic;
use plugin\admin\basic\BaseController;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

/**
 * 商户日志控制器
 */
#[OA\Tag(name: "商户管理-商户日志", description: "商户登录日志和操作日志")]
class MchLogController extends BaseController
{
    #[Permission('商户登录日志列表', 'mch:login-log:index')]
    public function getLoginLogPageList(Request $request): Response
    {
        $where = $request->more([
            ['mch_no', ''],
            ['username', ''],
            ['ip', ''],
            ['status', ''],
            ['login_time', ''],
        ]);
        $logic = new MchLoginLogLogic();
        $query = $logic->search($where);
        return $this->success($logic->getList($query));
    }

    #[Permission('商户登录日志删除', 'mch:login-log:delete')]
    public function deleteLoginLog(Request $request): Response
    {
        $ids = $request->input('ids', '');
        if (empty($ids)) {
            return $this->fail('参数错误，请检查');
        }
        $logic = new MchLoginLogLogic();
        $logic->destroy($ids);
        return $this->success('删除成功');
    }

    #[Permission('商户操作日志列表', 'mch:oper-log:index')]
    public function getOperLogPageList(Request $request): Response
    {
        $where = $request->more([
            ['mch_no', ''],
            ['username', ''],
            ['service_name', ''],
            ['router', ''],
            ['ip', ''],
            ['create_time', ''],
        ]);
        $logic = new MchOperLogLogic();
        $query = $logic->search($where);
        return $this->success($logic->getList($query));
    }

    #[Permission('商户操作日志删除', 'mch:oper-log:delete')]
    public function deleteOperLog(Request $request): Response
    {
        $ids = $request->input('ids', '');
        if (empty($ids)) {
            return $this->fail('参数错误，请检查');
        }
        $logic = new MchOperLogLogic();
        $logic->destroy($ids);
        return $this->success('删除成功');
    }
}
