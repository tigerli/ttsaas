# 快速启动指南

> 从零开始运行通用 SaaS 基座模板，5 分钟完成。

---

## 环境要求

| 依赖 | 版本 |
|------|------|
| PHP | 8.1+ |
| Composer | 2.x |
| MySQL | 8.x |
| Node.js | 20.19+ |
| pnpm | 最新版 |

---

## 一、安装后端依赖

```bash
cd server
composer install
```

## 二、配置环境变量

```bash
cp .env.example .env
```

编辑 `server/.env`：

```env
# 运行环境：dev | test | prod
APP_ENV   = dev

# 数据库
DB_HOST   = 127.0.0.1
DB_PORT   = 3306
DB_NAME   = your_db_name
DB_USER   = root
DB_PASSWORD = your_password

# 缓存：file 或 redis
CACHE_MODE = file
```

## 三、初始化数据库

```bash
# 创建数据库（手动在 MySQL 中执行）
# CREATE DATABASE your_db_name DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 执行迁移
php vendor/bin/phinx migrate -c db/config/phinx.php

# 导入种子数据（菜单、权限、系统配置等）
php vendor/bin/phinx seed:run -c db/config/phinx.php
```

## 四、安装前端依赖

```bash
# 管理平台前端
cd ../admin-web
pnpm install

# 商户平台前端
cd ../mch-web
pnpm install
```

## 五、启动

需要**三个终端窗口**：

**终端 1** —— 后端：
```bash
cd server

# Windows
php windows.php

# Linux（守护进程模式）
php start.php start -d
```

**终端 2** —— 管理平台前端：
```bash
cd admin-web
pnpm dev
```

**终端 3** —— 商户平台前端：
```bash
cd mch-web
pnpm dev
```

---

## 六、访问

| 入口 | 地址 | 默认账号 |
|------|------|----------|
| 管理平台（admin） | `http://localhost:（Vite 端口）` | `admin` / `admin123` |
| 商户平台（mch） | `http://localhost:（Vite 端口）` | 见种子数据 |
| Admin API 文档 | `http://localhost:8787/admin/swagger` | — |
| 后端 API | `http://localhost:8787` | — |

> **注意**：前端端口由 Vite 自动分配，查看终端输出。后端默认端口 `8787`，可在 `server/config/server.php` 修改。

---

## 七、验证安装

1. 打开管理平台前端页面，使用 `admin / admin123` 登录
2. 登录成功后应看到系统管理菜单（用户、角色、菜单、部门等）
3. 打开 `http://localhost:8787/admin/swagger` 确认 API 文档正常显示

---

## 八、下一步

- 阅读 `docs/architecture.md` 了解完整架构
- 按照第十一章的"新模块扩展指南"开发第一个业务模块
- 使用后台"代码生成"工具，选表后一键生成完整 CRUD 代码
- 阅读 `docs/AGENTS.md` 了解 AI 助手的开发规则

---

## 常见问题

**Q: Windows 启动报错？**
确保 PHP 已加入系统 PATH，执行 `php -v` 确认版本 >= 8.1。

**Q: 数据库迁移失败？**
检查 `.env` 中数据库连接信息是否正确，确认数据库已手动创建。

**Q: Swagger 文档打不开？**
确认 `APP_ENV` 不是 `prod`。只有 `dev` 和 `test` 环境下才可访问。

**Q: 前端端口冲突？**
Vite 会自动寻找可用端口。如需要固定端口，在 `vite.config.ts` 中配置。
