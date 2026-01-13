@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto mt-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">
        Add Medical Record for {{ $patient->name }}
    </h2>

    @if(session('success'))
        <div class="bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-100 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('medical-records.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="patient_id" value="{{ $patient->id }}">

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Diagnosis</label>
            <textarea name="diagnosis" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" rows="3"></textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Notes</label>
            <textarea name="notes" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" rows="3"></textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Upload Report</label>
            <input type="file" name="file" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold">
            Save Record
        </button>
    </form>
</div>
@endsection
