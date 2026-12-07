@extends('layout.app')

@section('title', 'Dashboard')

@section('content')

    <div class="bg-white rounded-xl shadow-lg p-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-3">
            Welcome, {{ auth()->user()->name }}!
        </h1>

        <p class="text-gray-600">
            You have successfully logged into the Blog Management System.
        </p>

        <div class="mt-6 bg-indigo-50 border border-indigo-200 rounded-lg p-5">
            <h2 class="font-semibold text-indigo-800">
                User Information
            </h2>

            <p class="mt-2 text-gray-700">
                Name: {{ auth()->user()->name }}
            </p>

            <p class="text-gray-700">
                Email: {{ auth()->user()->email }}
            </p>
        </div>

    </div>

@endsection
