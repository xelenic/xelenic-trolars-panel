<?php

namespace App\Services;

class SystemInfoService
{
    /**
     * Get CPU usage percentage
     */
    public function getCpuUsage(): float
    {
        $load = sys_getloadavg();
        return $load[0] ?? 0;
    }

    /**
     * Get memory information
     */
    public function getMemoryInfo(): array
    {
        $memInfo = [];
        
        if (PHP_OS_FAMILY === 'Linux') {
            $meminfo = file_get_contents('/proc/meminfo');
            preg_match('/MemTotal:\s+(\d+)\s+kB/', $meminfo, $total);
            preg_match('/MemAvailable:\s+(\d+)\s+kB/', $meminfo, $available);
            preg_match('/MemFree:\s+(\d+)\s+kB/', $meminfo, $free);
            
            $total = isset($total[1]) ? (int)$total[1] * 1024 : 0;
            $available = isset($available[1]) ? (int)$available[1] * 1024 : 0;
            $free = isset($free[1]) ? (int)$free[1] * 1024 : 0;
            $used = $total - $free;
        } else {
            // For macOS/Unix
            exec('vm_stat', $output);
            $total = 0;
            $free = 0;
            foreach ($output as $line) {
                if (preg_match('/Pages free:\s+(\d+)/', $line, $matches)) {
                    $free = (int)$matches[1] * 4096; // 4KB pages
                }
            }
            $used = 0;
            $available = $free;
        }

        return [
            'total' => $total,
            'used' => $used,
            'free' => $free,
            'available' => $available,
            'percentage' => $total > 0 ? round(($used / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Get disk usage information
     */
    public function getDiskInfo(): array
    {
        $total = disk_total_space('/');
        $free = disk_free_space('/');
        $used = $total - $free;

        return [
            'total' => $total,
            'used' => $used,
            'free' => $free,
            'percentage' => $total > 0 ? round(($used / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Get system uptime
     */
    public function getUptime(): int
    {
        if (PHP_OS_FAMILY === 'Linux') {
            $uptime = file_get_contents('/proc/uptime');
            return (int)explode(' ', $uptime)[0];
        } else {
            // macOS
            exec('sysctl -n kern.boottime', $output);
            if (!empty($output)) {
                preg_match('/sec = (\d+)/', $output[0], $matches);
                if (isset($matches[1])) {
                    return time() - (int)$matches[1];
                }
            }
        }
        return 0;
    }

    /**
     * Get all system information
     */
    public function getAllInfo(): array
    {
        return [
            'cpu' => [
                'load' => $this->getCpuUsage(),
                'cores' => (int)shell_exec('nproc') ?: 1,
            ],
            'memory' => $this->getMemoryInfo(),
            'disk' => $this->getDiskInfo(),
            'uptime' => $this->getUptime(),
            'os' => PHP_OS,
            'php_version' => PHP_VERSION,
        ];
    }
}

