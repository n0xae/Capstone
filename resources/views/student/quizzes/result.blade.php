@extends('layouts.student')

@section('title', 'My Quiz Results')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">My Quiz Results</h1>

    @if ($results->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
            No quiz attempts yet.
        </div>
    @else
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quiz</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($results as $result)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $result->quiz->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $result->quiz->lesson->course->title }}</td>
                        <td class="px-6 py-4 font-bold {{ $result->passed ? 'text-green-600' : 'text-red-600' }}">
                            {{ $result->score }}%
                        </td>
                        <td class="px-6 py-4">
                            @if ($result->time_expired)
                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Expired</span>
                            @elseif ($result->passed)
                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Passed</span>
                            @else
                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Failed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $result->completed_at?->format('M d, Y h:i A') ?? 'In Progress' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('student.quiz.result', $result) }}" class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection