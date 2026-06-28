<?php

$rootPath = dirname(__DIR__, 2);
$autoload = $rootPath . '/vendor/autoload.php';

if (is_file($autoload)) {
    require_once $autoload;
}

if (class_exists(\Dotenv\Dotenv::class) && is_file($rootPath . '/.env')) {
    if (method_exists(\Dotenv\Dotenv::class, 'createUnsafeMutable')) {
        \Dotenv\Dotenv::createUnsafeMutable($rootPath)->safeLoad();
    } else {
        \Dotenv\Dotenv::createMutable($rootPath)->safeLoad();
    }
}

$env = static function (string $key, mixed $default = null): mixed {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    return ($value === false || $value === null || $value === '') ? $default : $value;
};

$database = static function (?string $name = null) use ($env): array {
    return [
        'adapter' => $env('DB_TYPE', 'mysql'),
        'host' => $env('DB_HOST', '127.0.0.1'),
        'name' => $name ?? $env('DB_NAME', 'saas_base'),
        'user' => $env('DB_USER', 'root'),
        'pass' => $env('DB_PASSWORD', ''),
        'port' => (int) $env('DB_PORT', 3306),
        'charset' => $env('DB_CHARSET', 'utf8mb4'),
    ];
};

$appEnv = strtolower((string) $env('APP_ENV', 'dev'));
$defaultEnvironment = match ($appEnv) {
    'prod', 'production' => 'production',
    'test', 'testing' => 'testing',
    default => 'development',
};

$dbName = (string) $env('DB_NAME', 'saas_base');
$testDbName = (string) $env('DB_TEST_NAME', $dbName . '_test');

return [
    'paths' => [
        'migrations' => 'db/migrations',
        'seeds' => 'db/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'migrations',
        'default_environment' => $defaultEnvironment,
        'production' => $database($dbName),
        'development' => $database($dbName),
        'testing' => $database($testDbName),
    ],
    'version_order' => 'creation',
];
