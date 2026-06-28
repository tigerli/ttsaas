<?php

namespace plugin\mch\app\controller\mch;

use OpenApi\Attributes as OA;
use plugin\mch\app\service\Permission;
use plugin\mch\basic\BaseController;
use support\Request;
use support\Response;
use support\think\Db;

/**
 * 商户资料控制器
 */
#[OA\Tag(name: "商户资料", description: "当前商户资料接口")]
class MchInfoController extends BaseController
{
    #[OA\Get(
        path: "/mch/mchInfo/profile",
        tags: ["商户资料"],
        summary: "获取当前商户资料",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户资料读取', 'mch:MchInfo:profile')]
    public function profile(Request $request): Response
    {
        $detail = Db::table('mch_info')
            ->field([
                'mch_no',
                'mch_name',
                'mch_short_name',
                'type',
                'contact_name',
                'contact_tel',
                'contact_email',
                'state',
                'expire_time',
                'disable_reason',
                'remark',
                'create_time',
                'update_time',
            ])
            ->where('mch_no', $this->mchNo)
            ->whereNull('delete_time')
            ->find();

        if (!$detail) {
            return $this->fail('商户资料不存在');
        }

        $detail['is_expired'] = !empty($detail['expire_time']) && strtotime($detail['expire_time']) <= time();
        $detail['expire_label'] = empty($detail['expire_time']) ? '长期有效' : $detail['expire_time'];

        return $this->success($detail);
    }

    #[OA\Get(
        path: "/mch/mchInfo/appAuth",
        tags: ["商户资料"],
        summary: "获取当前商户应用授权",
        security: [["BearerAuth" => []]],
        responses: [new OA\Response(response: 200, description: "成功")]
    )]
    #[Permission('商户资料读取', 'mch:MchInfo:profile')]
    public function appAuth(Request $request): Response
    {
        $now = date('Y-m-d H:i:s');
        $rows = Db::table('mch_app_auth')
            ->alias('auth')
            ->join('sys_app app', 'app.id = auth.app_id')
            ->field([
                'app.id',
                'app.app_code',
                'app.app_name',
                'app.icon',
                'app.description',
                'app.status as app_status',
                'auth.status as auth_status',
                'auth.start_time',
                'auth.expire_time',
                'auth.remark',
                'auth.create_time',
            ])
            ->where('auth.mch_no', $this->mchNo)
            ->whereNull('auth.delete_time')
            ->whereNull('app.delete_time')
            ->order('app.sort', 'desc')
            ->order('app.id', 'asc')
            ->select()
            ->toArray();

        foreach ($rows as &$row) {
            $row['status_info'] = $this->resolveAppAuthStatus($row, $now);
            $row['expire_label'] = empty($row['expire_time']) ? '长期有效' : $row['expire_time'];
        }
        unset($row);

        return $this->success($rows);
    }

    private function resolveAppAuthStatus(array $row, string $now): array
    {
        if ((int)($row['app_status'] ?? 0) !== 1) {
            return ['value' => 'app_disabled', 'label' => '应用停用', 'type' => 'danger'];
        }

        if ((int)($row['auth_status'] ?? 0) !== 1) {
            return ['value' => 'disabled', 'label' => '授权停用', 'type' => 'danger'];
        }

        if (!empty($row['start_time']) && $row['start_time'] > $now) {
            return ['value' => 'pending', 'label' => '未开始', 'type' => 'warning'];
        }

        if (!empty($row['expire_time']) && $row['expire_time'] <= $now) {
            return ['value' => 'expired', 'label' => '已过期', 'type' => 'danger'];
        }

        return ['value' => 'normal', 'label' => '正常', 'type' => 'success'];
    }
}
