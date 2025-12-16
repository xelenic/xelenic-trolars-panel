@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div>
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">CPU Usage</h3>
            <p class="text-3xl font-bold">{{ number_format($systemInfo['cpu']['load'], 2) }}</p>
            <p class="text-sm text-gray-500">Load Average ({{ $systemInfo['cpu']['cores'] }} cores)</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Memory Usage</h3>
            <p class="text-3xl font-bold">{{ number_format($systemInfo['memory']['percentage'], 1) }}%</p>
            <p class="text-sm text-gray-500">
                {{ number_format($systemInfo['memory']['used'] / 1024 / 1024 / 1024, 2) }} GB / 
                {{ number_format($systemInfo['memory']['total'] / 1024 / 1024 / 1024, 2) }} GB
            </p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Disk Usage</h3>
            <p class="text-3xl font-bold">{{ number_format($systemInfo['disk']['percentage'], 1) }}%</p>
            <p class="text-sm text-gray-500">
                {{ number_format($systemInfo['disk']['used'] / 1024 / 1024 / 1024, 2) }} GB / 
                {{ number_format($systemInfo['disk']['total'] / 1024 / 1024 / 1024, 2) }} GB
            </p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">System Information</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Operating System</p>
                <p class="font-semibold">{{ $systemInfo['os'] }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">PHP Version</p>
                <p class="font-semibold">{{ $systemInfo['php_version'] }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Uptime</p>
                <p class="font-semibold">{{ gmdate('H:i:s', $systemInfo['uptime']) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

