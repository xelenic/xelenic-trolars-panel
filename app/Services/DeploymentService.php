<?php

namespace App\Services;

use Symfony\Component\Process\Process;

class DeploymentService
{
    /**
     * Deploy from Git repository
     */
    public function deployFromGit(string $path, string $repositoryUrl, string $branch = 'main'): array
    {
        $output = [];
        $success = true;

        try {
            // Clone if directory doesn't exist, otherwise pull
            if (!is_dir($path)) {
                $process = new Process(['git', 'clone', '-b', $branch, $repositoryUrl, $path]);
                $process->setTimeout(300);
                $process->run();
                
                if (!$process->isSuccessful()) {
                    $success = false;
                    $output[] = $process->getErrorOutput();
                    return ['success' => $success, 'output' => implode("\n", $output)];
                }
                
                $output[] = $process->getOutput();
            } else {
                // Pull latest changes
                $process = new Process(['git', 'pull', 'origin', $branch], $path);
                $process->setTimeout(300);
                $process->run();
                
                if (!$process->isSuccessful()) {
                    $success = false;
                    $output[] = $process->getErrorOutput();
                    return ['success' => $success, 'output' => implode("\n", $output)];
                }
                
                $output[] = $process->getOutput();
            }

            // Get commit hash
            $process = new Process(['git', 'rev-parse', 'HEAD'], $path);
            $process->run();
            $commitHash = trim($process->getOutput());

            return [
                'success' => $success,
                'output' => implode("\n", $output),
                'commit_hash' => $commitHash,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'output' => $e->getMessage(),
            ];
        }
    }

    /**
     * Deploy from uploaded archive
     */
    public function deployFromArchive(string $archivePath, string $destinationPath): array
    {
        try {
            if (!is_dir($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $zip = new \ZipArchive();
            if ($zip->open($archivePath) === true) {
                $zip->extractTo($destinationPath);
                $zip->close();
                unlink($archivePath); // Clean up uploaded file
                
                return [
                    'success' => true,
                    'output' => 'Archive extracted successfully',
                ];
            }

            return [
                'success' => false,
                'output' => 'Failed to open archive',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'output' => $e->getMessage(),
            ];
        }
    }
}

