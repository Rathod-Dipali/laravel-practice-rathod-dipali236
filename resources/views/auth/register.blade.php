@extends('layout.app')

@section('title', 'Create Account')

@section('content')

    <div class="max-w-md mx-auto bg-white rounded-xl shadow-lg p-8">

        <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">
            Create Your Account
        </h1>

        <p class="text-center text-gray-500 mb-6">
            Join our Blog Management System
        </p>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-5">

            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Full Name
                </label>

                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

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

                <input type="password" name="password" placeholder="Enter password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">

                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Confirm Password
                </label>

                <input type="password" name="password_confirmation" placeholder="Confirm password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                Create Account
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account?

            <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">
                Login
            </a>
        </p>

    </div>

@endsection
