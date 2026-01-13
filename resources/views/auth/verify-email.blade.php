<!-- resources/views/auth/verify-email.blade.php -->
@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 space-y-6">

        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 text-center mb-4">Verify Your Email</h2>

        <p class="text-gray-600 dark:text-gray-400 text-center mb-4">
            Thanks for signing up! Before getting started, please verify your email address by clicking the link we just emailed to you. 
            If you didn't receive the email, we will gladly send you another.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="bg-green-200 text-green-800 p-2 rounded mb-4 text-center">
                A new verification link has been sent to your email address.
            </div>
        @endif

        <div class="flex flex-col space-y-4">
            <!-- Resend Verification Email -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg transition">
                    Resend Verification Email
                </button>
            </form>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-700 transition">
                    Log Out
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
