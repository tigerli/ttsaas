<?php
namespace plugin\admin\app\logic\mch;

use plugin\admin\basic\think\BaseLogic;
use plugin\admin\exception\ApiException;
use plugin\admin\app\model\mch\MchInfo;
use plugin\admin\app\model\mch\MchUser;
use plugin\admin\app\model\mch\MchUserAuth;
use support\think\Db;

/**
 * 商户信息表逻辑层
 */
class MchInfoLogic extends BaseLogic
{
    private const DEFAULT_AVATAR = 'http://127.0.0.1:8787/storage/default/avatar-default.png';

    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new MchInfo();
    }

    /**
     * 获取列表数据
     */
    public function getList($query): mixed
    {
        $data = parent::getList($query);
        if (isset($data['data']) && is_array($data['data'])) {
            $data['data'] = $this->appendMerchantStatus($this->appendLoginUsername($data['data']));
            return $data;
        }

        return is_array($data) ? $this->appendMerchantStatus($this->appendLoginUsername($data)) : $data;
    }

    /**
     * 读取商户详情
     */
    public function read($id): mixed
    {
        $model = parent::read($id);
        $data = $model->toArray();
        return $this->appendMerchantStatus($this->appendLoginUsername([$data]))[0] ?? $data;
    }

    /**
     * 获取商户管理员列表
     */
    public function getAdminUsers($id, int $page = 1, int $limit = 10): array
    {
        $mchInfo = MchInfo::findOrEmpty($id);
        if ($mchInfo->isEmpty()) {
            throw new ApiException('商户不存在');
        }

        $data = MchUser::where('mch_no', $mchInfo->mch_no)
            ->where('is_admin', 1)
            ->field('id,mch_no,username,realname,phone,email,avatar,is_admin,status,last_login_time,last_login_ip,create_time,update_time')
            ->order('id', 'asc')
            ->paginate($limit, false, ['page' => $page])
            ->toArray();

        $rows = $data['data'] ?? [];
        if (empty($rows)) {
            return $data;
        }

        $userIds = array_column($rows, 'id');
        $roleRows = Db::name('mch_user_role')
            ->alias('ur')
            ->join('mch_role r', 'ur.role_id = r.id')
            ->whereIn('ur.user_id', $userIds)
            ->field('ur.user_id,r.name')
            ->select()
            ->toArray();

        $roleMap = [];
        foreach ($roleRows as $role) {
            $roleMap[$role['user_id']][] = $role['name'];
        }

        foreach ($rows as &$admin) {
            $admin['is_initial'] = (int)$admin['id'] === (int)$mchInfo->init_user_id ? 1 : 0;
            $admin['role_names'] = implode('、', $roleMap[$admin['id']] ?? []);
        }
        unset($admin);

        $data['data'] = $rows;
        return $data;
    }

    /**
     * 添加商户
     * 涉及多表事务：mch_info + mch_user + mch_user_auth
     */
    public function add($data): mixed
    {
        return $this->transaction(function () use ($data) {
            $loginUsername = $data['login_username'] ?? '';
            if (empty($loginUsername)) {
                throw new ApiException('登录用户名不能为空');
            }

            $existAuth = MchUserAuth::where('identity_type', 'password')
                ->where('identifier', $loginUsername)
                ->find();
            if ($existAuth) {
                throw new ApiException('登录用户名已存在');
            }

            $existUser = MchUser::where('username', $loginUsername)->find();
            if ($existUser) {
                throw new ApiException('登录用户名已存在');
            }

            // 1. 生成商户号 (M + 当前时间戳)
            $mchNo = 'M' . time();
            
            $statusData = $this->buildStatusData($data, true);

            // 2. 插入商户基本信息
            $mchInfoData = [
                'mch_no' => $mchNo,
                'mch_name' => $data['mch_name'] ?? '',
                'mch_short_name' => $data['mch_short_name'] ?? '',
                'type' => $data['type'] ?? 1,
                'contact_name' => $data['contact_name'] ?? '',
                'contact_tel' => $data['contact_tel'] ?? '',
                'contact_email' => $data['contact_email'] ?? null,
                'state' => $statusData['state'],
                'expire_time' => $statusData['expire_time'],
                'disable_type' => $statusData['disable_type'],
                'disable_reason' => $statusData['disable_reason'],
                'disabled_at' => $statusData['disabled_at'],
                'enabled_at' => $statusData['enabled_at'],
                'remark' => $data['remark'] ?? null,
                'created_uid' => $this->adminInfo['id'] ?? 0,
                'created_by' => $this->adminInfo['username'] ?? '',
                'create_time' => date('Y-m-d H:i:s'),
            ];
            
            $mchInfo = MchInfo::create($mchInfoData);
            if (!$mchInfo) {
                throw new ApiException('商户信息创建失败');
            }

            // 4. 创建商户用户（管理员）
            // 检查手机号是否已存在
            if (!empty($data['contact_tel'])) {
                $existPhone = MchUser::where('mch_no', $mchNo)
                    ->where('phone', $data['contact_tel'])
                    ->find();
                if ($existPhone) {
                    throw new ApiException('手机号已存在');
                }
            }

            // 创建商户用户
            $password = $data['password'] ?? '123456'; // 默认密码
            $mchUser = MchUser::create([
                'mch_no' => $mchNo,
                'username' => $loginUsername,
                'realname' => $data['contact_name'] ?? '',
                'phone' => $data['contact_tel'] ?? '',
                'email' => $data['contact_email'] ?? null,
                'avatar' => self::DEFAULT_AVATAR,
                'user_no' => $mchNo, // 员工编号使用商户号
                'is_admin' => 1, // 商户管理员
                'status' => 1,
                'create_time' => date('Y-m-d H:i:s'),
            ]);

            if (!$mchUser) {
                throw new ApiException('商户用户创建失败');
            }

            // 5. 创建商户用户认证信息
            $credential = password_hash($password, PASSWORD_DEFAULT);
            
            MchUserAuth::create([
                'mch_user_id' => $mchUser->id,
                'identity_type' => 'password',
                'identifier' => $loginUsername,
                'credential' => $credential,
                'create_time' => date('Y-m-d H:i:s'),
            ]);

            // 6. 回写商户表的 init_user_id
            $mchInfo->init_user_id = $mchUser->id;
            $mchInfo->save();

            // 7. 初始化商户默认角色，并给初始管理员分配全量菜单权限
            $roleId = Db::name('mch_role')->insertGetId([
                'mch_no' => $mchNo,
                'name' => '商户管理员',
                'code' => 'mch_admin',
                'data_scope' => 1,
                'remark' => '商户侧默认管理员角色',
                'sort' => 100,
                'status' => 1,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            Db::name('mch_user_role')->insert([
                'user_id' => $mchUser->id,
                'role_id' => $roleId,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            // 新商户只给默认角色分配当前已授权应用范围内的菜单。
            $this->grantBasicApp($mchNo);
            $menuIds = $this->getAllowedMenuIds($mchNo);
            if (!empty($menuIds)) {
                $roleMenus = array_map(static fn ($menuId) => [
                    'role_id' => $roleId,
                    'menu_id' => $menuId,
                    'create_time' => date('Y-m-d H:i:s'),
                ], $menuIds);
                Db::name('mch_role_menu')->insertAll($roleMenus);
            }

            return $mchInfo;
        });
    }

    /**
     * 修改商户
     */
    public function edit($id, $data): mixed
    {
        return $this->transaction(function () use ($id, $data) {
            $mchInfo = MchInfo::find($id);
            if (!$mchInfo) {
                throw new ApiException('商户不存在');
            }

            $mchNo = $mchInfo->mch_no;

            // 商户状态变更为禁用时，清除该商户所有用户的登录缓存（通过更新登录时间实现）
            if (isset($data['state']) && $data['state'] == 0) {
                MchUser::where('mch_no', $mchNo)->update([
                    'last_login_time' => null, // 清除登录状态标识
                ]);
            }

            // 判断是否重置密码
            if (!empty($data['reset_pass'])) {
                // 获取商户管理员用户
                $adminUser = MchUser::where('mch_no', $mchNo)
                    ->where('is_admin', 1)
                    ->find();
                
                if ($adminUser) {
                    // 重置管理员密码
                    $newPassword = $data['new_password'] ?? '123456';
                    $credential = password_hash($newPassword, PASSWORD_DEFAULT);
                    
                    MchUserAuth::where('mch_user_id', $adminUser->id)
                        ->where('identity_type', 'password')
                        ->update([
                            'credential' => $credential,
                            'update_time' => date('Y-m-d H:i:s'),
                        ]);
                }
            }

            // 更新商户信息（不允许修改 type）
            $statusData = $this->buildStatusData($data, false, $mchInfo);
            $updateData = [
                'mch_name' => $data['mch_name'] ?? $mchInfo->mch_name,
                'mch_short_name' => $data['mch_short_name'] ?? $mchInfo->mch_short_name,
                'contact_name' => $data['contact_name'] ?? $mchInfo->contact_name,
                'contact_tel' => $data['contact_tel'] ?? $mchInfo->contact_tel,
                'contact_email' => $data['contact_email'] ?? $mchInfo->contact_email,
                'state' => $statusData['state'],
                'expire_time' => $statusData['expire_time'],
                'disable_type' => $statusData['disable_type'],
                'disable_reason' => $statusData['disable_reason'],
                'disabled_at' => $statusData['disabled_at'],
                'enabled_at' => $statusData['enabled_at'],
                'remark' => $data['remark'] ?? $mchInfo->remark,
                'update_time' => date('Y-m-d H:i:s'),
            ];

            return $mchInfo->save($updateData);
        });
    }

    /**
     * 删除商户
     * 级联删除多表数据
     */
    public function destroy($ids): bool
    {
        if (is_array($ids)) {
            if (count($ids) > 1) {
                throw new ApiException('禁止批量删除商户');
            }
            $id = $ids[0];
        } else {
            $id = $ids;
        }

        return $this->transaction(function () use ($id) {
            $mchInfo = MchInfo::find($id);
            if (!$mchInfo) {
                throw new ApiException('商户不存在');
            }

            $mchNo = $mchInfo->mch_no;

            // 1. 获取商户所有用户
            $users = MchUser::where('mch_no', $mchNo)->select();
            $userIds = $users->column('id');

            // 2. 删除用户认证信息
            if (!empty($userIds)) {
                MchUserAuth::whereIn('mch_user_id', $userIds)->delete();
            }

            // 删除商户应用授权
            Db::name('mch_app_auth')->where('mch_no', $mchNo)->delete();

            // 3. 删除用户角色关联
            if (!empty($userIds)) {
                Db::name('mch_user_role')->whereIn('user_id', $userIds)->delete();
            }

            // 4. 删除商户用户
            if (!empty($userIds)) {
                MchUser::destroy($userIds);
            }

            // 5. 删除商户
            return $mchInfo->delete();
        });
    }

    /**
     * 补充商户初始管理员登录名
     */
    private function appendLoginUsername(array $rows): array
    {
        $userIds = array_values(array_unique(array_filter(array_column($rows, 'init_user_id'))));
        if (empty($userIds)) {
            foreach ($rows as &$row) {
                $row['login_username'] = '';
            }
            unset($row);
            return $rows;
        }

        $users = MchUser::whereIn('id', $userIds)->field('id,username')->select()->toArray();
        $userMap = [];
        foreach ($users as $user) {
            $userMap[$user['id']] = $user['username'];
        }

        foreach ($rows as &$row) {
            $row['login_username'] = $userMap[$row['init_user_id'] ?? 0] ?? '';
        }
        unset($row);
        return $rows;
    }

    /**
     * 补充商户业务状态
     */
    private function appendMerchantStatus(array $rows): array
    {
        foreach ($rows as &$row) {
            $row['mch_status'] = $this->resolveMerchantStatus($row);
        }
        unset($row);
        return $rows;
    }

    /**
     * 计算商户业务状态
     */
    private function resolveMerchantStatus(array $row): string
    {
        if ((int)($row['state'] ?? 1) === 0) {
            return match ($row['disable_type'] ?? '') {
                'expired' => 'expired',
                'arrears' => 'arrears',
                default => 'disabled',
            };
        }

        if (!empty($row['expire_time']) && strtotime((string)$row['expire_time']) <= time()) {
            return 'expired';
        }

        return 'normal';
    }

    /**
     * 将前端业务状态转换为底层商户字段
     */
    private function buildStatusData(array $data, bool $isCreate = false, mixed $mchInfo = null): array
    {
        $now = date('Y-m-d H:i:s');
        $status = $data['mch_status'] ?? null;
        if (!$status) {
            $status = $isCreate ? 'normal' : $this->resolveMerchantStatus($mchInfo->toArray());
        }

        $oldState = $mchInfo ? (int)$mchInfo->state : 1;
        $state = $status === 'normal' ? 1 : 0;
        $expireTime = array_key_exists('expire_time', $data)
            ? (empty($data['expire_time']) ? null : $data['expire_time'])
            : ($mchInfo->expire_time ?? null);

        if ($status === 'expired' && empty($expireTime)) {
            $expireTime = $now;
        }

        if ($status === 'normal' && !empty($expireTime) && strtotime((string)$expireTime) <= time()) {
            $expireTime = null;
        }

        $disableType = match ($status) {
            'expired' => 'expired',
            'arrears' => 'arrears',
            'disabled' => 'manual',
            default => null,
        };

        $disableReason = match ($status) {
            'expired' => $data['disable_reason'] ?? ($mchInfo->disable_reason ?? '商户已到期，请联系管理员'),
            'arrears' => $data['disable_reason'] ?? ($mchInfo->disable_reason ?? '商户欠费停用，请联系管理员'),
            'disabled' => $data['disable_reason'] ?? ($mchInfo->disable_reason ?? '商户已被禁用'),
            default => null,
        };

        return [
            'state' => $state,
            'expire_time' => $expireTime,
            'disable_type' => $disableType,
            'disable_reason' => $disableReason,
            'disabled_at' => ($oldState !== 0 && $state === 0) ? $now : ($mchInfo->disabled_at ?? ($state === 0 ? $now : null)),
            'enabled_at' => ($oldState === 0 && $state === 1) ? $now : ($mchInfo->enabled_at ?? ($state === 1 ? $now : null)),
        ];
    }

    /**
     * 默认授权基础应用。
     */
    private function grantBasicApp(string $mchNo): void
    {
        $app = Db::name('sys_app')
            ->whereNull('delete_time')
            ->where('app_code', 'basic')
            ->find();
        if (!$app) {
            return;
        }

        $exists = Db::name('mch_app_auth')
            ->where('mch_no', $mchNo)
            ->where('app_id', $app['id'])
            ->find();
        if ($exists) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        Db::name('mch_app_auth')->insert([
            'mch_no' => $mchNo,
            'app_id' => $app['id'],
            'status' => 1,
            'start_time' => $now,
            'expire_time' => null,
            'remark' => '新商户默认授权基础应用',
            'created_by' => $this->adminInfo['id'] ?? null,
            'updated_by' => null,
            'create_time' => $now,
            'update_time' => $now,
            'delete_time' => null,
        ]);
    }

    private function getAllowedMenuIds(string $mchNo): array
    {
        $publicIds = Db::name('mch_menu')
            ->where('status', 1)
            ->where('is_public', 1)
            ->whereNull('delete_time')
            ->column('id');

        $authorizedIds = $this->getAuthorizedMenuIds($mchNo);
        $ids = array_unique(array_map('intval', array_merge($publicIds, $authorizedIds)));
        if (empty($ids)) {
            return [];
        }

        return $this->withParentMenuIds($ids);
    }

    private function getAuthorizedMenuIds(string $mchNo): array
    {
        $now = date('Y-m-d H:i:s');
        $rows = Db::table('mch_app_auth')
            ->alias('aa')
            ->join('sys_app app', 'app.id = aa.app_id')
            ->join('sys_app_mch_menu am', 'am.app_id = aa.app_id')
            ->where('aa.mch_no', $mchNo)
            ->where('aa.status', 1)
            ->where('app.status', 1)
            ->whereNull('aa.delete_time')
            ->whereNull('app.delete_time')
            ->where(function ($query) use ($now) {
                $query->whereNull('aa.start_time')->whereOr('aa.start_time', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('aa.expire_time')->whereOr('aa.expire_time', '>', $now);
            })
            ->distinct(true)
            ->column('am.mch_menu_id');

        return array_map('intval', $rows);
    }

    private function withParentMenuIds(array $ids): array
    {
        $allIds = $ids;
        $currentIds = $ids;

        while (!empty($currentIds)) {
            $parentIds = Db::name('mch_menu')
                ->where('status', 1)
                ->where('id', 'in', $currentIds)
                ->where('parent_id', '>', 0)
                ->column('parent_id');
            $parentIds = array_diff(array_unique(array_map('intval', $parentIds)), $allIds);
            if (empty($parentIds)) {
                break;
            }
            $allIds = array_merge($allIds, $parentIds);
            $currentIds = $parentIds;
        }

        return array_values(array_unique($allIds));
    }
}
