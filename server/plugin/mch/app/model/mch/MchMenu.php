<?php

namespace plugin\mch\app\model\mch;

use plugin\mch\basic\think\BaseModel;

/**
 * 商户平台菜单表模型
 * 
 * @property int $id 主键ID
 * @property int $pid 父级ID
 * @property string $name 菜单名称
 * @property string $code 组件名称
 * @property string $slug 权限标识
 * @property int $type 类型: 1目录, 2菜单, 3按钮/API
 * @property string $path 路由地址
 * @property string $component 前端组件路径
 * @property string $method 请求方式
 * @property string $icon 图标
 * @property int $sort 排序
 * @property string $link_url 外部链接
 * @property int $is_iframe 是否iframe
 * @property int $is_keep_alive 是否缓存
 * @property int $is_hidden 是否隐藏
 * @property int $is_fixed_tab 是否固定标签页
 * @property int $is_full_page 是否全屏
 * @property int $generate_id 生成id
 * @property string $generate_key 生成key
 * @property int $status 状态
 * @property string $remark 备注
 * @property int $created_by 创建者
 * @property int $updated_by 更新者
 * @property string $create_time 创建时间
 * @property string $update_time 修改时间
 * @property string $delete_time 删除时间
 */
class MchMenu extends BaseModel
{
    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    /**
     * 数据库表名称
     * @var string
     */
    protected $table = 'mch_menu';

    /**
     * 类型常量
     */
    const TYPE_DIR = 1;      // 目录
    const TYPE_MENU = 2;     // 菜单
    const TYPE_BUTTON = 3;   // 按钮/API

    /**
     * 状态常量
     */
    const STATUS_ENABLED = 1;  // 启用
    const STATUS_DISABLED = 0; // 禁用

    /**
     * 是否常量
     */
    const YES = 1;
    const NO = 2;

    /**
     * 类型获取器
     * @param $value
     * @return string
     */
    public function getTypeTextAttr($value, $data): string
    {
        $typeMap = [
            self::TYPE_DIR => '目录',
            self::TYPE_MENU => '菜单',
            self::TYPE_BUTTON => '按钮/API'
        ];
        return $typeMap[$data['type']] ?? '未知';
    }

    /**
     * 状态获取器
     * @param $value
     * @return string
     */
    public function getStatusTextAttr($value, $data): string
    {
        return $data['status'] == self::STATUS_ENABLED ? '启用' : '禁用';
    }

    /**
     * 是否IFrame获取器
     * @param $value
     * @return string
     */
    public function getIsIframeTextAttr($value, $data): string
    {
        return ($data['is_iframe'] ?? self::NO) == self::YES ? '是' : '否';
    }

    /**
     * 是否缓存获取器
     * @param $value
     * @return string
     */
    public function getIsKeepAliveTextAttr($value, $data): string
    {
        return ($data['is_keep_alive'] ?? self::NO) == self::YES ? '是' : '否';
    }

    /**
     * 是否隐藏获取器
     * @param $value
     * @return string
     */
    public function getIsHiddenTextAttr($value, $data): string
    {
        return ($data['is_hidden'] ?? self::NO) == self::YES ? '是' : '否';
    }

    /**
     * Id搜索
     */
    public function searchIdAttr($query, $value)
    {
        $query->whereIn('id', $value);
    }

    public function searchNameAttr($query, $value)
    {
        $query->where('name', 'like', '%' . $value . '%');
    }

    public function searchPathAttr($query, $value)
    {
        $query->where('path', 'like', '%' . $value . '%');
    }

    public function searchMenuAttr($query, $value)
    {
        if (!empty($value)) {
            $query->whereIn('type', [1, 2]);
        }
    }

    /**
     * Type搜索
     */
    public function searchTypeAttr($query, $value)
    {
        if (is_array($value)) {
            $query->whereIn('type', $value);
        } else {
            $query->where('type', $value);
        }
    }
}
