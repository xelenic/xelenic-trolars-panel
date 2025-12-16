@extends('layouts.app')

@section('title', 'Control Panel')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="text-center mb-12">
        <h1 class="text-5xl font-bold text-gray-800 mb-4">Website Management System</h1>
        <p class="text-xl text-gray-600">Self-hosted control panel for managing your server</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow transform hover:scale-105">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fa fa-dashboard text-6xl text-blue-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Dashboard</h3>
                <p class="text-gray-600">View system overview and statistics</p>
            </div>
        </a>

        <!-- System Info -->
        <a href="{{ route('system.index') }}" class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow transform hover:scale-105">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fa fa-server text-6xl text-green-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">System Info</h3>
                <p class="text-gray-600">Monitor CPU, memory, disk usage</p>
            </div>
        </a>

        <!-- SSH Keys -->
        <a href="{{ route('ssh.index') }}" class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow transform hover:scale-105">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fa fa-key text-6xl text-yellow-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">SSH Keys</h3>
                <p class="text-gray-600">Manage SSH key pairs</p>
            </div>
        </a>

        <!-- File Manager -->
        <a href="{{ route('files.index') }}" class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow transform hover:scale-105">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fa fa-folder text-6xl text-purple-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">File Manager</h3>
                <p class="text-gray-600">Browse and manage files</p>
            </div>
        </a>

        <!-- Deployments -->
        <a href="{{ route('deployments.index') }}" class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow transform hover:scale-105">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fa fa-rocket text-6xl text-red-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Deployments</h3>
                <p class="text-gray-600">Deploy and manage websites</p>
            </div>
        </a>

        <!-- Databases -->
        <a href="{{ route('databases.index') }}" class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow transform hover:scale-105">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fa fa-database text-6xl text-indigo-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Databases</h3>
                <p class="text-gray-600">Create and manage databases</p>
            </div>
        </a>
    </div>
</div>
@endsection
