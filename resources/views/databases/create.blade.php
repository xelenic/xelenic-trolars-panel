@extends('layouts.app')

@section('title', 'Create Database')

@section('content')
<div>
    <h1 class="text-3xl font-bold mb-6">Create Database</h1>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('databases.store') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Database Name (Display)</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="database_name" class="block text-gray-700 text-sm font-bold mb-2">Database Name (MySQL)</label>
                <input type="text" name="database_name" id="database_name" value="{{ old('database_name') }}" required
                    pattern="[a-zA-Z0-9_]+" title="Only letters, numbers, and underscores allowed"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('database_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" required
                    pattern="[a-zA-Z0-9_]+" title="Only letters, numbers, and underscores allowed"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" id="password" value="{{ old('password') }}" required minlength="8"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="host" class="block text-gray-700 text-sm font-bold mb-2">Host</label>
                <input type="text" name="host" id="host" value="{{ old('host', '127.0.0.1') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <div class="mb-4">
                <label for="port" class="block text-gray-700 text-sm font-bold mb-2">Port</label>
                <input type="number" name="port" id="port" value="{{ old('port', 3306) }}" min="1" max="65535"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('databases.index') }}" 
                    class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Create Database
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

