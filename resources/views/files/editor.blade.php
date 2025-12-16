@extends('layouts.app')

@section('title', 'File Editor')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">File Editor</h1>
        <div class="space-x-2">
            <a href="{{ route('files.index', ['path' => dirname($path)]) }}" 
                class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back
            </a>
            <button onclick="document.getElementById('fileForm').submit()" 
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Save
            </button>
        </div>
    </div>

    <div class="mb-4">
        <p class="text-gray-600">Editing: <code class="bg-gray-100 px-2 py-1 rounded">{{ $path }}</code></p>
    </div>

    <form id="fileForm" method="POST" action="{{ route('files.update') }}">
        @csrf
        <input type="hidden" name="path" value="{{ $path }}">
        <div class="bg-white rounded-lg shadow">
            <textarea name="content" id="editor" 
                class="w-full h-screen p-4 font-mono text-sm border-0 focus:outline-none"
                style="min-height: 600px;">{{ $content }}</textarea>
        </div>
    </form>
</div>
@endsection

