@extends('layouts.app')

@section('title', 'System Information')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">System Information</h1>
        <button onclick="refreshInfo()" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Refresh
        </button>
    </div>

    <div id="systemInfo" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- CPU Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">CPU</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Load Average:</span>
                    <span class="font-semibold" id="cpu-load">{{ $info['cpu']['load'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Cores:</span>
                    <span class="font-semibold" id="cpu-cores">{{ $info['cpu']['cores'] }}</span>
                </div>
            </div>
        </div>

        <!-- Memory Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Memory</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Total:</span>
                    <span class="font-semibold" id="mem-total">{{ number_format($info['memory']['total'] / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
                <div class="flex justify-between">
                    <span>Used:</span>
                    <span class="font-semibold" id="mem-used">{{ number_format($info['memory']['used'] / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
                <div class="flex justify-between">
                    <span>Free:</span>
                    <span class="font-semibold" id="mem-free">{{ number_format($info['memory']['free'] / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
                <div class="flex justify-between">
                    <span>Usage:</span>
                    <span class="font-semibold" id="mem-percentage">{{ $info['memory']['percentage'] }}%</span>
                </div>
            </div>
        </div>

        <!-- Disk Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Disk</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Total:</span>
                    <span class="font-semibold" id="disk-total">{{ number_format($info['disk']['total'] / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
                <div class="flex justify-between">
                    <span>Used:</span>
                    <span class="font-semibold" id="disk-used">{{ number_format($info['disk']['used'] / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
                <div class="flex justify-between">
                    <span>Free:</span>
                    <span class="font-semibold" id="disk-free">{{ number_format($info['disk']['free'] / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
                <div class="flex justify-between">
                    <span>Usage:</span>
                    <span class="font-semibold" id="disk-percentage">{{ $info['disk']['percentage'] }}%</span>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">System</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>OS:</span>
                    <span class="font-semibold" id="os">{{ $info['os'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span>PHP Version:</span>
                    <span class="font-semibold" id="php-version">{{ $info['php_version'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Uptime:</span>
                    <span class="font-semibold" id="uptime">{{ gmdate('H:i:s', $info['uptime']) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function refreshInfo() {
    fetch('{{ route("system.api") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('cpu-load').textContent = data.cpu.load.toFixed(2);
            document.getElementById('cpu-cores').textContent = data.cpu.cores;
            document.getElementById('mem-total').textContent = (data.memory.total / 1024 / 1024 / 1024).toFixed(2) + ' GB';
            document.getElementById('mem-used').textContent = (data.memory.used / 1024 / 1024 / 1024).toFixed(2) + ' GB';
            document.getElementById('mem-free').textContent = (data.memory.free / 1024 / 1024 / 1024).toFixed(2) + ' GB';
            document.getElementById('mem-percentage').textContent = data.memory.percentage + '%';
            document.getElementById('disk-total').textContent = (data.disk.total / 1024 / 1024 / 1024).toFixed(2) + ' GB';
            document.getElementById('disk-used').textContent = (data.disk.used / 1024 / 1024 / 1024).toFixed(2) + ' GB';
            document.getElementById('disk-free').textContent = (data.disk.free / 1024 / 1024 / 1024).toFixed(2) + ' GB';
            document.getElementById('disk-percentage').textContent = data.disk.percentage + '%';
            document.getElementById('uptime').textContent = new Date(data.uptime * 1000).toISOString().substr(11, 8);
        });
}
</script>
@endsection

