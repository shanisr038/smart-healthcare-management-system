@extends('layouts.app')


@section('content')
<div class="max-w-4xl mx-auto mt-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Doctor Dashboard</h1>
    <p class="mb-6 text-gray-700 dark:text-gray-200">Welcome, Dr. {{ auth()->user()->name }}!</p>

    <div class="flex flex-col md:flex-row gap-4">
        <a href="{{ route('doctor.availability') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold text-center">
            Manage Availability
        </a>
        <a href="{{ route('doctor.appointments') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-semibold text-center">
            View Appointments
        </a>
        <a href="{{ route('doctor.profile.edit') }}" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-semibold text-center">
            Edit Profile
        </a>
    </div>
</div>
@endsection
