<?php

namespace App\Http\Controllers;

use App\Models\Database;
use App\Services\DatabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DatabaseController extends Controller
{
    public function index()
    {
        $databases = Database::all();
        return view('databases.index', compact('databases'));
    }

    public function create()
    {
        return view('databases.create');
    }

    public function store(Request $request, DatabaseService $databaseService)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'database_name' => 'required|string|max:64|regex:/^[a-zA-Z0-9_]+$/',
            'username' => 'required|string|max:16|regex:/^[a-zA-Z0-9_]+$/',
            'password' => 'required|string|min:8',
            'host' => 'nullable|string',
            'port' => 'nullable|integer|min:1|max:65535',
        ]);

        try {
            $rootUsername = env('DB_ROOT_USERNAME', 'root');
            $rootPassword = env('DB_ROOT_PASSWORD', '');

            // Create database
            $databaseService->createDatabase(
                $request->database_name,
                $request->host ?? '127.0.0.1',
                $rootUsername,
                $rootPassword
            );

            // Create user
            $databaseService->createUser(
                $request->username,
                $request->password,
                $request->host ?? '127.0.0.1',
                $rootUsername,
                $rootPassword
            );

            // Grant privileges
            $databaseService->grantPrivileges(
                $request->username,
                $request->database_name,
                $request->host ?? '127.0.0.1',
                $rootUsername,
                $rootPassword
            );

            Database::create([
                'name' => $request->name,
                'database_name' => $request->database_name,
                'username' => $request->username,
                'password' => $request->password,
                'host' => $request->host ?? '127.0.0.1',
                'port' => $request->port ?? 3306,
            ]);

            return redirect()->route('databases.index')->with('success', 'Database created successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function query(Database $database, Request $request, DatabaseService $databaseService)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        $result = $databaseService->executeQuery(
            $database->database_name,
            $database->username,
            $database->password,
            $database->host,
            $database->port,
            $request->query
        );

        return view('databases.query', compact('database', 'result'));
    }

    public function showQueryForm(Database $database)
    {
        return view('databases.query', compact('database'));
    }

    public function destroy(Database $database, DatabaseService $databaseService)
    {
        try {
            $rootUsername = env('DB_ROOT_USERNAME', 'root');
            $rootPassword = env('DB_ROOT_PASSWORD', '');

            $databaseService->deleteDatabase(
                $database->database_name,
                $database->host,
                $rootUsername,
                $rootPassword
            );

            $databaseService->deleteUser(
                $database->username,
                $database->host,
                $rootUsername,
                $rootPassword
            );

            $database->delete();

            return redirect()->route('databases.index')->with('success', 'Database deleted successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
