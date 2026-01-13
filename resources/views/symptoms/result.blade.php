@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto mt-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Symptom Checker Result</h2>

    <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded mb-4 whitespace-pre-line text-gray-800 dark:text-gray-100">
        {{ $advice }}
    </div>

    <a href="{{ route('symptom-checker') }}" class="inline-block px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-semibold">
        Check Again
    </a>
</div>
@endsection
