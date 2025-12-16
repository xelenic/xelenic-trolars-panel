@extends('layouts.app')

@section('title', 'Add Website')

@section('content')
<div>
    <h1 class="text-3xl font-bold mb-6">Add Website</h1>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('deployments.store') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Website Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="domain" class="block text-gray-700 text-sm font-bold mb-2">Domain (optional)</label>
                <input type="text" name="domain" id="domain" value="{{ old('domain') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <div class="mb-4">
                <label for="path" class="block text-gray-700 text-sm font-bold mb-2">Deployment Path</label>
                <input type="text" name="path" id="path" value="{{ old('path') }}" required
                    placeholder="/var/www/example.com"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md">
                @error('path')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="deployment_type" class="block text-gray-700 text-sm font-bold mb-2">Deployment Type</label>
                <select name="deployment_type" id="deployment_type" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md"
                    onchange="toggleGitFields()">
                    <option value="git" {{ old('deployment_type') === 'git' ? 'selected' : '' }}>Git</option>
                    <option value="upload" {{ old('deployment_type') === 'upload' ? 'selected' : '' }}>Upload</option>
                </select>
            </div>

            <div id="gitFields" class="mb-4">
                <div class="mb-4">
                    <label for="repository_url" class="block text-gray-700 text-sm font-bold mb-2">Repository URL</label>
                    <input type="url" name="repository_url" id="repository_url" value="{{ old('repository_url') }}"
                        placeholder="https://github.com/user/repo.git"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    @error('repository_url')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="branch" class="block text-gray-700 text-sm font-bold mb-2">Branch</label>
                    <input type="text" name="branch" id="branch" value="{{ old('branch', 'main') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('deployments.index') }}" 
                    class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Create Website
                </button>
            </div>
        </form>
    </div>

    <script>
    function toggleGitFields() {
        const type = document.getElementById('deployment_type').value;
        const gitFields = document.getElementById('gitFields');
        if (type === 'git') {
            gitFields.style.display = 'block';
        } else {
            gitFields.style.display = 'none';
        }
    }
    toggleGitFields();
    </script>
</div>
@endsection

