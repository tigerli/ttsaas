# 数据库约定

> 本文档记录当前 SaaS 模板的数据库迁移、种子和表命名约定。历史插件内 `db/` 目录已清理，数据库结构统一由 `server/db/` 管理。

## 目录

```text
server/db/
├── config/phinx.php   # Phinx 配置
├── migrations/        # 表结构迁移
└── seeds/             # 初始种子数据
```

## 常用命令

所有 Phinx 命令都在 `server/` 目录执行，并显式指定配置文件：

```bash
php vendor/bin/phinx migrate -c db/config/phinx.php
php vendor/bin/phinx seed:run -c db/config/phinx.php
```

创建迁移或种子：

```bash
php vendor/bin/phinx create CreateOrderTable -c db/config/phinx.php
php vendor/bin/phinx seed:create OrderSeeder -c db/config/phinx.php
```

## 命名规则

迁移文件按时间戳顺序执行，命名建议：

```text
YYYYMMDDHHMMSS_create_{table_name}.php
YYYYMMDDHHMMSS_modify_{table_name}_{change_name}.php
YYYYMMDDHHMMSS_delete_{table_name}_{change_name}.php
```

表名使用 `{模块前缀}_{功能名}`。

| 前缀 | 模块 | 示例 |
| --- | --- | --- |
| `sys_` | 平台系统 | `sys_user`, `sys_menu` |
| `mch_` | 商户管理 | `mch_info`, `mch_user` |
| `att_` | 附件模块 | `att_attachment`, `att_category` |
| `mch_message` | 商户消息 | `mch_message`, `mch_message_read` |
| `tool_` | 工具模块 | `tool_crontab`, `tool_gen_tables` |

不纳入业务前缀规范的表：

| 表名 | 说明 |
| --- | --- |
| `migrations` | Phinx 迁移记录表 |
| `saicode_table` | Codegen 历史兼容表 |
| `saicode_column` | Codegen 历史兼容表 |

## 数据库备份与定时任务

后台“运维管理 -> 数据库备份”支持手动全量备份或选表备份，备份文件保存在 `server/runtime/database_backup/`，该目录不会提交到 Git。

定时备份和过期清理复用系统自带“工具 -> 定时任务”，新增任务时选择“类任务”（对应任务类型值 `3`），调用目标和参数如下：

初始化种子会默认写入两条定时任务：每天 02:00 执行全量分卷备份，每 14 天 03:00 执行过期备份清理。

定时备份全部表：

```json
调用目标: plugin\admin\app\task\DatabaseBackupTask
任务参数: {"tables":["*"],"part_size":5242880}
```

清理过期备份，保留 30 天，并至少保留最近 10 份：

```json
调用目标: plugin\admin\app\task\DatabaseBackupCleanupTask
任务参数: {"retention_days":30,"keep_latest":10}
```

数据库备份使用 PHP 直连数据库导出，不依赖服务器安装 `mysqldump`。部署时需要确保应用服务器可以访问数据库服务器的 `DB_HOST:DB_PORT`，并且数据库账号具备读取表结构、读取数据、触发器读取以及锁表相关权限。

## 标准字段

业务表默认包含以下公共字段：

| 字段 | 说明 |
| --- | --- |
| `id` | 主键 |
| `created_by` | 创建人 ID |
| `updated_by` | 更新人 ID |
| `create_time` | 创建时间 |
| `update_time` | 更新时间 |
| `delete_time` | 软删除时间，`NULL` 表示未删除 |

## 注意事项

- 迁移文件已执行后不要直接改历史生产迁移；模板初始化阶段可按当前表结构直接整理现有迁移。
- 种子文件应尽量保持幂等，可重复执行。
- 新业务模块优先放在 `server/db/migrations` 和 `server/db/seeds`，不要再使用插件内 `db/` 目录。
