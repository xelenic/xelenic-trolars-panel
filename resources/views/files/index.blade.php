@extends('layouts.app')

@section('title', 'File Manager')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">File Manager</h1>
        <div class="space-x-2">
            <button onclick="showCreateModal()" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                New File/Folder
            </button>
            <button onclick="showUploadModal()" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Upload
            </button>
        </div>
    </div>

    <div class="mb-4">
        <nav class="text-sm text-gray-600">
            <a href="{{ route('files.index') }}" class="hover:text-blue-500">Home</a>
            @if($path)
                @foreach(explode('/', $path) as $segment)
                    @if($segment)
                        / <a href="{{ route('files.index', ['path' => implode('/', array_slice(explode('/', $path), 0, array_search($segment, explode('/', $path)) + 1))]) }}" 
                            class="hover:text-blue-500">{{ $segment }}</a>
                    @endif
                @endforeach
            @endif
        </nav>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Modified</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($items as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($item['type'] === 'directory')
                            <a href="{{ route('files.index', ['path' => $item['path']]) }}" class="text-blue-600 hover:underline">
                                📁 {{ $item['name'] }}
                            </a>
                        @else
                            <a href="{{ route('files.show', ['path' => $item['path']]) }}" class="text-blue-600 hover:underline">
                                📄 {{ $item['name'] }}
                            </a>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($item['type'] === 'file')
                            {{ number_format($item['size'] / 1024, 2) }} KB
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ date('Y-m-d H:i:s', $item['modified']) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form method="POST" action="{{ route('files.destroy') }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="path" value="{{ $item['path'] }}">
                            <button type="submit" onclick="return confirm('Are you sure?')"
                                class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full">
            <h2 class="text-2xl font-bold mb-4">Create New</h2>
            <form method="POST" action="{{ route('files.store') }}">
                @csrf
                <input type="hidden" name="path" value="{{ $path }}">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Type</label>
                    <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        <option value="file">File</option>
                        <option value="directory">Directory</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                    <input type="text" name="name" id="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="hideCreateModal()"
                        class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Create
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full">
            <h2 class="text-2xl font-bold mb-4">Upload File</h2>
            <form method="POST" action="{{ route('files.upload') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="path" value="{{ $path }}">
                <div class="mb-4">
                    <label for="file" class="block text-gray-700 text-sm font-bold mb-2">File</label>
                    <input type="file" name="file" id="file" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="hideUploadModal()"
                        class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function showCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }
    function hideCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
    }
    function showUploadModal() {
        document.getElementById('uploadModal').classList.remove('hidden');
    }
    function hideUploadModal() {
        document.getElementById('uploadModal').classList.add('hidden');
    }
    </script>
</div>
@endsection

