@extends('layouts.app')

@section('content')
<div class="min-h-screen grid grid-cols-1 md:grid-cols-2">
    
    <!-- Left side — Image section -->
    <div class="flex flex-col items-center justify-center bg-amber-500 text-white p-6">
        <img src="{{ asset('register.png') }}" alt="Register" class="w-3/4 max-w-sm ">
        <h2 class="mt-6 text-2xl font-bold text-center">Join Us Today!</h2>
        <p class="text-center mt-2 text-blue-100">
            Create your account and start booking your favorite salon services easily.
        </p>
    </div>

    <!-- Right side — Registration form -->
    <div class="flex items-center justify-center px-6 py-12">
        <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-md">
            <div>
                <h2 class="text-center text-3xl font-extrabold text-gray-900">Create your account</h2>
            </div>

            <form class="mt-8 space-y-6" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                        <input id="username" name="username" type="text" required 
                            class="block w-full rounded-lg border border-gray-300 px-4 py-3 placeholder-gray-400 text-gray-900 shadow-sm focus:border-blue-600 focus:ring-blue-600 sm:text-sm"
                            placeholder="Username" value="{{ old('username') }}">
                        @error('username')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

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

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required 
                            class="block w-full rounded-lg border border-gray-300 px-4 py-3 placeholder-gray-400 text-gray-900 shadow-sm focus:border-blue-600 focus:ring-blue-600 sm:text-sm"
                            placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <button type="submit" 
                        class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-amber-600 hover:bg-amber-600 transition-colors">
                        Register
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-gray-600">
                        Already have an account?
                        <a href="{{ route('login') }}" class="font-medium text-blue-700 hover:text-blue-800">
                            Login here
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
