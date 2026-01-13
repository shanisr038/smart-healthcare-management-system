
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto mt-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-100">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <p class="text-gray-500 dark:text-gray-300 text-sm">Total Patients</p>
            <p class="text-4xl font-bold text-blue-600">{{ $totalPatients }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <p class="text-gray-500 dark:text-gray-300 text-sm">Total Doctors</p>
            <p class="text-4xl font-bold text-green-600">{{ $totalDoctors }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <p class="text-gray-500 dark:text-gray-300 text-sm">Appointments</p>
            <p class="text-4xl font-bold text-purple-600">{{ $totalAppointments }}</p>
        </div>

    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Appointments by Status</h2>

        @forelse($appointmentsByStatus as $status => $count)
            <div class="flex justify-between border-b py-2">
                <span class="capitalize text-gray-700 dark:text-gray-200">{{ $status }}</span>
                <span class="font-bold">{{ $count }}</span>
            </div>
        @empty
            <p class="text-gray-500 dark:text-gray-300">No appointments yet.</p>
        @endforelse
    </div>
</div>
@endsection
