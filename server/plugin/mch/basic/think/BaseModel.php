<?php
namespace plugin\mch\basic\think;

use support\think\Model;
use think\model\concern\SoftDelete;
use plugin\mch\basic\contracts\ModelInterface;
use plugin\mch\app\cache\MchUserInfoCache;

/**
 * ThinkORM 模型基类
 */
class BaseModel extends Model implements ModelInterface
{
    use SoftDelete;

    /**
     * 删除时间字段
     * @var string
     */
    protected $deleteTime = 'delete_time';

    /**
     * 创建时间字段
     * @var string
     */
    protected $createTime = 'create_time';

    /**
     * 更新时间字段
     * @var string
     */
    protected $updateTime = 'update_time';

    /**
     * 隐藏字段
     * @var array
     */
    protected $hidden = ['delete_time'];

    /**
     * 只读字段
     * @var array
     */
    protected $readonly = ['created_by', 'create_time'];

    /**
     * 启用商户数据隔离
     * @var bool
     */
    protected $merchantScope = false;

    /**
     * 商户号字段名
     * @var string
     */
    protected $mchField = 'mch_no';

    /**
     * 获取表名
     * @return string
     */
    public function getTableName(): string
    {
        return $this->getTable();
    }

    /**
     * 获取主键名
     * @return string
     */
    public function getPrimaryKeyName(): string
    {
        return $this->getPk();
    }

    /**
     * 创建时间范围搜索
     * @param $query
     * @param $value
     */
    public function searchCreateTimeAttr($query, $value)
    {
        if (is_array($value)) {
            $query->whereBetween('create_time', $value);
        } else {
            $query->where('create_time', '=', $value);
        }
    }

    /**
     * 更新时间范围搜索
     * @param mixed $query
     * @param mixed $value
     */
    public function searchUpdateTimeAttr($query, $value)
    {
        if (is_array($value)) {
            $query->whereBetween('update_time', $value);
        } else {
            $query->where('update_time', '=', $value);
        }
    }

    /**
     * 新增前事件
     * @param Model $model
     * @return void
     */
    public static function onBeforeInsert($model): void
    {
        $info = getCurrentInfo();
        $info && $model->setAttr('created_by', $info['id']);

        // 自动设置商户号
        if ($model->merchantScope && empty($model->getData($model->mchField))) {
            $mchNo = static::getCurrentMchNo();
            $mchNo && $model->setAttr($model->mchField, $mchNo);
        }
    }

    /**
     * 写入前事件
     * @param Model $model
     * @return void
     */
    public static function onBeforeWrite($model): void
    {
        $info = getCurrentInfo();
        $info && $model->setAttr('updated_by', $info['id']);
    }

    /**
     * 查询前事件 - 自动添加商户数据隔离
     * @param Model $model
     * @return void
     */
    public static function onBeforeSelect($model): void
    {
        if ($model->merchantScope) {
            $mchNo = static::getCurrentMchNo();
            if ($mchNo) {
                $model->where($model->mchField, $mchNo);
            }
        }
    }

    /**
     * 获取当前登录用户的商户号
     * @return string|null
     */
    protected static function getCurrentMchNo(): ?string
    {
        try {
            $info = getCurrentInfo();
            if (!$info) {
                return null;
            }

            $userInfo = MchUserInfoCache::getUserInfo($info['id']);
            return $userInfo['mch_no'] ?? null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
