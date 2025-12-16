<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class DatabaseService
{
    /**
     * Create a new MySQL database
     */
    public function createDatabase(string $databaseName, string $host = '127.0.0.1', string $username = 'root', string $password = ''): bool
    {
        try {
            // Validate database name
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $databaseName)) {
                throw new \Exception('Invalid database name');
            }
            
            $connection = $this->getRootConnection($host, $username, $password);
            $connection->statement("CREATE DATABASE IF NOT EXISTS `" . addslashes($databaseName) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            return true;
        } catch (\Exception $e) {
            throw new \Exception("Failed to create database: " . $e->getMessage());
        }
    }

    /**
     * Delete a MySQL database
     */
    public function deleteDatabase(string $databaseName, string $host = '127.0.0.1', string $username = 'root', string $password = ''): bool
    {
        try {
            // Validate database name
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $databaseName)) {
                throw new \Exception('Invalid database name');
            }
            
            $connection = $this->getRootConnection($host, $username, $password);
            $connection->statement("DROP DATABASE IF EXISTS `" . addslashes($databaseName) . "`");
            return true;
        } catch (\Exception $e) {
            throw new \Exception("Failed to delete database: " . $e->getMessage());
        }
    }

    /**
     * Create a MySQL user
     */
    public function createUser(string $username, string $password, string $host = '127.0.0.1', string $rootUsername = 'root', string $rootPassword = ''): bool
    {
        try {
            // Validate username
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
                throw new \Exception('Invalid username');
            }
            
            $connection = $this->getRootConnection($host, $rootUsername, $rootPassword);
            $connection->statement("CREATE USER IF NOT EXISTS '" . addslashes($username) . "'@'%' IDENTIFIED BY '" . addslashes($password) . "'");
            return true;
        } catch (\Exception $e) {
            throw new \Exception("Failed to create user: " . $e->getMessage());
        }
    }

    /**
     * Grant privileges to user
     */
    public function grantPrivileges(string $username, string $databaseName, string $host = '127.0.0.1', string $rootUsername = 'root', string $rootPassword = ''): bool
    {
        try {
            // Validate inputs
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $username) || !preg_match('/^[a-zA-Z0-9_]+$/', $databaseName)) {
                throw new \Exception('Invalid username or database name');
            }
            
            $connection = $this->getRootConnection($host, $rootUsername, $rootPassword);
            $connection->statement("GRANT ALL PRIVILEGES ON `" . addslashes($databaseName) . "`.* TO '" . addslashes($username) . "'@'%'");
            $connection->statement("FLUSH PRIVILEGES");
            return true;
        } catch (\Exception $e) {
            throw new \Exception("Failed to grant privileges: " . $e->getMessage());
        }
    }

    /**
     * Delete a MySQL user
     */
    public function deleteUser(string $username, string $host = '127.0.0.1', string $rootUsername = 'root', string $rootPassword = ''): bool
    {
        try {
            // Validate username
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
                throw new \Exception('Invalid username');
            }
            
            $connection = $this->getRootConnection($host, $rootUsername, $rootPassword);
            $connection->statement("DROP USER IF EXISTS '" . addslashes($username) . "'@'%'");
            return true;
        } catch (\Exception $e) {
            throw new \Exception("Failed to delete user: " . $e->getMessage());
        }
    }

    /**
     * Execute SQL query
     */
    public function executeQuery(string $databaseName, string $username, string $password, string $host, int $port, string $query): array
    {
        try {
            $connection = $this->getDatabaseConnection($databaseName, $username, $password, $host, $port);
            $results = $connection->select($query);
            
            return [
                'success' => true,
                'data' => $results,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get root connection for administrative operations
     */
    protected function getRootConnection(string $host, string $username, string $password)
    {
        Config::set('database.connections.mysql_admin', [
            'driver' => 'mysql',
            'host' => $host,
            'port' => 3306,
            'database' => null,
            'username' => $username,
            'password' => $password,
        ]);

        return DB::connection('mysql_admin');
    }

    /**
     * Get database connection for queries
     */
    protected function getDatabaseConnection(string $databaseName, string $username, string $password, string $host, int $port)
    {
        $connectionName = 'mysql_' . md5($databaseName . $username . $host);
        
        Config::set("database.connections.{$connectionName}", [
            'driver' => 'mysql',
            'host' => $host,
            'port' => $port,
            'database' => $databaseName,
            'username' => $username,
            'password' => $password,
        ]);

        return DB::connection($connectionName);
    }
}

