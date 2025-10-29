@extends('layouts.app')

@section('content')
<div class="min-h-screen grid grid-cols-1 md:grid-cols-2">
    
    <!-- Left side — Image section -->
    <div class="flex flex-col items-center justify-center bg-blue-900 text-white p-6">
        <img src="{{ asset('login.png') }}" alt="Login" class="w-3/4 max-w-sm rounded-lg shadow-lg">
        <h2 class="mt-6 text-2xl font-bold text-center">Welcome Back!</h2>
        <p class="text-center mt-2 text-blue-100">
            Sign in to access your dashboard and continue where you left off.
        </p>
    </div>

    <!-- Right side — Login form -->
    <div class="flex items-center justify-center px-6 py-12">
        <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-md">
            <div>
                <h2 class="text-center text-3xl font-extrabold text-gray-900">Sign in to your account</h2>
            </div>
            
            <!-- Success Message -->
            <!-- @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif -->

            <form class="mt-8 space-y-6" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input id="email" name="email" type="email" required 
                            class="block w-full rounded-lg border border-gray-300 px-4 py-3 placeholder-gray-400 text-gray-900 shadow-sm focus:border-blue-600 focus:ring-blue-600 sm:text-sm"
                            placeholder="you@example.com" value="{{ old('email') }}">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" name="password" type="password" required 
                            class="block w-full rounded-lg border border-gray-300 px-4 py-3 placeholder-gray-400 text-gray-900 shadow-sm focus:border-blue-600 focus:ring-blue-600 sm:text-sm"
                            placeholder="••••••••">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <button type="submit" 
                        class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-900 hover:bg-blue-800 transition-colors">
                        Sign in
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-gray-600">
                        Don’t have an account?
                        <a href="{{ route('register') }}" class="font-medium text-blue-700 hover:text-blue-800">
                            Register here
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
