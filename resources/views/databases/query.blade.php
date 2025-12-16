@extends('layouts.app')

@section('title', 'SQL Query')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">SQL Query</h1>
        <a href="{{ route('databases.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Back
        </a>
    </div>

    <div class="mb-4">
        <p class="text-gray-600">Database: <code class="bg-gray-100 px-2 py-1 rounded">{{ $database->database_name }}</code></p>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="POST" action="{{ route('databases.query', $database) }}">
            @csrf
            <div class="mb-4">
                <label for="query" class="block text-gray-700 text-sm font-bold mb-2">SQL Query</label>
                <textarea name="query" id="query" rows="5" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md font-mono"
                    placeholder="SELECT * FROM table_name;">{{ old('query') }}</textarea>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Execute Query
            </button>
        </form>
    </div>

    @if(isset($result))
        @if($result['success'])
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Results</h2>
                @if(!empty($result['data']))
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @foreach(array_keys((array)$result['data'][0]) as $column)
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ $column }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($result['data'] as $row)
                                    <tr>
                                        @foreach((array)$row as $value)
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $value }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">Query executed successfully but returned no results.</p>
                @endif
            </div>
        @else
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <strong>Error:</strong> {{ $result['error'] ?? 'Unknown error' }}
            </div>
        @endif
    @endif
</div>
@endsection

