# SaaS 多租户项目模板

这是一个基于 Webman + Vue 3 的通用 SaaS 多租户项目模板。

项目目标是作为后续业务系统的基础模板使用，提供：

- 管理平台：平台方后台，负责系统管理、商户管理、权限配置等
- 商户平台：商户方后台，负责租户侧业务管理
- 插件化后端：新业务模块统一放在 `server/plugin/{plugin}/` 下扩展

## 技术栈

| 层级 | 技术 |
| --- | --- |
| 后端 | PHP 8.1+、Webman 2.x、ThinkORM、Phinx |
| 前端 | Vue 3、TypeScript、Element Plus、Pinia、Vite |
| 数据库 | MySQL 8.x |
| 认证 | JWT |
| 缓存 | File / Redis |
| API 文档 | OpenAPI Attributes + Swagger UI |

## 目录结构

```text
.
├── server/       # Webman 后端
├── admin-web/    # 管理平台前端
├── mch-web/      # 商户平台前端
└── docs/         # 架构和开发文档
```

重要文档：

- [架构文档](docs/architecture.md)
- [快速启动](docs/quickstart.md)
- [AI 开发规则](docs/AGENTS.md)

## 快速启动

后端：

```bash
cd server
composer install
cp .env.example .env
php vendor/bin/phinx migrate -c db/config/phinx.php
php vendor/bin/phinx seed:run -c db/config/phinx.php
php windows.php
```

管理平台前端：

```bash
cd admin-web
pnpm install
pnpm dev
```

商户平台前端：

```bash
cd mch-web
pnpm install
pnpm dev
```

后端默认地址：

```text
http://localhost:8787
```

Swagger 文档：

```text
http://localhost:8787/admin/swagger
http://localhost:8787/mch/swagger
```

更完整的启动说明见 [docs/quickstart.md](docs/quickstart.md)。

## 开发规则

这个仓库应该保持为可复用的 SaaS 基座。新业务尽量通过插件模块新增，不要直接改基座代码。

后端标准分层：

```text
Controller -> Logic -> Model -> Database
```

标准模块位置：

```text
server/plugin/{plugin}/app/controller/
server/plugin/{plugin}/app/logic/
server/plugin/{plugin}/app/model/
server/plugin/{plugin}/app/validate/
server/plugin/{plugin}/config/route.php
```

关键约束：

- 不要随意修改 `basic/` 下的基类，除非是在升级模板本身。
- Controller 不直接操作数据库，统一走 Logic -> Model。
- 标准 CRUD 路由使用 `fastRoute()` 注册。
- 需要权限控制的方法添加 `#[Permission]`。
- Controller 的 public 方法添加 OpenAPI Attributes。
- 数据库结构变更使用 Phinx 迁移。

完整规则见 [docs/AGENTS.md](docs/AGENTS.md)。

## 作为 GitHub 模板使用

推送到 GitHub 后，可以把仓库设置为模板仓库：

1. 打开 GitHub 仓库设置。
2. 进入 `Settings -> General`。
3. 勾选 `Template repository`。

之后新项目就可以通过 GitHub 的 `Use this template` 从这个基座创建。

## 备注

当前仓库主要供个人项目复用。公开发布前，需要再补充 License、部署说明和生产环境安全检查清单。
