<h2 style="margin-top: 30px;">数据库迁移 - <a href="https://tsy12321.gitbooks.io/phinx-doc/content/installation.html" target="_blank">Phinx 文档</a></h2>

## 环境说明

| 环境          | 数据库         | 配置说明                                   |
| ------------- | -------------- | ------------------------------------------ |
| `development` | `.env` 的 `DB_NAME` | 开发环境默认数据库 |
| `testing`     | `.env` 的 `DB_TEST_NAME`，未配置时为 `{DB_NAME}_test` | 测试环境数据库 |

配置文件: `server/db/config/phinx.php`

> **注意**: 执行迁移和种子必须显式带上 `-c db/config/phinx.php`。该配置会读取 `server/.env` 中的数据库连接信息，避免手动维护多份数据库配置。

---

## 迁移文件管理

### 创建迁移文件

```bash
# ==================== development 环境 ====================

vendor/bin/phinx create CreateTableName -e development -c db/config/phinx.php

# ==================== testing 环境 ====================

vendor/bin/phinx create CreateTableName -e testing -c db/config/phinx.php
```

### 执行迁移

```bash
# ==================== development 环境 ====================

# 执行所有未执行的迁移
vendor/bin/phinx migrate -e development -c db/config/phinx.php

# 执行到指定版本
vendor/bin/phinx migrate -e development -c db/config/phinx.php -t 20260416000001

# 查看迁移状态
vendor/bin/phinx status -e development -c db/config/phinx.php

# ==================== testing 环境 ====================

vendor/bin/phinx migrate -e testing -c db/config/phinx.php
vendor/bin/phinx migrate -e testing -c db/config/phinx.php -t 20260416000001
vendor/bin/phinx status -e testing -c db/config/phinx.php
```

### 回滚迁移

```bash
# ==================== development 环境 ====================

# 回滚最近一次迁移
vendor/bin/phinx rollback -e development -c db/config/phinx.php

# 回滚到指定版本 (回滚到该版本之前)
vendor/bin/phinx rollback -e development -c db/config/phinx.php -t 20260416000001

# 回滚所有迁移
vendor/bin/phinx rollback -e development -c db/config/phinx.php -t 0

# ==================== testing 环境 ====================

vendor/bin/phinx rollback -e testing -c db/config/phinx.php
vendor/bin/phinx rollback -e testing -c db/config/phinx.php -t 20260416000001
vendor/bin/phinx rollback -e testing -c db/config/phinx.php -t 0
```

> **重要**: 迁移文件一旦代码合并后不允许再次修改。出现问题必须新建修改或删除操作文件进行处理。

---

## 数据填充 (Seeds)

### 创建种子文件

```bash
# ==================== development 环境 ====================

# 创建种子文件
vendor/bin/phinx seed:create TableNameSeeder -c db/config/phinx.php

# 执行所有种子文件
vendor/bin/phinx seed:run -e development -c db/config/phinx.php

# 执行指定种子文件
vendor/bin/phinx seed:run -e development -c db/config/phinx.php -s SysUserSeeder
vendor/bin/phinx seed:run -e development -c db/config/phinx.php -s SysMenuSeeder

# ==================== testing 环境 ====================

vendor/bin/phinx seed:create TableNameSeeder -e testing -c db/config/phinx.php
vendor/bin/phinx seed:run -e testing -c db/config/phinx.php
vendor/bin/phinx seed:run -e testing -c db/config/phinx.php -s SysUserSeeder
```

### 现有种子文件

| 文件                       | 数据量 | 说明           |
| -------------------------- | ------ | -------------- |
| `SysUserSeeder`            | 3      | 系统管理员账号 |
| `SysRoleSeeder`            | 6      | 系统角色       |
| `SysUserRoleSeeder`        | 1      | 用户角色关联   |
| `SysMenuSeeder`            | 277    | 运营平台菜单   |
| `SysDictTypeSeeder`        | 10     | 字典类型       |
| `SysDictDataSeeder`        | 29     | 字典数据       |
| `SysDeptSeeder`            | 4      | 部门数据       |
| `SysPostSeeder`            | 1      | 岗位数据       |
| `SysConfigSeeder`          | 49     | 系统配置       |
| `SysConfigGroupSeeder`     | 4      | 配置分组       |
| `AttCategorySeeder`        | 5      | 附件分类       |
| `MchMenuSeeder`            | 51     | 商户平台菜单   |
| `ToolCrontabSeeder`        | 3      | 定时任务       |

---

## 完整初始化流程

### 开发环境初始化

```bash
# 1. 执行所有迁移
vendor/bin/phinx migrate -e development -c db/config/phinx.php

# 2. 填充基础数据
vendor/bin/phinx seed:run -e development -c db/config/phinx.php
```

### 测试环境初始化

```bash
# 1. 执行所有迁移
vendor/bin/phinx migrate -e testing -c db/config/phinx.php

# 2. 填充基础数据
vendor/bin/phinx seed:run -e testing -c db/config/phinx.php
```

---

## 文件命名规范

### 创建表

```
YYYYMMDDHHMMSS_create_{表名小写}
示例: 20260416000001_create_sys_user
```

### 修改表

```
YYYYMMDDHHMMSS_modify_{表名小写_具体修改项}
示例: 20260416000099_modify_sys_user_add_avatar
```

### 删除表

```
YYYYMMDDHHMMSS_delete_{表名小写}
示例: 20260416000099_delete_art_article
```

### 种子文件

```
{表名驼峰}Seeder
示例: SysUserSeeder, SysMenuSeeder
```

---

## 常用代码示例

### 创建表 (change 方法)

```php
public function change(): void
{
    $table = $this->table('table_name', [
        'id' => false,
        'primary_key' => ['id'],
        'engine' => 'InnoDB',
        'encoding' => 'utf8mb4',
        'comment' => '表注释',
    ]);

    $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false, 'comment' => '主键'])
        ->addColumn('name', 'string', ['limit' => 100, 'comment' => '名称'])
        ->addColumn('status', 'integer', ['default' => 1, 'comment' => '状态'])
        ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
        ->addIndex(['name'], ['name' => 'idx_name'])
        ->create();
}
```

### 创建表 (up/down 方法)

```php
public function up(): void
{
    if ($this->hasTable('table_name')) {
        return;
    }
    // ... 创建表逻辑
}

public function down(): void
{
    $this->table('table_name')->drop()->save();
}
```

### 修改表

```php
$this->table('users')
    ->addColumn('email', 'string')
    ->dropColumn('old_column')
    ->renameColumn('old_name', 'new_name')
    ->changeColumn('status', 'integer', ['default' => 0])
    ->addIndex('email', ['unique' => true])
    ->addForeignKey('role_id', 'roles', 'id')
    ->save();
```

### 种子数据填充

```php
public function run(): void
{
    $data = [
        ['id' => 1, 'name' => '示例数据', 'status' => 1],
        ['id' => 2, 'name' => '测试数据', 'status' => 1],
    ];

    $this->table('table_name')->insert($data)->save();
}
```
