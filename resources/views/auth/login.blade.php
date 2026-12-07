@extends('layout.app')

@section('title', 'Login')

@section('content')

    <div class="max-w-md mx-auto bg-white rounded-xl shadow-lg p-8">

        <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">
            Welcome Back
        </h1>

        <p class="text-center text-gray-500 mb-6">
            Login to your account
        </p>

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">

            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email Address
                </label>

                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>

                <input type="password" name="password" placeholder="Enter your password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">

                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-indigo-600">

                <label class="text-sm text-gray-600">
                    Remember me
                </label>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                Login
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Don't have an account?

            <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">
                Sign Up
            </a>
        </p>

    </div>

@endsection
