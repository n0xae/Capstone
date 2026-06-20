@extends('layouts.app')

@section('title', 'My Certificates')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">My Certificates</h1>

    @if($certificates->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($certificates as $certificate)
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-indigo-600">
                    <h3 class="font-semibold text-lg">{{ $certificate->course->title }}</h3>
                    <p class="text-sm text-gray-500 mb-2">Certificate #: {{ $certificate->certificate_number }}</p>
                    <p class="text-sm text-gray-500 mb-4">Issued: {{ $certificate->issued_at->format('M d, Y') }}</p>
                    <div class="flex space-x-3">
                        <a href="{{ route('student.certificate.show', $certificate) }}" class="text-indigo-600 hover:underline text-sm">View</a>
                        <a href="{{ route('student.certificate.download', $certificate) }}" class="text-green-600 hover:underline text-sm">Download PDF</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500">No certificates yet. Complete a course to earn one!</p>
        </div>
    @endif
</div>
@endsection