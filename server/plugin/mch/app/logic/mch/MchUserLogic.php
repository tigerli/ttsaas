<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: your name
// +----------------------------------------------------------------------
namespace plugin\mch\app\logic\mch;

use plugin\mch\basic\think\BaseLogic;
use plugin\mch\app\model\mch\MchUser;
use plugin\mch\app\model\mch\MchUserAuth;
use plugin\mch\app\model\mch\MchUserRole;
use plugin\mch\app\cache\MchUserInfoCache;
use plugin\mch\exception\ApiException;
use support\think\Db;
use Tinywan\Jwt\JwtToken;
use Webman\Event\Event;

/**
 * 商户用户逻辑类
 */
class MchUserLogic extends BaseLogic
{
    private const DEFAULT_AVATAR = 'http://127.0.0.1:8787/storage/default/avatar-default.png';

    /**
     * 构造函数
     */
    public function __construct()
    {
        $this->model = new MchUser();
    }

    /**
     * 初始化
     * @param mixed $user
     */
    public function init($user): void
    {
        parent::init($user);
    }

    /**
     * 商户用户登录
     * @param string $username
     * @param string $password
     * @param string $type
     * @return array
     */
    public function login(string $username, string $password, string $type): array
    {
        // 查询用户认证信息
        $auth = (new MchUserAuth())
            ->where('identity_type', 'password')
            ->where('identifier', $username)
            ->findOrEmpty();

        // 用户不存在或凭证为空时，统一返回账号或密码错误
        if ($auth->isEmpty() || empty($auth['credential'])) {
            $this->recordLogin($username, '', 2, '账号或密码错误，请重新输入!');
            throw new ApiException('账号或密码错误，请重新输入!');
        }

        // 查询用户信息
        $user = $this->model->find($auth['mch_user_id']);
        if (!$user) {
            $this->recordLogin($username, '', 2, '用户不存在');
            throw new ApiException('用户不存在');
        }

        // 验证密码
        if (!password_verify($password, $auth['credential'])) {
            $this->recordLogin($username, (string)$user['mch_no'], 2, '账号或密码错误，请重新输入!');
            throw new ApiException('账号或密码错误，请重新输入!');
        }

        // 检查用户状态
        if ($user['status'] != 1) {
            $this->recordLogin($username, (string)$user['mch_no'], 2, '您已被禁止登录!');
            throw new ApiException('您已被禁止登录!');
        }

        try {
            $this->assertMerchantAvailable($user['mch_no']);
        } catch (ApiException $e) {
            $this->recordLogin($username, (string)$user['mch_no'], 2, $e->getMessage());
            throw $e;
        }

        // 更新登录信息
        $user->last_login_time = date('Y-m-d H:i:s');
        $user->last_login_ip = request()->getRealIp();
        $user->save();

        // 缓存用户信息
        MchUserInfoCache::setUserInfo($user['id'], $user->toArray());

        // 生成 JWT Token
        $access_exp = config('plugin.mch.sys_cache.access_exp', 3 * 3600);
        $token = JwtToken::generateToken([
            'access_exp' => $access_exp,
            'id' => $user['id'],
            'username' => $user['username'],
            'mch_no' => $user['mch_no'],
            'type' => $type,
            'plat' => 'mch',
        ]);

        $this->recordLogin($username, (string)$user['mch_no'], 1, '登录成功');

        return $token;
    }

    private function recordLogin(string $username, string $mchNo, int $status, string $message): void
    {
        Event::emit('mch.user.login', compact('username', 'mchNo', 'status', 'message') + ['mch_no' => $mchNo]);
    }

    /**
     * 检查商户是否允许登录
     */
    public function assertMerchantAvailable(string $mchNo): void
    {
        $mchInfo = Db::name('mch_info')
            ->where('mch_no', $mchNo)
            ->whereNull('delete_time')
            ->find();

        if (!$mchInfo) {
            throw new ApiException('商户不存在或已删除');
        }

        if ((int)$mchInfo['state'] !== 1) {
            throw new ApiException($this->getDisableMessage($mchInfo));
        }

        if (!empty($mchInfo['expire_time']) && strtotime($mchInfo['expire_time']) <= time()) {
            throw new ApiException('商户已到期，请联系管理员');
        }
    }

    /**
     * 获取商户停用提示
     */
    private function getDisableMessage(array $mchInfo): string
    {
        if (!empty($mchInfo['disable_reason'])) {
            return $mchInfo['disable_reason'];
        }

        return match ($mchInfo['disable_type'] ?? '') {
            'expired' => '商户已到期，请联系管理员',
            'arrears' => '商户欠费停用，请联系管理员',
            default => '商户已被禁用',
        };
    }

    /**
     * 获取用户完整信息
     * @param mixed $id
     * @return array
     */
    public function getUser($id): array
    {
        $user = $this->getScopedUser($id);
        $data = $user->hidden(['password'])->toArray();
        $data['roleList'] = $user->roles->toArray() ?: [];
        return $data;
    }

    /**
     * 获取用户详情（别名）
     * @param mixed $id
     * @return array
     */
    public function getDetail($id): array
    {
        return $this->getUser($id);
    }

    /**
     * 获取用户列表
     * @param array $where
     * @param string $order
     * @return array
     */
    public function getUserList(array $where = [], string $order = 'create_time desc'): array
    {
        $query = $this->model->where($where);
        $list = $query->order($order)->select()->toArray();

        // 获取用户的角色
        foreach ($list as &$item) {
            $roleIds = (new MchUserRole())
                ->where('user_id', $item['id'])
                ->column('role_id');
            $item['role_ids'] = $roleIds;
        }

        return $list;
    }

    /**
     * 新增用户
     * @param array $data
     * @return bool
     */
    public function add(array $data): bool
    {
        // 检查用户名是否存在
        $existUser = (new MchUserAuth())
            ->where('identity_type', 'password')
            ->where('identifier', $data['username'])
            ->find();

        if ($existUser) {
            throw new ApiException('用户名已存在');
        }

        // 加密密码
        $password = $data['password'] ?? '123456';
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // 创建用户
        $user = new MchUser();
        $user->mch_no = $data['mch_no'];
        $user->username = $data['username'];
        $user->realname = $data['realname'] ?? $data['username'];
        $user->phone = $data['phone'] ?? '';
        $user->email = $data['email'] ?? '';
        $user->avatar = empty($data['avatar']) ? self::DEFAULT_AVATAR : $data['avatar'];
        $user->user_no = $data['user_no'] ?? null;
        $user->is_admin = 0;
        $user->status = $data['status'] ?? 1;
        $user->create_time = date('Y-m-d H:i:s');
        $user->save();

        // 创建认证信息
        $auth = new MchUserAuth();
        $auth->mch_user_id = $user->id;
        $auth->identity_type = 'password';
        $auth->identifier = $data['username'];
        $auth->credential = $hashedPassword;
        $auth->create_time = date('Y-m-d H:i:s');
        $auth->save();

        // 分配角色
        if (!empty($data['role_ids'])) {
            foreach ($data['role_ids'] as $roleId) {
                $userRole = new MchUserRole();
                $userRole->user_id = $user->id;
                $userRole->role_id = $roleId;
                $userRole->save();
            }
        }

        return true;
    }

    /**
     * 编辑用户
     * @param mixed $id
     * @param array $data
     * @return bool
     */
    public function edit($id, array $data): bool
    {
        $user = $this->getScopedUser($id);

        // 更新用户信息
        if (isset($data['realname'])) {
            $user->realname = $data['realname'];
        }
        if (isset($data['phone'])) {
            $user->phone = $data['phone'];
        }
        if (isset($data['email'])) {
            $user->email = $data['email'];
        }
        if (array_key_exists('avatar', $data)) {
            $user->avatar = empty($data['avatar']) ? self::DEFAULT_AVATAR : $data['avatar'];
        }
        if (isset($data['status'])) {
            $user->status = $data['status'];
        }
        $user->save();

        // 更新角色
        if (isset($data['role_ids'])) {
            // 删除旧角色
            (new MchUserRole())->where('user_id', $id)->delete();

            // 添加新角色
            foreach ($data['role_ids'] as $roleId) {
                $userRole = new MchUserRole();
                $userRole->user_id = $id;
                $userRole->role_id = $roleId;
                $userRole->save();
            }
        }

        // 更新密码
        if (!empty($data['password'])) {
            $auth = (new MchUserAuth())
                ->where('mch_user_id', $id)
                ->where('identity_type', 'password')
                ->find();

            if ($auth) {
                $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
                $auth->credential = $hashedPassword;
                $auth->update_time = date('Y-m-d H:i:s');
                $auth->save();
            }
        }

        return true;
    }

    /**
     * 删除用户
     * @param mixed $id
     * @return bool
     */
    public function del($id): bool
    {
        $user = $this->getScopedUser($id);

        // 删除用户
        $user->delete();

        // 删除认证信息
        (new MchUserAuth())->where('mch_user_id', $id)->delete();

        // 删除角色关联
        (new MchUserRole())->where('user_id', $id)->delete();

        return true;
    }

    /**
     * 重置密码
     * @param int $userId
     * @param string $newPassword
     * @return bool
     */
    public function resetPassword(int $userId, string $newPassword = '123456'): bool
    {
        $this->getScopedUser($userId);

        $auth = (new MchUserAuth())
            ->where('mch_user_id', $userId)
            ->where('identity_type', 'password')
            ->find();

        if (!$auth) {
            throw new ApiException('用户认证信息不存在');
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $auth->credential = $hashedPassword;
        $auth->update_time = date('Y-m-d H:i:s');
        $auth->save();

        return true;
    }

    private function getScopedUser($id): MchUser
    {
        $query = $this->model->where('id', $id);
        $mchNo = $this->adminInfo['mch_no'] ?? null;
        if ($mchNo) {
            $query->where('mch_no', $mchNo);
        }

        $user = $query->findOrEmpty();
        if ($user->isEmpty()) {
            throw new ApiException('用户不存在');
        }

        return $user;
    }
}
