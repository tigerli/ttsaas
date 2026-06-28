<?php
return [
    // 是否启用 webman/console 打包能力。
    'enable' => true,

    // 打包输出目录，执行 php webman build:bin 后默认输出到 server/build。
    'build_dir'  => BASE_PATH . DIRECTORY_SEPARATOR . 'build',

    // PHAR 包文件名，执行 php webman build:phar 时使用。
    'phar_filename' => 'webman.phar',

    // PHAR 归档格式，可选 Phar::PHAR、Phar::TAR、Phar::ZIP。
    'phar_format' => Phar::PHAR,

    // PHAR 压缩方式，可选 Phar::NONE、Phar::GZ、Phar::BZ2。
    'phar_compression' => Phar::NONE,

    // 二进制可执行文件名，执行 php webman build:bin 后生成 webman.bin。
    'bin_filename' => 'server.bin',

    // PHAR 签名算法，可选 Phar::MD5、Phar::SHA1、Phar::SHA256、Phar::SHA512、Phar::OPENSSL。
    'signature_algorithm' => Phar::SHA256,

    // 使用 Phar::OPENSSL 签名时填写证书或 OpenSSL 私钥文件路径；不使用时留空。
    'private_key_file'  => '',

    // 打包文件过滤正则。
    // 当前排除：Git/IDE 配置、runtime、vendor-bin、build、vendor/webman/admin 等不应进入发布包的目录。
    'exclude_pattern'   => '#^(?!.*(composer.json|/.github/|/.idea/|/.git/|/.setting/|/runtime/|/vendor-bin/|/build/|/vendor/webman/admin/))(.*)$#',

    // 指定排除文件。
    // .env 包含生产密钥，必须部署时单独放到 webman.bin 同级目录，不要打进二进制。
    // composer 文件、start.php、历史打包产物也不应进入新的发布包。
    'exclude_files'     => [
        '.env',
        'LICENSE',
        'composer.json',
        'composer.lock',
        'start.php',
        'webman.phar',
        'webman.bin'
    ],

    // 打包后的静态 PHP 运行时 php.ini 附加配置。
    // 如果 ./webman.bin -m 检查发现扩展或 ini 配置不符合预期，可在这里补充。
    'custom_ini' => '
memory_limit = 256M
    ',
];
