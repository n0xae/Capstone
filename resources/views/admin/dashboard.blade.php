@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700">Total Courses</h3>
            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['total_courses'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700">Students</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['total_students'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700">Teachers</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total_teachers'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700">Enrollments</h3>
            <p class="text-3xl font-bold text-purple-600 mt-2">{{ $stats['total_enrollments'] }}</p>
        </div>
    </div>
</div>
@endsection