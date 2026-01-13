@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 space-y-6">

        <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-gray-100">Register</h2>

        @if($errors->any())
            <div class="bg-red-200 text-red-800 p-2 rounded text-center">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                placeholder="Name"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">

            <input type="email" name="email" value="{{ old('email') }}" required
                placeholder="Email"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">

            <input type="password" name="password" required
                placeholder="Password"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">

            <input type="password" name="password_confirmation" required
                placeholder="Confirm Password"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">

            <button type="submit" class="w-full py-3 bg-purple-500 hover:bg-purple-600 text-white font-semibold rounded-lg">
                Register
            </button>
        </form>

        <p class="text-center text-gray-600 dark:text-gray-400 mt-4">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Log In</a>
        </p>
    </div>
</div>
@endsection
