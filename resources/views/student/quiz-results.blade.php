@extends('layouts.app')

@section('title', 'Quiz Results')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">My Quiz Results</h1>

    @if($results->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-700">Quiz</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Course</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Score</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $result)
                        <tr class="border-b">
                            <td class="px-6 py-4">{{ $result->quiz->title }}</td>
                            <td class="px-6 py-4">{{ $result->quiz->course->title }}</td>
                            <td class="px-6 py-4">{{ $result->score }}/{{ $result->total_points }}</td>
                            <td class="px-6 py-4">
                                @if($result->passed)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Passed</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Failed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">{{ $result->completed_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500">No quiz results yet.</p>
        </div>
    @endif
</div>
@endsection