@extends('layouts.main')

@section('content')
<div class="max-w-2xl mx-auto mt-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">My Availability</h2>

    @if(session('success'))
        <div class="bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-100 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('doctor.availability.store') }}" class="mb-6">
        @csrf
        <div class="flex flex-col md:flex-row gap-4 mb-4">
            <select name="day" class="flex-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required>
                <option value="">Select Day</option>
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
                <option>Thursday</option>
                <option>Friday</option>
            </select>

            <input type="time" name="start_time" class="flex-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required>
            <input type="time" name="end_time" class="flex-1 p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required>
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold">
            Add Availability
        </button>
    </form>

    <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-gray-100">Current Availability</h3>
    <ul class="space-y-2">
        @foreach($availabilities as $a)
            <li class="p-2 bg-gray-100 dark:bg-gray-700 rounded">
                {{ $a->day }} : {{ \Carbon\Carbon::parse($a->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($a->end_time)->format('H:i') }}
            </li>
        @endforeach
    </ul>
</div>
@endsection
