@extends('layouts.main')

@section('content')
<div class="max-w-2xl mx-auto mt-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Doctor Profile</h2>

    @if(session('success'))
        <div class="bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-100 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('doctor.profile.update') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Specialization</label>
            <input type="text" name="specialization" value="{{ $profile->specialization ?? '' }}" 
                   class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Experience (years)</label>
            <input type="number" name="experience" value="{{ $profile->experience ?? '' }}" 
                   class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700 dark:text-gray-200">Phone</label>
            <input type="text" name="phone" value="{{ $profile->phone ?? '' }}" 
                   class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold">
            Save Profile
        </button>
    </form>
</div>
@endsection
