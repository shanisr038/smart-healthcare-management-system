@extends('layouts.main')

@section('content')
<div class="max-w-4xl mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">My Medical Records</h2>

    <div class="overflow-x-auto bg-white dark:bg-gray-800 shadow rounded">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">Doctor</th>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">Diagnosis</th>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">Notes</th>
                    <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-200">File</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($records as $record)
                    <tr>
                        <td class="px-4 py-2">{{ $record->doctor->name }}</td>
                        <td class="px-4 py-2">{{ $record->diagnosis }}</td>
                        <td class="px-4 py-2">{{ $record->notes }}</td>
                        <td class="px-4 py-2">
                            @if($record->file)
                                <a href="{{ asset('storage/'.$record->file) }}" target="_blank" class="text-blue-600 dark:text-blue-400 underline">View</a>
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
