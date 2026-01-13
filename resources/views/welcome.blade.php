@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

        <!-- TEXT -->
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                Smart Healthcare Management System
            </h1>

            <p class="text-gray-600 mb-6">
                Book appointments, manage doctors, track medical records
                and use AI-powered symptom checking — all in one platform.
            </p>

            @guest
                <div class="flex gap-4">
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Register
                    </a>
                </div>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}"
                   class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                    Go to Dashboard
                </a>
            @endauth
        </div>

        <!-- IMAGE -->
        <div>
            <img src="{{ asset('images/healthcare.png') }}"
                 class="rounded-xl shadow-lg"
                 alt="Healthcare">
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-gray-100 dark:bg-gray-900 mt-12 py-6 text-center text-gray-600 dark:text-gray-300">
    &copy; {{ date('Y') }} Smart Healthcare Management System. All rights reserved.
</footer>

@endsection
