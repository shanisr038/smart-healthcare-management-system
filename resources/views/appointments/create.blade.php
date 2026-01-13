@extends('layouts.main')

@section('content')
<div class="max-w-2xl mx-auto mt-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Book Appointment</h2>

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

    <form method="POST" action="{{ route('appointments.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Select Doctor</label>
            <select name="doctor_id" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required>
                <option value="">-- Choose Doctor --</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}">
                        Dr. {{ $doctor->name }} ({{ $doctor->availabilities->pluck('day')->implode(', ') }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Appointment Date</label>
            <input type="date" name="appointment_date" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Appointment Time</label>
            <input type="time" name="appointment_time" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required>
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold">
            Book Appointment
        </button>
    </form>
</div>
@endsection
