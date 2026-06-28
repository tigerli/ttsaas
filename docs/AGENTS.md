# AGENTS.md

> AI 助手开发指令。阅读本文档后，你可以直接在此通用 SaaS 基座上开发新业务模块。

---

## 项目身份

这是一个 **通用 SaaS 多租户基座模板**，基于 Webman + Vue 3 构建。双平台架构：管理平台（admin） + 商户平台（mch）。完整架构见 `docs/architecture.md`。

---

## 开发规则

### 规则 0：资料检索来源

- Webman 框架官方文档入口：`https://www.workerman.net/doc/webman/install.html`
- Workerman/Webman 社区文章入口：`https://www.workerman.net/articles`
- 框架安装、目录结构、路由、中间件、异常、组件用法、数据库、Redis、限流器、定时任务等稳定问题，优先查官方文档
- 发散功能、实现思路、社区案例、第三方经验、类似业务方案，可以参考社区文章
- 不是每个问题都必须联网；本地代码和项目文档足够明确时，优先遵循本项目现有实现
- 如果官方文档、社区文章和本项目代码冲突，以本项目现有约定为准；确需调整时先说明影响范围

### 规则 1：区分模板维护和业务开发

- 新业务放在 `server/plugin/{plugin}/app/` 下的 `controller/`、`logic/`、`model/`、`validate/` 子目录中
- 路由写在 `plugin/{plugin}/config/route.php` 中
- 业务项目开发：优先不修改 `basic/` 基类、全局 `config/`、`support/` 等基座代码
- 模板维护阶段：允许修改基座能力，但必须说明影响范围、迁移/种子影响和测试点

### 规则 2：严格四层分层

```
Controller → Logic → Model → DB
    ↑          ↑       ↑
BaseController  AbstractLogic  BaseModel
```

- **Controller**：接收请求、参数校验、调用 Logic、返回 JSON
- **Logic**：持有 Model 实例，`AbstractLogic` 通过 `__call` 代理通用 CRUD
- **Model**：继承 `BaseModel`（含软删除、时间戳、创建人/更新人自动写入）
- **Validate**：继承 `BaseValidate`，用 `scene()` 区分 save/update

### 规则 3：路由用 fastRoute 注册

```php
// plugin/admin/config/route.php
Route::group('/admin/{module}', function () {
    fastRoute('{routeName}', XxxController::class);  // 自动注册 7 个标准 CRUD 路由
});
// 自定义路由在 group 内用 Route::get/post/put/delete
```

### 规则 4：权限用 #[Permission] Attribute

```php
#[Permission(slug: 'module:action')]
public function save(Request $request): Response { ... }
```

超级管理员（id=1）自动豁免。

### 规则 5：API 文档用 OpenApi Attributes

**每个 public 方法必须有 `#[OA\...]` 注解**，不得使用旧的 `Apidoc` 注解。

类级别：
```php
use OpenApi\Attributes as OA;

#[OA\Tag(name: "模块名", description: "模块描述")]
class XxxController extends BaseController
```

GET 方法：
```php
#[OA\Get(
    path: "/admin/module/entity/index",
    tags: ["模块名"],
    summary: "获取列表",
    security: [["BearerAuth" => []]],
    parameters: [
        new OA\Parameter(name: "keyword", in: "query", description: "关键词", schema: new OA\Schema(type: "string")),
    ],
    responses: [new OA\Response(response: 200, description: "成功")]
)]
```

POST/PUT 方法：
```php
#[OA\Post(
    path: "/admin/module/entity/save",
    tags: ["模块名"],
    summary: "新增",
    security: [["BearerAuth" => []]],
    requestBody: new OA\RequestBody(
        content: new OA\JsonContent(
            type: "object",
            properties: [
                new OA\Property(property: "name", type: "string", description: "名称"),
            ]
        )
    ),
    responses: [new OA\Response(response: 200, description: "成功")]
)]
```

### 规则 6：数据库规范

- 表名：`{前缀}_{功能名}`（如 `sys_user`、`xxx_order`）
- 每表必含：`id`、`create_time`、`update_time`、`delete_time`、`created_by`、`updated_by`
- 商户隔离：涉及商户的表加 `mch_no`（varchar 64）
- 迁移用 Phinx：`php vendor/bin/phinx create CreateXxxTable`
- 执行迁移必须带配置：`php vendor/bin/phinx migrate -c db/config/phinx.php`
- 执行种子必须带配置：`php vendor/bin/phinx seed:run -c db/config/phinx.php`
- 当前模板仍在维护阶段，未上线前可以直接修改现有迁移和种子；上线后再使用增量迁移

### 规则 7：商户数据隔离

- 商户平台除登录、验证码、公开资源等公共接口外，接口底层必须绑定当前登录商户号
- 商户业务表默认包含 `mch_no`
- 商户端不得信任前端传入的 `mch_no`，保存和查询必须使用当前登录上下文中的商户号
- 商户 Model 默认启用：

```php
protected $merchantScope = true;
protected $mchField = 'mch_no';
```

- 生成商户端公共表时，必须显式关闭商户隔离配置，不得无意绕过隔离

### 规则 8：商户平台限流

- 商户平台默认通过 `plugin\mch\app\middleware\RateLimit` 中间件统一限流
- 限流配置位于 `server/plugin/mch/config/rate_limit.php`
- 限流器驱动固定使用 Redis，连接配置位于 `server/config/redis.php`，组件配置位于 `server/config/plugin/webman/limiter/app.php`
- 本地 `127.0.0.1` 默认在限流白名单中，测试限流时需要临时移除白名单
- 普通业务 Controller 不要直接写限流逻辑
- 登录、验证码、导入、导出等特殊接口通过配置覆盖默认策略
- 默认限流 key 应包含商户上下文，避免不同商户之间互相影响

### 规则 9：商户应用授权

- 商户应用授权设计见 `docs/architecture.md` 第七章
- `mch_menu` 是商户端菜单/按钮/API 权限资源池，不要在应用关联表中重复存储菜单字段
- `sys_app_mch_menu` 只保存应用和 `mch_menu` 的关联关系
- 商户最终菜单计算规则：`用户角色菜单 ∩ (公共菜单 ∪ 商户有效应用菜单)`
- 公共菜单通过 `mch_menu.is_public` 标记，不需要应用授权
- 商户授权变化通过 `mch_info.auth_version` 让菜单缓存失效
- 商户端接口权限校验不能只依赖前端菜单隐藏，后端必须叠加应用授权判断
- 第一阶段只实现应用授权最小闭环，不做应用市场、应用版本、套餐计费和订单支付

### 规则 10：代码生成模板

- 文档态模板放在 `docs/codegen-stub`
- 代码生成模板细节说明见 `docs/codegen-stub/README.md`
- `docs/codegen-stub/source` 保留原始模板备份，不直接修改
- `docs/codegen-stub/admin` 是后台管理模板
- `docs/codegen-stub/mch` 是商户平台模板
- 真正回写到代码生成器前，先在 `docs/codegen-stub` 中讨论和调整
- 不要擅自把 `docs/codegen-stub` 同步到真实 codegen；真实 codegen 修改必须单独确认
- SQL 模板只用于生成菜单和按钮/API 权限数据，不用于创建业务表
- 后台菜单 SQL 写入 `sys_menu`
- 商户菜单 SQL 写入 `mch_menu`
- 菜单权限 slug 必须和 Controller 的 `#[Permission]` slug 完全一致
- 业务表结构必须通过 Phinx migration 维护

### 规则 11：新模块开发 Checklist

按 `docs/architecture.md` 第十二章步骤执行：

1. Phinx 创建数据库迁移 → `php vendor/bin/phinx migrate -c db/config/phinx.php`
2. 创建 Model（`plugin/{plugin}/app/model/{module}/`）
3. 创建 Logic（`plugin/{plugin}/app/logic/{module}/`）
4. 创建 Validate（`plugin/{plugin}/app/validate/{module}/`）
5. 创建 Controller（`plugin/{plugin}/app/controller/{module}/`）← **必须加 `#[OA\...]`**
6. 注册路由（`plugin/{plugin}/config/route.php`）
7. 补充菜单/按钮权限种子或 SQL 模板
8. 可选：创建前端页面（API 层 + Vue 组件）

### 规则 12：Swagger 文档

- 每个插件有独立的 SwaggerController，路由 `/{plugin}/swagger` 和 `/{plugin}/swagger.json`
- 仅在 `APP_ENV != prod` 时可访问
- 代码生成器（Codegen）生成的 Controller 自动包含 OA 属性

### 规则 13：前端约定

- 后台管理和商户平台不要混用 API、菜单、权限
- 表格操作列优先使用图标按钮，超出操作放入更多菜单
- 前端按钮权限必须和后端 `#[Permission]`、菜单权限 slug 对齐
- 商户端表单和搜索默认不展示、不提交 `mch_no`

### 规则 14：Git 与版本标记

- 提交前先检查工作区，确认没有混入无关改动
- 阶段性稳定后创建提交
- 可测试、可回退的阶段版本需要打 tag，例如 `v0.2.3`
- 推送版本时同步推送 `main` 和对应 tag
- 不要重写已推送历史，除非用户明确要求

### 规则 15：后端二进制打包发布

- 官方文档：`https://www.workerman.net/doc/webman/others/bin.html`
- 底层静态 PHP 项目可参考：
  - `https://github.com/crazywhalecc/static-php-cli`
  - `https://github.com/walkor/static-php-cli`
- 当前项目已安装 `webman/console`，打包配置位于 `server/config/plugin/webman/console/app.php`
- `php webman build:bin` 生成的是 Linux x86_64 可执行文件；Windows/macOS 本地只适合调整配置，不作为最终打包和运行验证环境
- 标准构建环境建议固定为：Ubuntu 22.04、PHP 8.2、Linux x86_64
- 构建机 PHP 版本和扩展要尽量与最终静态 PHP 一致，避免 `composer install` 通过但 `webman.bin` 运行时缺扩展
- 构建机建议安装扩展：`bcmath`、`curl`、`fileinfo`、`gd`、`mbstring`、`mysqli`、`openssl`、`pcntl`、`pdo`、`pdo_mysql`、`phar`、`redis`、`sockets`、`tokenizer`、`xml`、`zip`、`zlib`
- 构建前先检查：

```bash
php -v
php -m
composer check-platform-reqs
```

- 推荐使用项目发布脚本统一生成运行包和运维包：

```bash
bash scripts/build-server-release.sh
```

- 脚本默认输出到 `server/build/releases/server-release-YYYYmmddHHMMSS/`
- 脚本会把 `server` 复制到 `/tmp` 临时目录中执行 `composer install` 和 `build:bin`
- 源码目录除 `server/build/releases` 外不应生成 `vendor`、`runtime`、`webman.phar`、`php*.sfx` 等构建副产物
- `runtime.tar.gz` 是运行包，包含二进制文件、`public`、`.env.example` 和运行说明
- `ops.tar.gz` 是数据库运维包，包含 `db/migrations`、`db/seeds`、`db/config/phinx.php`、`vendor`、`composer.json`、`composer.lock`、`migrate.sh`、`seed.sh`
- 打包前先在 Linux 构建机执行：

```bash
cd server
composer install --no-dev --optimize-autoloader
php webman build:bin
```

- 默认产物为 `server/build/webman.bin`
- `.env` 默认被排除，不要把数据库、Redis、OSS 等密钥打进二进制；发布时把生产 `.env` 放到 `webman.bin` 同级目录
- 运行验证：

```bash
cd server/build
chmod +x webman.bin
./webman.bin -m
./webman.bin start
```

- 如果 `./webman.bin -m` 缺少扩展，需要调整静态 PHP 编译扩展或 `server/config/plugin/webman/console/app.php` 的 `custom_ini`
- 迁移和种子不属于二进制发布流程的一部分，上线前仍按项目规范单独执行：

```bash
php vendor/bin/phinx migrate -c db/config/phinx.php
php vendor/bin/phinx seed:run -c db/config/phinx.php
```

- 二进制包只负责运行服务，不负责执行数据库迁移和种子
- 生产环境执行迁移时需要保留源码运维目录或单独的运维包，至少包含：`db/migrations`、`db/seeds`、`db/config/phinx.php`、`vendor/bin/phinx`、`vendor`、`composer.json`、`composer.lock`
- 上线顺序建议：先在源码运维目录执行迁移/必要种子，再启动或重启 `webman.bin`
- 发布包至少包含：`webman.bin`、生产 `.env`、必要的 `public` 静态资源、上传目录/挂载盘、运行时可写目录
- 上传文件、备份文件、日志、缓存、`runtime` 不应被打入二进制，生产环境使用外部目录或挂载卷管理
- 打包后必须验证：后台登录、商户登录、数据库连接、Redis/限流、定时任务、队列、上传/下载、Swagger 生产环境不可访问
- 如果需要定制更完整的静态 PHP，优先在 Linux 构建机上使用 `static-php-cli` 明确扩展列表并记录构建命令，不要依赖个人电脑的 PHP 环境

---

## 禁止事项

- 不要使用旧的 `hg\apidoc` 注解（已全面替换为 `OpenApi\Attributes`）
- 不要在 Controller 中直接操作数据库（通过 Logic → Model）
- 不要修改 `basic/` 基类和 `support/` 基础设施
- 不要在生产环境暴露 Swagger 文档（`APP_ENV=prod` 时自动 404）
- 不要新增 PHP/Put/Delete 方法时遗漏 `#[Permission]` 和 `#[OA\...]` 注解
- 不要用 SQL 模板创建业务表
- 不要在商户端让前端提交 `mch_no` 作为可信数据
- 不要在未确认的情况下修改真实 codegen 模板

---

## 快速参考

| 场景 | 参考文件 |
|------|----------|
| 完整架构 | `docs/architecture.md` |
| 标准 Controller 模板 | `plugin/admin/app/controller/sys/SysUserController.php` |
| 路由注册 | `plugin/admin/config/route.php` |
| 代码生成模板（文档态） | `docs/codegen-stub` |
| 原始代码生成模板 | `plugin/codegen/utils/code/stub/codegen` |
| 后台菜单权限模板 | `docs/codegen-stub/admin/sql/sql.stub` |
| 商户菜单权限模板 | `docs/codegen-stub/mch/sql/sql.stub` |
| 商户应用授权设计 | `docs/architecture.md` 第七章 |
| 商户限流配置 | `server/plugin/mch/config/rate_limit.php` |
| 后端二进制打包配置 | `server/config/plugin/webman/console/app.php` |
| 环境变量 | `server/.env`（`APP_ENV=dev\|test\|prod`） |
