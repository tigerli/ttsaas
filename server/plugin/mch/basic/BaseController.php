<?php

namespace plugin\mch\basic;

use plugin\mch\app\cache\MchUserInfoCache;
use plugin\mch\exception\ApiException;

/**
 * 控制器基类（需要登录）
 */
class BaseController extends OpenController
{
    /**
     * 当前登陆商户用户信息
     */
    protected $mchUserInfo;

    /**
     * 当前登陆商户用户ID
     */
    protected $mchUserId;

    /**
     * 当前登陆商户用户账号
     */
    protected $mchUserName;

    /**
     * 当前登陆商户号
     */
    protected $mchNo;

    /**
     * 逻辑层注入
     */
    protected $logic;

    /**
     * 验证器注入
     */
    protected $validate;

    /**
     * 初始化
     */
    protected function init(): void
    {
        // 登录模式赋值
        $isLogin = request()->header('check_login', false);
        if ($isLogin) {
            $result = request()->header('check_mch_user');
            $this->mchUserId = $result['id'];
            $this->mchUserName = $result['username'];
            $this->mchUserInfo = MchUserInfoCache::getUserInfo($result['id']);
            $this->mchNo = $this->mchUserInfo['mch_no'] ?? '';

            // 用户数据传递给逻辑层
            $this->logic && $this->logic->init($this->mchUserInfo);
        }
    }

    /**
     * 验证器调用
     */
    protected function validate(string $scene, $data): bool
    {
        if ($this->validate) {
            if (!$this->validate->scene($scene)->check($data)) {
                throw new ApiException($this->validate->getError());
            }
        }
        return true;
    }
}
