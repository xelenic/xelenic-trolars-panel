<?php

namespace App\Services;

use phpseclib3\Crypt\PublicKeyLoader;
use phpseclib3\Net\SSH2;

class SSHService
{
    /**
     * Generate a new SSH key pair
     */
    public function generateKeyPair(string $comment = ''): array
    {
        $key = \phpseclib3\Crypt\RSA::createKey(4096);
        
        return [
            'private_key' => $key->toString('PKCS8'),
            'public_key' => $key->getPublicKey()->toString('OpenSSH', ['comment' => $comment]),
        ];
    }

    /**
     * Execute a command via SSH
     */
    public function executeCommand(string $host, string $username, string $privateKey, string $command): string
    {
        $key = PublicKeyLoader::load($privateKey);
        
        $ssh = new SSH2($host);
        if (!$ssh->login($username, $key)) {
            throw new \Exception('SSH login failed');
        }

        return $ssh->exec($command);
    }

    /**
     * Test SSH connection
     */
    public function testConnection(string $host, string $username, string $privateKey): bool
    {
        try {
            $key = PublicKeyLoader::load($privateKey);
            $ssh = new SSH2($host);
            return $ssh->login($username, $key);
        } catch (\Exception $e) {
            return false;
        }
    }
}

