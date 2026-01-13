@extends('layouts.app')


@section('content')
<div class="max-w-4xl mx-auto mt-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Patient Dashboard</h1>
    <p class="mb-6 text-gray-700 dark:text-gray-200">Welcome, {{ auth()->user()->name }}!</p>

    <div class="flex flex-col md:flex-row gap-4">
        <a href="{{ route('appointments.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold text-center">
            Book Appointment
        </a>
        <a href="{{ route('medical-records.patient') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-semibold text-center">
            My Medical Records
        </a>
        <a href="{{ route('symptom-checker') }}" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded font-semibold text-center">
            AI Symptom Checker
        </a>
    </div>
</div>
@endsection
