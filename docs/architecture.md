# 通用 SaaS 基座架构文档

> 本文档描述通用 SaaS 多租户基座的完整架构。AI 助手读完此文档后可直接基于该基座开发新的垂直业务模块。

---

## 一、项目定位

- **通用 SaaS 多租户基座**，可快速叠加任意垂直业务插件
- 开箱即用：系统管理、商户体系、权限控制、附件管理、代码生成
- **双平台架构**：管理平台（admin）+ 商户平台（mch）
- **设计目标**：新业务只需新增插件，或在现有插件中扩展业务模块，无需改动基座代码

---

## 二、技术栈

| 分类 | 技术 | 版本 |
|------|------|------|
| **后端框架** | Webman（基于 Workerman，常驻内存） | 2.x |
| **后端语言** | PHP | 8.1+ |
| **ORM** | ThinkORM | 4.x |
| **数据库** | MySQL + UTF8MB4 | 8.x |
| **缓存** | File / Redis 可选 | — |
| **认证** | Tinywan/Jwt（JWT） | — |
| **数据库迁移** | Phinx | — |
| **前端框架** | Vue 3 + TypeScript | 3.5 |
| **UI 组件库** | Element Plus | — |
| **状态管理** | Pinia | 3.x |
| **构建工具** | Vite | 7.x |
| **CSS 框架** | Tailwind CSS | 4.x |
| **路由** | Vue Router | 4.x |
| **国际化** | Vue I18n | 9.x |
| **PHP 包管理** | Composer | — |
| **前端包管理** | pnpm（Node >= 20.19） | — |

---

## 三、目录结构

```
health/
├── server/                         # 后端根目录
│   ├── app/
│   │   ├── controller/             # 全局控制器（极少使用）
│   │   ├── middleware/             # 全局中间件
│   │   └── functions.php           # 全局函数
│   ├── config/                     # 全局配置
│   │   ├── app.php
│   │   ├── database.php
│   │   ├── middleware.php
│   │   ├── route.php
│   │   ├── server.php
│   │   └── think-orm.php
│   ├── db/
│   │   ├── migrations/             # Phinx 迁移文件（按时间戳命名）
│   │   └── seeds/                  # 种子数据（菜单/配置/字典等）
│   ├── plugin/
│   │   ├── admin/                  # 管理平台插件
│   │   ├── mch/                    # 商户平台插件
│   │   └── codegen/                # 代码生成器插件
│   ├── support/
│   │   ├── Request.php
│   │   ├── Response.php
│   │   └── bootstrap.php
│   ├── public/
│   ├── .env
│   ├── start.php                   # Linux 启动入口
│   └── windows.php                 # Windows 启动入口
│
├── admin-web/                      # 管理平台前端（Vue 3）
│   └── src/
│       ├── api/                    # API 请求层（按模块组织）
│       ├── components/             # core/ + sai/ 两套组件库
│       ├── router/                 # 静态路由 + 动态路由生成
│       ├── store/                  # Pinia 6 个 module
│       ├── views/                  # 页面视图
│       └── utils/                  # 工具函数
│
├── mch-web/                        # 商户平台前端（Vue 3）
│   └── src/（结构与 admin-web 一致）
│
└── docs/
    └── architecture.md             # 本文件
```

### 插件内部标准结构（以 admin 为例）

```
plugin/admin/
├── app/
│   ├── cache/          # 缓存类（UserInfoCache 等）
│   ├── controller/     # 控制器（按业务子目录组织）
│   ├── logic/          # 业务逻辑层
│   ├── model/          # 数据模型层
│   ├── validate/       # 验证器
│   ├── middleware/     # 插件级中间件（CrossDomain、CheckLogin、CheckAuth、SystemLog）
│   ├── service/        # 服务层（文件上传等）
│   ├── task/           # 定时任务类（数据库备份、商户到期同步、应用授权到期同步等）
│   └── functions.php   # 插件辅助函数（fastRoute、getCurrentInfo 等）
├── basic/              # 基类目录
│   ├── BaseController.php     # 需登录控制器基类
│   ├── OpenController.php     # 开放接口控制器基类
│   ├── AbstractLogic.php      # 逻辑层基类
│   ├── BaseValidate.php       # 验证器基类
│   └── think/
│       └── BaseModel.php      # ThinkORM 模型基类
├── config/
│   ├── route.php       # 路由定义
│   └── middleware.php  # 中间件链
└── public/             # 插件静态资源
```

---

## 四、插件化架构

| 机制 | 说明 |
|------|------|
| **配置隔离** | 每个插件拥有独立的 `config/`、`app/`、`basic/` |
| **路由隔离** | 各插件在 `config/route.php` 定义独立路由组 |
| **中间件隔离** | 各插件在 `config/middleware.php` 配置独立中间件链 |
| **模型复用** | 插件间可通过命名空间直接 `use` 复用 Model（如 mch 插件 use admin 的 model） |
| **函数隔离** | 各插件在 `app/functions.php` 定义辅助函数 |

| 插件 | 路由前缀 | 职责 |
|------|----------|------|
| `admin` | `/admin/*` | 平台方管理后台 |
| `mch` | `/mch/*` | 商户方管理后台 |
| `codegen` | 无独立业务路由，模板由 `/admin/tool/code/*` 使用 | 代码生成器模板与辅助能力 |

---

## 五、核心分层架构

```
请求 → Controller → Logic → Model → 数据库
           ↑           ↑       ↑
    BaseController  AbstractLogic  BaseModel
    OpenController  (代理 Model)   (ThinkORM + SoftDelete)
```

| 层级 | 职责 | 基类路径 |
|------|------|----------|
| **Controller** | 接收请求、参数校验、调用 Logic、返回 JSON | `plugin/admin/basic/BaseController.php` |
| **Logic** | 业务逻辑，通常继承 `basic/think/BaseLogic`，通用 CRUD 由基类代理到 Model | `plugin/admin/basic/think/BaseLogic.php` |
| **Model** | 数据访问，ThinkORM 模型，含软删除、时间戳、搜索属性 | `plugin/admin/basic/think/BaseModel.php` |
| **Validate** | 参数验证，支持场景（scene）切换 | `plugin/admin/basic/BaseValidate.php` |

**基类要点**：
- `OpenController`：最底层，无需登录
- `BaseController`：继承 OpenController，初始化时从 JWT 注入 `adminId`、`adminName`、`adminInfo`，自动传递给 Logic
- `BaseLogic`：当前业务 Logic 的主要基类，持有 `$model` 实例，继承 `AbstractLogic` 的通用 CRUD 和排序能力
- `BaseModel`：内置 `SoftDelete`，自动写入 `created_by` / `updated_by`，隐藏 `delete_time`，提供 `searchCreateTimeAttr` / `searchUpdateTimeAttr`

---

## 六、认证与权限

### JWT Token 结构

Token Payload 含 `plat`（平台标识：`admin` / `mch`）、`id`（用户ID）、`username`。

### 中间件链（由外到内）

```
CrossDomain → CheckLogin → CheckAuth → SystemLog
```

| 中间件 | 路径 | 职责 |
|--------|------|------|
| `CrossDomain` | `plugin/admin/app/middleware/` | 跨域处理 |
| `CheckLogin` | `plugin/admin/app/middleware/` | 验证 JWT，注入用户上下文到请求属性 |
| `CheckAuth` | `plugin/admin/app/middleware/` | 基于 PHP Attribute 的方法级权限校验 |
| `SystemLog` | `plugin/admin/app/middleware/` | 记录操作日志 |

### Permission Attribute

```php
// 在控制器方法上标记权限 slug
use plugin\admin\service\Permission;

#[Permission('用户新增', 'core:user:save')]
public function save(): Response { ... }
```

- `CheckAuth` 通过反射读取 `#[Permission]` 的 slug，与 `UserAuthCache` 对比
- **超级管理员（id = 1）自动豁免所有权限校验**
- `ReflectionCache` 缓存反射结果，避免每次请求重复反射
- Admin 控制器使用 `plugin\admin\service\Permission`
- Mch 控制器使用 `plugin\mch\app\service\Permission` 或当前商户端对应服务命名空间
- 商户端权限还会叠加商户号隔离和应用授权校验，不能只依赖前端按钮隐藏

### 缓存层

Admin 缓存类位于 `plugin/admin/app/cache/`：

| 缓存类 | 用途 |
|--------|------|
| `ConfigCache` | 系统配置缓存 |
| `DictCache` | 字典数据缓存 |
| `UserInfoCache` | 平台用户信息缓存 |
| `UserAuthCache` | 平台用户权限 slug 缓存 |
| `UserMenuCache` | 平台用户菜单树缓存 |
| `ReflectionCache` | 控制器反射结果缓存 |

Mch 缓存类位于 `plugin/mch/app/cache/`：

| 缓存类 | 用途 |
|--------|------|
| `ConfigCache` | 商户端配置缓存 |
| `DictCache` | 商户端字典缓存 |
| `MchUserInfoCache` | 商户用户信息缓存 |
| `UserAuthCache` | 商户用户权限 slug 缓存，缓存 key 包含 `mch_no` 和 `auth_version` |
| `UserMenuCache` | 商户用户菜单树缓存，缓存 key 包含 `mch_no` 和 `auth_version` |
| `ReflectionCache` | 商户端控制器反射结果缓存 |

缓存驱动通过 `.env` 的 `CACHE_MODE` 切换（`file` 或 `redis`）。

---

## 七、商户应用授权设计

### 设计目标

后台管理平台可以创建“应用”，并把应用授权给指定商户。商户平台根据当前商户的有效应用授权动态显示菜单和开放功能。

典型场景：

```
后台创建 CRM 应用 → CRM 绑定一组 mch_menu → 授权给商户 A → 商户 A 登录后出现 CRM 菜单
取消授权或授权过期 → 商户 A 菜单消失，直接访问接口也会被拒绝
```

应用授权是商户平台权限体系的一层，不替代角色权限。最终权限必须同时满足：

```
商户状态正常
商户拥有有效应用授权
商户用户角色拥有对应菜单/按钮/API 权限
```

### 核心概念

| 概念 | 说明 |
|------|------|
| 插件 | 代码和业务模块，如 `plugin/crm`、`plugin/inventory` |
| 应用 | 平台可授权/售卖/开通的功能包，如 CRM、库存、营销 |
| 菜单 | 商户端权限资源，统一存放在 `mch_menu` |
| 授权 | 某个商户是否拥有某个应用，以及授权时间范围 |

第一阶段应用不是独立插件市场，而是“商户端功能授权包”。一个应用可以包含一个插件的菜单，也可以包含多个插件的菜单。

### 表设计规划

第一阶段规划使用以下表和字段：

#### `sys_app`

应用定义表，由后台管理维护。

| 字段 | 说明 |
|------|------|
| `id` | 主键 |
| `app_code` | 应用编码，唯一 |
| `app_name` | 应用名称 |
| `icon` | 图标 |
| `description` | 描述 |
| `status` | 状态：正常/禁用 |
| `sort` | 排序 |
| `create_time` / `update_time` / `delete_time` | 时间字段 |
| `created_by` / `updated_by` | 操作人 |

#### `sys_app_mch_menu`

应用和商户菜单关联表，只保存引用关系，不重复存储菜单字段。

| 字段 | 说明 |
|------|------|
| `id` | 主键 |
| `app_id` | 应用 ID |
| `mch_menu_id` | 商户菜单 ID |
| `create_time` | 创建时间 |

`mch_menu` 是商户端菜单/按钮/API 权限资源池，`sys_app_mch_menu` 只是说明“某个应用包含哪些商户端权限资源”。

#### `mch_app_auth`

商户应用授权表。

| 字段 | 说明 |
|------|------|
| `id` | 主键 |
| `mch_no` | 商户号 |
| `app_id` | 应用 ID |
| `status` | 授权状态：正常/禁用/过期 |
| `start_time` | 生效时间 |
| `expire_time` | 到期时间，允许为空表示长期有效 |
| `remark` | 备注 |
| `create_time` / `update_time` / `delete_time` | 时间字段 |
| `created_by` / `updated_by` | 操作人 |

#### `mch_menu.is_public`

商户菜单建议增加 `is_public` 字段，用于标记公共菜单。公共菜单不需要应用授权，例如：

```
仪表盘
个人中心
我的消息
商户资料
```

### 菜单计算规则

商户平台最终菜单不是单纯角色菜单，而是：

```
最终菜单 = 用户角色菜单 ∩ (公共菜单 ∪ 商户有效应用菜单)
```

来源说明：

| 集合 | 来源 |
|------|------|
| 用户角色菜单 | `mch_role_menu -> mch_menu` |
| 公共菜单 | `mch_menu.is_public = 1` |
| 商户有效应用菜单 | `mch_app_auth -> sys_app_mch_menu -> mch_menu` |

有效授权判断必须集中封装，避免菜单接口、权限中间件、定时任务各写一套逻辑。第一阶段建议规则：

```
mch_app_auth.status = 正常
sys_app.status = 正常
start_time <= now
expire_time is null or expire_time > now
```

### 接口权限校验

只隐藏菜单不够，商户端后端接口也必须校验应用授权。

商户端 `#[Permission]` 校验流程应扩展为：

```
1. 读取当前 token 的 mch_no，并确认用户属于该商户
2. 根据 permission slug 找到对应 mch_menu
3. 判断该 mch_menu 是否公共菜单，或是否属于当前商户有效授权应用
4. 商户管理员通过应用授权后，可绕过角色权限
5. 普通商户用户继续校验角色是否拥有 permission slug
6. 不满足时拒绝访问
```

建议应用未授权/已过期和普通角色权限不足使用不同错误信息，便于前端提示：

```
角色权限不足：无权限访问或操作
应用未授权：应用未开通或已过期，请联系管理员
```

### 缓存设计

应用授权会影响商户菜单和接口权限缓存。需要避免以下问题：

```
取消授权后菜单仍存在
新增授权后菜单不出现
授权过期后缓存仍允许访问
```

第一阶段建议给 `mch_info` 增加：

| 字段 | 说明 |
|------|------|
| `auth_version` | 商户授权版本号，默认 1 |

只要商户授权范围变化，就让 `auth_version + 1`：

```
授权应用
取消授权
延期或修改到期时间
应用绑定菜单变化影响到该商户
```

菜单缓存 key 建议包含授权版本：

```
mch:menu:{mch_no}:{user_id}:{auth_version}
```

这样授权变化后不需要批量删除旧 key，新请求自然计算新菜单。角色权限变化仍需要按现有角色/用户权限缓存清理规则处理。

### 应用更新和插件更新

应用版本和授权版本是两个概念：

| 概念 | 用途 |
|------|------|
| `auth_version` | 技术字段，只用于缓存失效 |
| 应用版本 | 产品概念，如 CRM v1.0/v1.1，第一阶段不做 |

插件更新时，需要完成三类动作：

```
1. 代码更新：Controller / Logic / Model / Vue 页面
2. 数据更新：migration / seed 补充表结构、菜单、按钮/API 权限
3. 授权资源更新：把新增 mch_menu 绑定到对应 sys_app
```

例如 CRM 插件新增“客户标签”：

```
新增 mch_menu：客户标签页面、客户标签新增、客户标签编辑、客户标签删除
绑定到 sys_app = CRM
所有已授权 CRM 的商户 auth_version + 1
```

### 第一阶段开发范围

先实现最小闭环：

```
1. 新增 sys_app、sys_app_mch_menu、mch_app_auth
2. mch_menu 增加 is_public
3. mch_info 增加 auth_version
4. 后台应用管理：应用 CRUD、绑定商户菜单
5. 后台商户列表增加“应用授权”入口
6. 商户菜单接口叠加应用授权过滤
7. 商户端接口权限校验叠加应用授权判断
8. 种子初始化 basic 基础应用，并绑定现有商户端菜单
9. 给测试商户授权 basic，新建商户也默认授权 basic
10. 验证取消/恢复/过期授权
```

第一阶段不做：

```
应用市场
应用版本
套餐计费
订单支付
试用额度
复杂容量限制
应用独立配置
```

### 当前进度

截至当前文档记录，应用授权体系已完成第一阶段主体开发，目标闭环为：

```
平台应用 -> 绑定商户端菜单 -> 授权商户 -> 商户端菜单和接口受控
```

已完成：

```
1. 已新增 sys_app、sys_app_mch_menu、mch_app_auth 迁移
2. mch_menu 已增加 is_public
3. mch_info 已增加 auth_version
4. 后台已增加“商户管理 -> 应用管理”菜单和页面
5. 应用管理支持应用 CRUD、绑定商户菜单
6. 商户列表已增加“应用授权”弹窗
7. 商户端 UserMenuCache / UserAuthCache 已按 mch_no + auth_version 隔离
8. 商户端 CheckAuth 已叠加应用授权判断
9. 种子已增加 basic 基础应用，并默认绑定现有商户菜单和测试商户
10. 已增加商户应用授权到期同步任务，自动处理授权过期/恢复并刷新 auth_version
11. 新建商户时默认授权 basic 基础应用
12. 商户资料页已增加“授权应用”展示，支持查看授权状态、简介和到期时间
13. v0.2.5 已完成应用授权第一阶段测试，并已提交 tag
```

已验证：

```
迁移和种子重建验证
后台应用管理页面联调
商户授权取消、过期、恢复测试
商户端菜单缓存刷新测试
接口越权访问测试
```

后续设计：

```
应用版本
应用升级流程
应用发布/安装流程
应用独立配置
套餐计费和订单支付
容量限制和用量统计
```

---

## 八、路由系统

### fastRoute 快速注册

```php
// plugin/admin/config/route.php 内的 Route::group 中调用
fastRoute('user', SysUserController::class);
```

根据控制器中**实际存在**的方法，自动注册以下标准路由：

| 方法名 | HTTP 方法 | 路径 | 用途 |
|--------|-----------|------|------|
| `index` | GET | `/{name}/index` | 分页列表 |
| `save` | POST | `/{name}/save` | 新增 |
| `update` | PUT | `/{name}/update` | 修改 |
| `read` | GET | `/{name}/read` | 单条详情 |
| `destroy` | DELETE | `/{name}/destroy` | 删除 |
| `import` | POST | `/{name}/import` | 导入 |
| `export` | POST | `/{name}/export` | 导出 |

### 路由文件位置

- Admin 路由：`plugin/admin/config/route.php`
- Mch 路由：`plugin/mch/config/route.php`

每个文件末尾调用 `Route::disableDefaultRoute('插件名')` 禁用默认路由，强制显式注册。

### 自定义路由

`fastRoute` 之外，在 `Route::group` 内通过 `Route::get/post/put/delete` 注册自定义方法：

```php
Route::group('/admin', function () {
    fastRoute('user', SysUserController::class);
    // 自定义额外接口
    Route::post('/user/resetPwd', [SysUserController::class, 'resetPwd']);
});
```

---

## 九、数据库设计

### 迁移工具

使用 **Phinx**，迁移文件位于 `server/db/migrations/`，命名格式：`YYYYMMDDHHMMSS_create_xxx_table.php`

数据库迁移、种子和表命名约定详见 `docs/database.md`。插件内不再维护独立 `db/` 目录，统一使用 `server/db/`。

### 表命名规范

```
{模块前缀}_{功能名}   示例：sys_user、mch_info、att_attachment
```

### 标准字段（每张表必含）

| 字段 | 类型 | 说明 |
|------|------|------|
| `id` | int unsigned / bigint | 主键，自增 |
| `create_time` | datetime | 创建时间 |
| `update_time` | datetime | 更新时间 |
| `delete_time` | datetime | 软删除时间（NULL = 未删除） |
| `created_by` | int | 创建人 ID |
| `updated_by` | int | 更新人 ID |

### 商户隔离

涉及商户数据的表包含 `mch_no`（varchar 64）字段，用于多租户数据隔离。查询时 Logic 层自动注入当前商户号。

### 现有表清单（39 张）

| 模块前缀 | 表名 | 说明 |
|----------|------|------|
| **sys**（21张）| sys_user | 平台用户 |
| | sys_role | 平台角色 |
| | sys_menu | 平台菜单 |
| | sys_user_role | 用户角色关联 |
| | sys_role_menu | 角色菜单关联 |
| | sys_dept | 部门 |
| | sys_post | 岗位 |
| | sys_user_post | 用户岗位关联 |
| | sys_role_dept | 角色部门关联 |
| | sys_login_log | 登录日志 |
| | sys_oper_log | 操作日志 |
| | sys_mail | 邮件记录 |
| | sys_config | 系统配置项 |
| | sys_config_group | 配置分组 |
| | sys_dict_type | 字典类型 |
| | sys_dict_data | 字典数据 |
| | sys_category | 通用分类 |
| | sys_database_backup | 数据库备份批次 |
| | sys_database_backup_part | 数据库备份分卷 |
| | sys_app | 平台应用定义 |
| | sys_app_mch_menu | 应用和商户菜单关联 |
| **mch**（12张）| mch_info | 商户信息 |
| | mch_user | 商户用户 |
| | mch_user_auth | 商户用户授权（第三方登录） |
| | mch_role | 商户角色 |
| | mch_user_role | 商户用户角色关联 |
| | mch_menu | 商户菜单 |
| | mch_role_menu | 商户角色菜单关联 |
| | mch_message | 商户消息 |
| | mch_message_read | 商户消息已读记录 |
| | mch_login_log | 商户登录日志 |
| | mch_oper_log | 商户操作日志 |
| | mch_app_auth | 商户应用授权 |
| **att**（2张）| att_attachment | 附件 |
| | att_category | 附件分类 |
| **tool**（4张）| tool_crontab | 定时任务 |
| | tool_crontab_log | 定时任务日志 |
| | tool_gen_tables | 代码生成表配置 |
| | tool_gen_columns | 代码生成字段配置 |

---

## 十、前端架构

### 双应用结构

| 应用 | 目录 | 用途 |
|------|------|------|
| admin-web | `admin-web/` | 平台方管理后台 |
| mch-web | `mch-web/` | 商户方管理后台 |

两应用技术栈完全一致：Vue 3.5 + TypeScript + Element Plus + Pinia 3 + Vite 7 + Tailwind CSS 4。

### 路由系统

- **静态路由**：登录页、404、首页等固定路由（`router/routes/`）
- **动态路由**：登录后从后端 `/system/menu` 接口获取菜单树，运行时动态注册

### 组件库

| 目录 | 说明 |
|------|------|
| `components/core/`（13个） | 核心基础组件（表格、表单、弹窗、上传等） |
| `components/sai/`（20个） | 业务通用组件（富文本、图标选择、颜色选择等） |

### API 层

当前前端 API 分两类：

| 类型 | 位置 | 说明 |
|------|------|------|
| 公共 API | `src/api/` | 登录、公共上传、字典、基础系统接口等跨模块复用接口 |
| 业务模块 API | `src/views/**/api/` | 与页面同域放置，便于模块迁移和代码生成 |

例如：

```
admin-web/src/views/plugin/mch/api/mch-info.ts
admin-web/src/views/plugin/mch/api/mch-app.ts
admin-web/src/views/safeguard/database-backup/api 或页面内 API
```

新业务页面优先参考当前 codegen 模板和现有模块写法：`request.get/post/put/del`，不要再使用旧的 `http.get('/admin/...')` 示例风格。

### 状态管理（Pinia 6 个 Store）

| Store | 用途 |
|-------|------|
| `user.ts` | 用户信息、Token、登录/退出 |
| `menu.ts` | 菜单树、动态路由生成 |
| `dict.ts` | 字典数据全局缓存 |
| `setting.ts` | 系统设置、主题配置 |
| `table.ts` | 表格公共状态 |
| `worktab.ts` | 工作标签页（多页签）管理 |

### 多语言

支持 `zh_CN` / `en_US`，文件位于 `src/locales/langs/`。

---

## 十一、代码生成器（Codegen）

在后台界面选择数据库表，一键生成完整 CRUD 代码。当前代码生成器入口为：

```
后台菜单：工具 -> 代码生成
后端路由：/admin/tool/code/*
控制器：plugin\admin\app\controller\tool\GenerateTablesController
```

**生成产物**：

| 类型 | 说明 |
|------|------|
| Controller（PHP） | 标准 CRUD 控制器 |
| Logic（PHP） | 业务逻辑层 |
| Model（PHP） | ThinkORM 模型 |
| Validate（PHP） | 验证器 |
| API（TypeScript） | 前端请求层 |
| Vue 页面 | 列表页 + 新增/编辑弹窗 + 搜索组件 + 详情弹窗 |

**模板位置**：

```
server/plugin/codegen/utils/code/stub/codegen/
docs/codegen-stub/
```

`docs/codegen-stub/` 是从当前代码生成模板复制出的可讨论版本，后续调整模板规范时优先讨论和修改该目录，再同步回真正模板。

后台 CRUD 页面新增或重构时，优先参考该目录下的模板结构，尤其是 `vue/index.stub`、`vue/table-search.stub` 和 `ts/api.stub`，保持 `TableSearch + ElCard.art-table-card + ArtTableHeader + ArtTable + useTable` 的页面组织方式。

---

## 十二、新模块扩展指南 ★

> 当前模板优先使用代码生成器生成 CRUD 骨架，再按业务补充逻辑。手写模块时也应贴近 `docs/codegen-stub/` 和 `server/plugin/codegen/utils/code/stub/codegen/`。

### 开发顺序

1. 设计表结构，创建 `server/db/migrations` 迁移。
2. 如需初始化菜单、角色权限、字典或测试数据，创建或修改 `server/db/seeds`。
3. 生成或手写后端 `Model / Logic / Validate / Controller`。
4. 在对应插件路由文件注册 `fastRoute` 和自定义路由。
5. 创建前端 `views/**/api/*.ts`、`index.vue`、`modules/*.vue`。
6. 后台模块写入 `sys_menu` 种子；商户模块写入 `mch_menu` 种子。
7. 商户端应用菜单需要绑定到 `sys_app_mch_menu`，授权变化后递增 `mch_info.auth_version`。

### 迁移和种子

所有 Phinx 命令都在 `server/` 目录执行，并显式指定配置文件：

```bash
php vendor/bin/phinx migrate -c db/config/phinx.php
php vendor/bin/phinx seed:run -c db/config/phinx.php
```

模板初始化阶段可以直接整理现有迁移和种子。正式生产项目已上线后，不要随意修改已执行的历史迁移，应新增迁移文件。

商户业务表必须包含 `mch_no`，并在 Logic 查询时按当前登录商户注入约束。

### 后端代码规范

Admin 模块示例：

```php
namespace plugin\admin\app\controller\demo;

use plugin\admin\app\logic\demo\DemoLogic;
use plugin\admin\app\validate\demo\DemoValidate;
use plugin\admin\basic\BaseController;
use plugin\admin\service\Permission;
use support\Request;
use support\Response;

class DemoController extends BaseController
{
    public function __construct()
    {
        $this->logic = new DemoLogic();
        $this->validate = new DemoValidate();
        parent::__construct();
    }

    #[Permission('示例列表', 'demo:index')]
    public function index(Request $request): Response
    {
        $where = $request->more([
            ['name', ''],
            ['status', ''],
        ]);
        $query = $this->logic->search($where);
        return $this->success($this->logic->getList($query));
    }
}
```

Logic 通常继承 `plugin\admin\basic\think\BaseLogic` 或 `plugin\mch\basic\think\BaseLogic`：

```php
use plugin\admin\app\model\demo\Demo;
use plugin\admin\basic\think\BaseLogic;

class DemoLogic extends BaseLogic
{
    public function __construct()
    {
        $this->model = new Demo();
    }
}
```

Model 继承当前插件的 `basic\think\BaseModel`，通过 `searchXxxAttr` 提供查询条件。

### 商户端模块额外要求

商户端模块必须满足：

```
1. 表内有 mch_no
2. 新增、修改、删除、列表、详情都按当前 token 的 mch_no 限制
3. Controller 方法有 #[Permission]
4. mch_menu 中配置页面菜单和按钮/API 权限
5. 非公共菜单需要绑定到 sys_app
6. 商户管理员可以绕过角色权限，但不能绕过应用授权
```

商户端菜单最终规则：

```
最终菜单 = 用户角色菜单 ∩ (公共菜单 ∪ 商户有效应用菜单)
```

### 路由注册

Admin 路由按业务域放入对应分组：

```php
Route::group('/admin/mch', function () {
    fastRoute('app', \plugin\admin\app\controller\mch\SysAppController::class);
    Route::get('/app/menuIds', [\plugin\admin\app\controller\mch\SysAppController::class, 'menuIds']);
});
```

Mch 路由放在 `plugin/mch/config/route.php` 的 `/mch` 分组内。

### 前端页面规范

业务页面优先使用当前模板结构：

```
views/{domain}/{module}/index.vue
views/{domain}/{module}/modules/edit-dialog.vue
views/{domain}/{module}/modules/table-search.vue
views/{domain}/api/{module}.ts
```

页面组织保持：

```
TableSearch
ElCard.art-table-card
ArtTableHeader
ArtTable
useTable
useSaiAdmin
```

API 文件使用 `@/utils/http`：

```ts
import request from '@/utils/http'

export default {
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: '/demo/index',
      params
    })
  },
  save(params: Record<string, any>) {
    return request.post<any>({
      url: '/demo/save',
      data: params
    })
  }
}
```

### 菜单和权限

后台管理菜单写入 `sys_menu`，商户端菜单写入 `mch_menu`。

按钮/API 权限使用 `type = 3`，`slug` 必须和 Controller 的 `#[Permission]` 对齐。前端按钮使用 `v-permission="'slug'"` 控制显示，但后端权限才是最终边界。

### 开发 Checklist

- [ ] 迁移已创建并能通过 `php -l`
- [ ] 种子已补菜单、权限、字典和测试数据
- [ ] Model 继承当前插件 `BaseModel`
- [ ] Logic 继承当前插件 `BaseLogic`
- [ ] Controller 继承当前插件 `BaseController`
- [ ] Controller 权限 slug 与菜单种子一致
- [ ] 商户端接口按 `mch_no` 做数据隔离
- [ ] 商户端非公共功能已绑定应用授权
- [ ] 路由已显式注册，默认路由保持禁用
- [ ] 前端 API 和页面路径与菜单 component 对齐
- [ ] 后端 `php -l`、前端 `npm run build` 或 `pnpm build` 通过

---

## 十三、环境配置与启动

### .env 关键配置

```env
# 数据库
DB_TYPE     = mysql
DB_HOST     = 127.0.0.1
DB_PORT     = 3306
DB_NAME     = saas_base
DB_USER     = root
DB_PASSWORD = your_password
DB_PREFIX   =

# 缓存：file | redis
CACHE_MODE  = file

# Redis（CACHE_MODE=redis 时生效）
REDIS_HOST     = 127.0.0.1
REDIS_PORT     = 6379
REDIS_PASSWORD = ''
REDIS_DB       = 0

# 验证码：cache | session
CAPTCHA_MODE = cache
```

### 启动命令

| 环境 | 命令 |
|------|------|
| 后端（Windows） | `cd server && php windows.php` |
| 后端（Linux 启动） | `cd server && php start.php start -d` |
| 后端（Linux 停止） | `cd server && php start.php stop` |
| 前端 admin-web | `cd admin-web && pnpm dev` |
| 前端 mch-web | `cd mch-web && pnpm dev` |
| 数据库迁移 | `cd server && php vendor/bin/phinx migrate -c db/config/phinx.php` |
| 数据库回滚 | `cd server && php vendor/bin/phinx rollback -c db/config/phinx.php` |
| 种子数据 | `cd server && php vendor/bin/phinx seed:run -c db/config/phinx.php` |

---

## 十四、部署与发布

### 常规发布流程

后端发布：

```
1. 拉取代码
2. cd server
3. composer install --no-dev -o
4. 配置 .env
5. php vendor/bin/phinx migrate -c db/config/phinx.php
6. 首次初始化时执行 php vendor/bin/phinx seed:run -c db/config/phinx.php
7. php start.php restart -d
```

前端发布：

```
1. cd admin-web && pnpm install && pnpm build
2. cd mch-web && pnpm install && pnpm build
3. 将 dist/ 部署到对应 Web 站点目录
4. 配置反向代理，把 /admin、/mch、静态附件访问转发到后端
```

注意：

```
种子数据通常只在初始化环境执行。
正式生产环境不要重复执行会覆盖业务数据的种子。
模板测试阶段可以删库后重新 migrate + seed。
```

### 二进制打包计划

后端后续考虑使用 webman 官方二进制打包方案发布。该能力当前暂缓，不作为第一阶段稳定模板的必要条件。

计划要求：

```
1. 打包环境 PHP 版本和扩展尽量与目标运行环境一致
2. 打包产物只输出到 server/build/
3. 发布包需要包含迁移文件、种子文件、.env 示例和启动说明
4. 打包后仍通过 php vendor/bin/phinx migrate -c db/config/phinx.php 执行迁移
```

---

## 十五、商户生命周期

商户状态由 `mch_info.state`、`disable_type`、`expire_time` 等字段共同表达，前端通过业务状态字典展示。

| 状态 | 含义 | 处理方式 |
|------|------|----------|
| 正常 | 商户可登录、可使用已授权应用 | `state = 1`，未到期 |
| 禁用 | 管理员手动禁用 | `state = 0`，`disable_type = manual` 或为空 |
| 到期 | 到期时间已过 | `disable_type = expired` |
| 欠费停用 | 商户因欠费停用 | `state = 0`，`disable_type = arrears` |

到期处理：

```
1. 商户列表可设置到期时间和状态
2. 定时任务 MerchantExpireSyncTask 每天同步到期状态
3. expire_time <= now 的正常商户会转为到期
4. 已续期商户会恢复正常
5. 商户登录和接口访问必须以当前商户状态为准
```

后续需要继续强化：

```
维护模式
租户级公告
欠费停用后的提示页
商户续期和授权延期联动
```

---

## 十六、缓存与权限失效规则

### 平台权限缓存

平台用户菜单和按钮权限来源于：

```
sys_user_role -> sys_role_menu -> sys_menu
```

以下操作后需要清理平台用户相关缓存：

```
修改用户角色
修改角色菜单权限
修改菜单 slug
禁用或删除菜单
```

### 商户权限缓存

商户用户菜单和按钮权限来源于：

```
mch_user_role -> mch_role_menu -> mch_menu
```

以下操作后需要清理商户用户或角色权限缓存：

```
修改商户用户角色
修改商户角色菜单权限
修改 mch_menu slug
禁用或删除 mch_menu
```

### 商户应用授权缓存

应用授权影响商户菜单和接口权限，缓存 key 已包含：

```
mch_no
user_id
auth_version
```

以下操作必须递增 `mch_info.auth_version`：

```
给商户授权应用
取消商户应用授权
修改授权生效时间或到期时间
禁用或启用应用
修改应用绑定的 mch_menu
应用授权到期同步任务自动将授权转为过期或恢复正常
```

角色权限和应用授权是两层不同缓存边界：

```
角色变更 -> 清用户/角色权限缓存
应用授权变更 -> 递增商户 auth_version
```

---

## 十七、数据库备份

后台“运维管理 -> 数据库备份”支持：

```
全量备份
选表备份
分卷备份
备份下载
备份恢复
备份删除
```

备份文件位置：

```
server/runtime/database_backup/
```

当前备份实现使用 PHP 直连数据库导出，不依赖服务器安装 `mysqldump`。这适合应用服务器和数据库服务器分离的部署方式。

定时任务：

| 任务 | 说明 |
|------|------|
| 定时全量分卷备份 | 默认每天执行 |
| 定时清理过期备份 | 默认按保留策略清理 |
| 商户到期状态同步 | 默认每天同步商户到期/续期状态 |
| 商户应用授权到期同步 | 默认每天同步应用授权过期/恢复状态 |

生产注意：

```
1. 备份目录不能提交 Git
2. 恢复前需要确认目标库和当前环境
3. 大库备份需要评估内存、磁盘和执行时间
4. 数据库账号需要具备读取表结构和数据的权限
```

---

## 十八、测试清单

### 后台管理

- [ ] 登录、退出、刷新用户信息正常
- [ ] 用户、角色、部门、岗位基础 CRUD 正常
- [ ] 角色菜单权限保存后前端按钮显示和后端权限一致
- [ ] 系统设置、数据字典缓存读取和清理正常
- [ ] 附件上传、分类、访问地址正常
- [ ] 登录日志、操作日志、邮件日志可查询
- [ ] 数据库备份、分卷、恢复、删除正常
- [ ] 定时任务可执行并记录日志

### 商户管理

- [ ] 创建商户后生成商户管理员和登录账号
- [x] 新增商户默认拥有基础应用授权
- [ ] 商户登录名唯一，编辑时只读
- [ ] 商户状态正常、禁用、到期、欠费停用展示正确
- [ ] 商户到期任务能正确同步状态
- [ ] 商户管理员弹窗分页正常
- [ ] 商户登录日志和操作日志正常记录
- [ ] 商户消息发布、商户端查看、已读正常

### 商户端

- [ ] 商户登录、退出、刷新用户信息正常
- [x] 工作台、商户资料、消息中心正常
- [ ] 用户、角色、菜单权限正常
- [ ] 没有权限的按钮前端隐藏，直接调用接口被后端拒绝
- [ ] 所有商户业务接口按 `mch_no` 隔离

### 应用授权

- [x] 后台应用管理列表、新增、编辑、删除正常
- [x] 应用可绑定商户端菜单和按钮/API 权限
- [x] 商户列表可打开应用授权弹窗并保存授权
- [x] 商户资料页可查看授权应用、授权状态和到期时间
- [x] 授权后商户端出现对应菜单
- [x] 取消授权后商户端菜单消失
- [x] 授权过期后商户端菜单消失
- [x] 商户应用授权到期同步任务能更新授权状态并递增 `auth_version`
- [x] 直接访问未授权接口返回“应用未开通或已过期”
- [x] 商户管理员不能绕过应用授权
- [x] 修改授权后 `auth_version` 变化，缓存能自动失效

---

## 十九、后续路线图

优先稳定：

```
1. 完成后台管理和商户端全量回归测试
2. 完成数据隔离专项测试
3. 完成数据库备份恢复专项测试
4. 整理 README 和初始化流程
```

后续能力：

```
应用版本和升级
应用安装/卸载流程
插件发布规范
商户附件隔离
商户存储容量限制
套餐、计费、订单支付
用量统计和限额
租户维护模式
更多自动化测试
```

---

## 二十、现有功能清单

> 供扩展新模块时参考可依赖的已有能力。

| 模块 | 功能点 | 插件 |
|------|--------|------|
| **仪表盘** | 统计工作台、个人工作台、商户运营概览 | admin |
| **系统管理** | 用户、角色、部门、岗位、菜单管理 | admin |
| | 系统设置（分组 + 配置项） | admin |
| **运维管理** | 缓存管理、数据字典、附件管理 | admin |
| | 数据表维护、数据库备份/分卷/恢复 | admin |
| | 登录日志、操作日志、邮件日志、服务监控 | admin |
| **商户管理** | 商户信息、商户管理员查看、商户状态/到期控制 | admin |
| | 平台应用管理、应用绑定商户菜单、商户应用授权 | admin |
| | 商户菜单配置、商户消息、商户登录日志、商户操作日志 | admin |
| **商户端** | 商户登录、用户管理、角色权限、菜单权限 | mch |
| | 工作台、商户资料、消息中心、右上角通知 | mch |
| | 商户端接口按 `mch_no` 隔离，菜单和接口叠加应用授权 | mch |
| **工具模块** | 定时任务（Cron）+ 执行日志 | admin |
| | 商户到期状态同步、商户应用授权到期同步、定时数据库备份、过期备份清理 | admin |
| **代码生成器** | 选表 → 一键生成 CRUD 全套代码，模板位于 codegen stub | admin + codegen |
| **公共能力** | JWT 登录/刷新、图形验证码、文件上传 | admin + mch |
| | 权限 Attribute + 反射缓存 | admin + mch |
| | Config/Dict/UserAuth/UserInfo/UserMenu/Reflection 缓存体系 | admin + mch |
| | 商户应用授权、商户授权缓存版本 `auth_version` | admin + mch |
