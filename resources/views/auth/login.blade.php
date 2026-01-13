@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 space-y-6">

        <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-gray-100">Log In</h2>

        @if(session('status'))
            <div class="bg-green-200 text-green-800 p-2 rounded text-center">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="bg-red-200 text-red-800 p-2 rounded text-center">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                placeholder="Email"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">

            <input type="password" name="password" required
                placeholder="Password"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">

            <div class="flex justify-between items-center">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="form-checkbox">
                    <span class="ml-2 text-gray-700 dark:text-gray-300">Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-blue-500 hover:underline">Forgot password?</a>
            </div>

            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg">
                Log In
            </button>
        </form>

        <p class="text-center text-gray-600 dark:text-gray-400 mt-4">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-purple-500 hover:underline">Register</a>
        </p>
    </div>
</div>
@endsection
