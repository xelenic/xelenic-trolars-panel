@extends('layouts.app')

@section('title', 'Databases')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Databases</h1>
        <a href="{{ route('databases.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Create Database
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Database</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Host</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($databases as $database)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $database->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap"><code class="text-xs">{{ $database->database_name }}</code></td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $database->username }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $database->host }}:{{ $database->port }}</td>
                    <td class="px-6 py-4 whitespace-nowrap space-x-2">
                        <a href="{{ route('databases.query', $database) }}" 
                            class="text-blue-600 hover:text-blue-900">Query</a>
                        <form method="POST" action="{{ route('databases.destroy', $database) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure? This will delete the database and user!')"
                                class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No databases found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

