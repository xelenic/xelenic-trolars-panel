@extends('layouts.app')

@section('title', 'Deployments')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Website Deployments</h1>
        <a href="{{ route('deployments.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Add Website
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Domain</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Path</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($websites as $website)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $website->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $website->domain ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap"><code class="text-xs">{{ $website->path }}</code></td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($website->deployment_type) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap space-x-2">
                        <form method="POST" action="{{ route('deployments.deploy', $website) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-blue-600 hover:text-blue-900">Deploy</button>
                        </form>
                        <form method="POST" action="{{ route('deployments.destroy', $website) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')"
                                class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No websites found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

