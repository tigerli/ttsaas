<?php
// +----------------------------------------------------------------------
// | saiadmin [ saiadmin快速开发框架 ]
// +----------------------------------------------------------------------
// | Author: sai <1430792918@qq.com>
// +----------------------------------------------------------------------
namespace plugin\admin\utils;

/**
 * 服务器监控信息
 */
class ServerMonitor
{
    /**
     * 获取内存信息
     * @return array
     */
    public function getMemoryInfo(): array
    {
        $totalMem = 0; // 总内存 (Bytes)
        $freeMem  = 0; // 可用/剩余内存 (Bytes)

        if (stristr(PHP_OS, 'WIN')) {
            // Windows 系统
            $cmd = 'wmic OS get FreePhysicalMemory,TotalVisibleMemorySize /format:csv';
            $output = shell_exec($cmd);
            $output = mb_convert_encoding($output ?? '', 'UTF-8', 'GBK, UTF-8, ASCII');
            $lines  = explode("\n", trim($output));

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                $parts = str_getcsv($line);

                if (count($parts) >= 3 && is_numeric($parts[1])) {
                    $freeMem  = floatval($parts[1]) * 1024;
                    $totalMem = floatval($parts[2]) * 1024;
                    break;
                }
            }
        } else {
            $memInfo = @file_get_contents('/proc/meminfo');
            if ($memInfo) {
                if (preg_match('/^MemTotal:\s+(\d+)\s+kB/m', $memInfo, $matches)) {
                    $totalMem = floatval($matches[1]) * 1024;
                }

                if (preg_match('/^MemAvailable:\s+(\d+)\s+kB/m', $memInfo, $matches)) {
                    $freeMem = floatval($matches[1]) * 1024;
                } else {
                    if (preg_match('/^MemFree:\s+(\d+)\s+kB/m', $memInfo, $matches)) {
                        $freeMem = floatval($matches[1]) * 1024;
                    }
                }
            }
        }

        $usedMem = $totalMem - $freeMem;
        $rate = ($totalMem > 0) ? ($usedMem / $totalMem) * 100 : 0;
        $phpMem = memory_get_usage(true);

        return [
            'total'     => $this->formatBytes($totalMem),
            'free'      => $this->formatBytes($freeMem),
            'used'      => $this->formatBytes($usedMem),
            'php'       => $this->formatBytes($phpMem),
            'rate'      => sprintf('%.2f', $rate) . '%',
            'raw' => [
                'total' => $totalMem,
                'free'  => $freeMem,
                'used'  => $usedMem,
                'php'   => $phpMem,
                'rate'  => round($rate, 2)
            ]
        ];
    }

    /**
     * 获取PHP及环境信息
     * @return array
     */
    public function getPhpAndEnvInfo(): array
    {
        return [
            'php_version'         => PHP_VERSION,
            'os'                  => PHP_OS,
            'project_path'        => BASE_PATH,
            'memory_limit'        => ini_get('memory_limit'),
            'max_execution_time'  => ini_get('max_execution_time'),
            'error_reporting'     => ini_get('error_reporting'),
            'display_errors'      => ini_get('display_errors'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size'       => ini_get('post_max_size'),
            'extension_dir'       => ini_get('extension_dir'),
            'loaded_extensions'   => implode(', ', get_loaded_extensions()),
        ];
    }

    /**
     * 获取磁盘信息
     * @return array
     */
    public function getDiskInfo(): array
    {
        $disk = [];

        if (stristr(PHP_OS, 'WIN')) {
            $cmd = 'wmic logicaldisk get Caption,FreeSpace,Size /format:csv';
            $output = shell_exec($cmd);
            $output = mb_convert_encoding($output ?? '', 'UTF-8', 'GBK, UTF-8, ASCII');
            $lines = explode("\n", trim($output));

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                $parts = str_getcsv($line);

                if (count($parts) >= 4 && preg_match('/^[A-Z]:$/', $parts[1])) {
                    $caption   = $parts[1];
                    $freeSpace = floatval($parts[2]);
                    $totalSize = floatval($parts[3]);

                    if ($totalSize <= 0) continue;

                    $usedSpace = $totalSize - $freeSpace;

                    $disk[] = [
                        'filesystem'     => $caption,
                        'mounted_on'     => $caption,
                        'size'           => $this->formatBytes($totalSize),
                        'available'      => $this->formatBytes($freeSpace),
                        'used'           => $this->formatBytes($usedSpace),
                        'use_percentage' => sprintf('%.2f', ($usedSpace / $totalSize) * 100) . '%',
                        'raw'            => [
                            'size'      => $totalSize,
                            'available' => $freeSpace,
                            'used'      => $usedSpace
                        ]
                    ];
                }
            }
        } else {
            $output = shell_exec('df -TP 2>/dev/null');
            $lines = explode("\n", trim($output ?? ''));
            array_shift($lines);

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                $parts = preg_split('/\s+/', $line);

                if (count($parts) >= 7) {
                    $filesystem = $parts[0];
                    $type       = $parts[1];
                    $totalKB    = floatval($parts[2]);
                    $usedKB     = floatval($parts[3]);
                    $availKB    = floatval($parts[4]);
                    $mountedOn  = $parts[6];

                    if (strpos($filesystem, 'overlay') !== false) continue;

                    $totalSize = $totalKB * 1024;
                    $usedSize  = $usedKB * 1024;
                    $freeSize  = $availKB * 1024;

                    if ($totalSize <= 0) continue;

                    $disk[] = [
                        'filesystem'     => $filesystem,
                        'type'           => $type,
                        'mounted_on'     => $mountedOn,
                        'size'           => $this->formatBytes($totalSize),
                        'available'      => $this->formatBytes($freeSize),
                        'used'           => $this->formatBytes($usedSize),
                        'use_percentage' => sprintf('%.2f', ($usedSize / $totalSize) * 100) . '%',
                        'raw'            => [
                            'size'      => $totalSize,
                            'available' => $freeSize,
                            'used'      => $usedSize
                        ]
                    ];
                }
            }
        }
        return $disk;
    }

    /**
     * 格式化字节为可读格式
     * @param int|float $bytes
     * @param int $precision
     * @return string
     */
    private function formatBytes($bytes, int $precision = 2): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $base = log($bytes, 1024);
        $suffixes = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB'];
        $class = min((int)floor($base), count($suffixes) - 1);
        return sprintf("%." . $precision . "f", $bytes / pow(1024, $class)) . ' ' . $suffixes[$class];
    }
}
