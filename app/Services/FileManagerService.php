<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileManagerService
{
    /**
     * Get base path for file operations
     */
    protected function getBasePath(): string
    {
        return base_path();
    }

    /**
     * Validate and sanitize path
     */
    protected function sanitizePath(string $path): string
    {
        // Remove any attempts to go outside base path
        $path = str_replace('..', '', $path);
        $path = ltrim($path, '/');
        
        $basePath = $this->getBasePath();
        $basePathReal = realpath($basePath);
        
        // Handle empty path (root)
        if (empty($path)) {
            return $basePathReal;
        }
        
        $fullPath = realpath($basePath . '/' . $path);
        
        // Ensure path is within base path
        if (!$fullPath || !Str::startsWith($fullPath, $basePathReal)) {
            throw new \Exception('Invalid path');
        }
        
        return $fullPath;
    }

    /**
     * List directory contents
     */
    public function listDirectory(string $path = ''): array
    {
        $fullPath = $this->sanitizePath($path);
        
        if (!is_dir($fullPath)) {
            throw new \Exception('Path is not a directory');
        }

        $items = [];
        $files = scandir($fullPath);
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            
            $itemPath = $fullPath . '/' . $file;
            $items[] = [
                'name' => $file,
                'path' => str_replace($this->getBasePath() . '/', '', $itemPath),
                'type' => is_dir($itemPath) ? 'directory' : 'file',
                'size' => is_file($itemPath) ? filesize($itemPath) : 0,
                'modified' => filemtime($itemPath),
                'permissions' => substr(sprintf('%o', fileperms($itemPath)), -4),
            ];
        }

        return $items;
    }

    /**
     * Read file contents
     */
    public function readFile(string $path): string
    {
        $fullPath = $this->sanitizePath($path);
        
        if (!is_file($fullPath)) {
            throw new \Exception('File does not exist');
        }

        return file_get_contents($fullPath);
    }

    /**
     * Write file contents
     */
    public function writeFile(string $path, string $content): bool
    {
        $fullPath = $this->sanitizePath($path);
        
        $directory = dirname($fullPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        return file_put_contents($fullPath, $content) !== false;
    }

    /**
     * Create directory
     */
    public function createDirectory(string $path): bool
    {
        $fullPath = $this->sanitizePath($path);
        
        return mkdir($fullPath, 0755, true);
    }

    /**
     * Delete file or directory
     */
    public function delete(string $path): bool
    {
        $fullPath = $this->sanitizePath($path);
        
        if (is_dir($fullPath)) {
            return $this->deleteDirectory($fullPath);
        }
        
        return unlink($fullPath);
    }

    /**
     * Recursively delete directory
     */
    protected function deleteDirectory(string $dir): bool
    {
        if (!is_dir($dir)) {
            return false;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
        }

        return rmdir($dir);
    }

    /**
     * Upload file
     */
    public function uploadFile(string $destination, $file): bool
    {
        $fullPath = $this->sanitizePath($destination);
        $directory = dirname($fullPath);
        
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        return move_uploaded_file($file->getPathname(), $fullPath);
    }
}

