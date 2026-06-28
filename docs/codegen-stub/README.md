# 代码生成模板说明

这里保存的是当前 SaaS 多租户模板的文档态代码生成模板，用于讨论、调整和沉淀生成规则。

当前目录不会自动参与真实代码生成。真实生成器仍位于 `server/plugin/codegen/utils/code/stub/codegen`。

## 目录说明

| 目录 | 说明 |
|------|------|
| `source` | 原始模板备份，只用于对照，不直接修改 |
| `admin` | 后台管理平台模板 |
| `mch` | 商户平台模板 |

## 使用原则

- 先在本目录调整模板规则，确认稳定后，再决定是否同步到真实 codegen。
- 业务表结构不使用 SQL 模板生成，必须使用 Phinx migration。
- `sql/sql.stub` 只用于生成菜单和按钮/API 权限数据。
- 后台管理菜单写入 `sys_menu`。
- 商户平台菜单写入 `mch_menu`。
- 菜单权限 `slug` 必须和后端 Controller 中 `#[Permission]` 的 slug 完全一致。

## 商户模板约定

商户业务模块默认启用商户数据隔离：

```php
protected $merchantScope = true;
protected $mchField = 'mch_no';
```

商户端生成代码不得信任前端传入的 `mch_no`，保存、查询、导入等场景必须使用当前登录上下文中的商户号。

如果未来生成商户端公共表，可以传入：

```text
is_merchant_scope = false
```

这样模板不会生成 `mch_no` 过滤、写入和 `merchantScope` 配置。

商户平台接口默认经过 `plugin\mch\app\middleware\RateLimit` 中间件限流。通用业务模块不建议在 Controller 中直接写限流逻辑；特殊接口通过 `server/plugin/mch/config/rate_limit.php` 调整规则。

限流器驱动固定使用 Redis，连接配置位于 `server/config/redis.php`，组件配置位于 `server/config/plugin/webman/limiter/app.php`。本地 `127.0.0.1` 默认在限流白名单中，测试限流时需要临时移除白名单。

## 前端模板约定

- admin 和 mch 的 API、菜单、权限不得混用。
- 表格操作列使用图标按钮，扩展操作放在更多菜单中。
- 前端权限判断优先使用 `checkAuth(...)`，避免在组件根节点上使用运行时指令导致告警。
- 商户端表单、搜索、列表和详情默认排除：

```text
mch_no
create_time
update_time
delete_time
created_by
updated_by
```

## 迁移和种子

执行迁移：

```bash
php vendor/bin/phinx migrate -c db/config/phinx.php
```

执行种子：

```bash
php vendor/bin/phinx seed:run -c db/config/phinx.php
```
