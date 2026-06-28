#!/usr/bin/env bash
set -Eeuo pipefail

# 在 Linux 构建机执行：
#   bash scripts/build-server-release.sh
#
# 推荐构建环境：
#   Ubuntu 22.04 / PHP 8.2 / Linux x86_64
#   构建机 PHP 版本和扩展应尽量与最终静态 PHP 一致。
#
# 构建前建议检查：
#   php -v
#   php -m
#   composer check-platform-reqs
#
# 输出目录：
#   server/build/releases/server-release-YYYYmmddHHMMSS/
#
# 构建过程：
#   源码目录只作为输入读取，脚本会复制 server 到临时目录构建。
#   除 server/build/releases 产物外，不会在项目目录生成 vendor/runtime/phar 等副产物。
#
# 产物：
#   runtime.tar.gz  运行包：二进制、public、.env.example、运行说明
#   ops.tar.gz      运维包：迁移、种子、Phinx 配置、composer/vendor、迁移脚本

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SOURCE_SERVER_DIR="${ROOT_DIR}/server"
STAMP="$(date +%Y%m%d%H%M%S)"
RELEASE_NAME="${RELEASE_NAME:-server-release-${STAMP}}"
RELEASE_ROOT="${RELEASE_ROOT:-${SOURCE_SERVER_DIR}/build/releases}"
RELEASE_DIR="${RELEASE_ROOT}/${RELEASE_NAME}"
RUNTIME_DIR="${RELEASE_DIR}/runtime"
OPS_DIR="${RELEASE_DIR}/ops"
WORK_ROOT="${BUILD_WORK_DIR:-/tmp/saas-server-release-${STAMP}-$$}"
WORK_SERVER_DIR="${WORK_ROOT}/server"

log() {
    printf '\033[1;32m[release]\033[0m %s\n' "$*"
}

fail() {
    printf '\033[1;31m[release:error]\033[0m %s\n' "$*" >&2
    exit 1
}

require_command() {
    command -v "$1" >/dev/null 2>&1 || fail "缺少命令：$1"
}

copy_path() {
    local source_path="$1"
    local target_path="$2"

    if [ -e "${source_path}" ]; then
        mkdir -p "$(dirname "${target_path}")"
        cp -a "${source_path}" "${target_path}"
    fi
}

cleanup() {
    if [ "${KEEP_BUILD_WORK:-0}" != "1" ] && [ -n "${WORK_ROOT:-}" ] && [ -d "${WORK_ROOT}" ]; then
        rm -rf "${WORK_ROOT}"
    fi
}

trap cleanup EXIT

require_command php
require_command composer
require_command tar

[ -d "${SOURCE_SERVER_DIR}" ] || fail "找不到 server 目录：${SOURCE_SERVER_DIR}"
[ -f "${SOURCE_SERVER_DIR}/webman" ] || fail "找不到 webman 命令入口：${SOURCE_SERVER_DIR}/webman"

log "项目根目录：${ROOT_DIR}"
log "后端目录：${SOURCE_SERVER_DIR}"
log "临时构建目录：${WORK_SERVER_DIR}"
log "发布目录：${RELEASE_DIR}"

rm -rf "${WORK_ROOT}"
mkdir -p "${WORK_SERVER_DIR}" "${RELEASE_ROOT}"

log "复制后端源码到临时目录"
(
    cd "${SOURCE_SERVER_DIR}"
    tar \
        --exclude='./build' \
        --exclude='./runtime' \
        --exclude='./vendor' \
        --exclude='./.env' \
        --exclude='./.env.*' \
        --exclude='./webman.phar' \
        --exclude='./webman.bin' \
        --exclude='./server.bin' \
        -cf - .
) | (
    cd "${WORK_SERVER_DIR}"
    tar -xf -
)

copy_path "${SOURCE_SERVER_DIR}/.env.example" "${WORK_SERVER_DIR}/.env.example"

cd "${WORK_SERVER_DIR}"

if [ "${SKIP_COMPOSER:-0}" != "1" ]; then
    log "安装生产依赖"
    composer install --no-dev --optimize-autoloader
else
    log "跳过 composer install"
fi

if [ "${SKIP_BUILD:-0}" != "1" ]; then
    log "构建二进制"
    php -d phar.readonly=0 webman build:bin
else
    log "跳过 php webman build:bin"
fi

BIN_FILE="$(find "${WORK_SERVER_DIR}/build" -maxdepth 1 -type f -name '*.bin' -printf '%T@ %p\n' 2>/dev/null | sort -nr | awk 'NR==1 {print $2}')"
[ -n "${BIN_FILE}" ] || fail "没有在 ${WORK_SERVER_DIR}/build 下找到 .bin 产物"

rm -rf "${RELEASE_DIR}"
mkdir -p "${RUNTIME_DIR}" "${OPS_DIR}"

log "生成运行包目录"
cp -a "${BIN_FILE}" "${RUNTIME_DIR}/$(basename "${BIN_FILE}")"
chmod +x "${RUNTIME_DIR}/$(basename "${BIN_FILE}")"
copy_path "${WORK_SERVER_DIR}/.env.example" "${RUNTIME_DIR}/.env.example"
copy_path "${WORK_SERVER_DIR}/public" "${RUNTIME_DIR}/public"

cat > "${RUNTIME_DIR}/README.md" <<EOF
# 后端运行包

## 文件说明

- \`$(basename "${BIN_FILE}")\`：后端二进制服务文件
- \`.env.example\`：环境变量示例，生产环境请复制为 \`.env\` 并填写真实配置
- \`public/\`：公开静态资源目录

## 启动

\`\`\`bash
cp .env.example .env
chmod +x $(basename "${BIN_FILE}")
./$(basename "${BIN_FILE}") -m
./$(basename "${BIN_FILE}") start -d
\`\`\`

## 注意

- 数据库迁移和种子不在运行包内执行，请使用同批次 \`ops.tar.gz\`
- 上传、备份、日志、runtime 建议使用外部目录或挂载盘
EOF

log "生成运维包目录"
copy_path "${WORK_SERVER_DIR}/db" "${OPS_DIR}/db"
copy_path "${WORK_SERVER_DIR}/composer.json" "${OPS_DIR}/composer.json"
copy_path "${WORK_SERVER_DIR}/composer.lock" "${OPS_DIR}/composer.lock"
copy_path "${WORK_SERVER_DIR}/vendor" "${OPS_DIR}/vendor"
copy_path "${WORK_SERVER_DIR}/.env.example" "${OPS_DIR}/.env.example"

cat > "${OPS_DIR}/migrate.sh" <<'EOF'
#!/usr/bin/env bash
set -Eeuo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")"

if [ ! -f ".env" ]; then
    echo "[ops:error] 缺少 .env，请先复制 .env.example 并填写生产数据库配置" >&2
    exit 1
fi

php vendor/bin/phinx migrate -c db/config/phinx.php
EOF

cat > "${OPS_DIR}/seed.sh" <<'EOF'
#!/usr/bin/env bash
set -Eeuo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")"

if [ ! -f ".env" ]; then
    echo "[ops:error] 缺少 .env，请先复制 .env.example 并填写生产数据库配置" >&2
    exit 1
fi

php vendor/bin/phinx seed:run -c db/config/phinx.php
EOF

chmod +x "${OPS_DIR}/migrate.sh" "${OPS_DIR}/seed.sh"

cat > "${OPS_DIR}/README.md" <<'EOF'
# 后端数据库运维包

## 文件说明

- `db/migrations/`：数据库迁移文件
- `db/seeds/`：数据库种子文件
- `db/config/phinx.php`：Phinx 配置
- `vendor/bin/phinx`：迁移执行入口
- `migrate.sh`：执行迁移
- `seed.sh`：执行种子

## 执行迁移

```bash
cp .env.example .env
vim .env
./migrate.sh
```

## 初始化环境执行种子

```bash
./seed.sh
```

生产环境已有数据时，不要随意执行种子，避免覆盖或追加测试数据。
EOF

log "压缩发布包"
(
    cd "${RELEASE_DIR}"
    tar -czf runtime.tar.gz runtime
    tar -czf ops.tar.gz ops
)

cat > "${RELEASE_DIR}/README.md" <<EOF
# ${RELEASE_NAME}

## 产物

- \`runtime.tar.gz\`：后端运行包
- \`ops.tar.gz\`：数据库迁移/种子运维包

## 推荐上线顺序

1. 解压 \`ops.tar.gz\`，配置 \`.env\`
2. 执行 \`./migrate.sh\`
3. 初始化环境按需执行 \`./seed.sh\`
4. 解压 \`runtime.tar.gz\`，配置生产 \`.env\`
5. 执行 \`./$(basename "${BIN_FILE}") -m\`
6. 执行 \`./$(basename "${BIN_FILE}") start -d\`
EOF

log "完成"
log "运行包：${RELEASE_DIR}/runtime.tar.gz"
log "运维包：${RELEASE_DIR}/ops.tar.gz"
