@extends('layouts.app')

@section('title', 'SSH Keys')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">SSH Keys</h1>
        <button onclick="document.getElementById('createKeyModal').classList.remove('hidden')" 
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Generate New Key
        </button>
    </div>

    <!-- Create Key Modal -->
    <div id="createKeyModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full">
            <h2 class="text-2xl font-bold mb-4">Generate SSH Key Pair</h2>
            <form method="POST" action="{{ route('ssh.store') }}">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Key Name</label>
                    <input type="text" name="name" id="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="document.getElementById('createKeyModal').classList.add('hidden')"
                        class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Generate
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Public Key</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($keys as $key)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $key->name }}</td>
                    <td class="px-6 py-4">
                        <code class="text-xs bg-gray-100 p-2 rounded block truncate max-w-md">{{ $key->public_key }}</code>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $key->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form method="POST" action="{{ route('ssh.destroy', $key) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')"
                                class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No SSH keys found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

