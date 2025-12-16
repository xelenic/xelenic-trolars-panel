@extends('layouts.app')

@section('title', 'SSH Terminal')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">SSH Terminal</h1>
        <a href="{{ route('ssh.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Back
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div id="terminal" class="bg-black text-green-400 p-4 rounded font-mono text-sm" style="height: 500px; overflow-y: auto;"></div>
    </div>

    <div class="mt-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
        <strong>Note:</strong> Web-based SSH terminal requires additional server-side implementation with WebSocket support.
        This is a placeholder interface.
    </div>
</div>
@endsection

