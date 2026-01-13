@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 space-y-6">

        <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-gray-100">Reset Password</h2>

        @if($errors->any())
            <div class="bg-red-200 text-red-800 p-2 rounded text-center">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                placeholder="Email"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">

            <input type="password" name="password" required
                placeholder="Password"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">

            <input type="password" name="password_confirmation" required
                placeholder="Confirm Password"
                class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">

            <button type="submit" class="w-full py-3 bg-purple-500 hover:bg-purple-600 text-white font-semibold rounded-lg">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
