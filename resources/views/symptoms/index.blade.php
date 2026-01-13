@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto mt-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">AI Symptom Checker</h2>

    @if(session('success'))
        <div class="bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-100 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-100 p-3 rounded mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('symptom-checker.check') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Describe your symptoms</label>
            <textarea name="symptoms" rows="5" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" placeholder="e.g., headache, fever, cough"></textarea>
        </div>

        <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-semibold">
            Check Symptoms
        </button>
    </form>
</div>
@endsection
