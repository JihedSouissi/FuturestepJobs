@extends('layouts.app')

@section('content')
<div class="py-12 section-bg">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-white mb-6">My Applications</h2>

        @if (session('success'))
            <div class="bg-green-500/20 border border-green-400 text-green-400 px-4 py-3 rounded-md mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-500/20 border border-red-400 text-red-400 px-4 py-3 rounded-md mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if ($applications->isEmpty())
            <div class="bg-blue-500/20 border border-blue-400 text-blue-400 px-4 py-3 rounded-md">
                <i class="fas fa-info-circle mr-2"></i> You haven't applied to any jobs yet.
                <a href="{{ route('jobs.index') }}" class="text-blue-300 hover:text-blue-200 underline ml-1">Browse available jobs</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($applications as $application)
                    <div class="card-bg rounded-lg shadow-lg overflow-hidden h-full flex flex-col">
                        <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                            <h6 class="text-lg font-semibold text-white mb-0">{{ $application->job->title }}</h6>
                            <span class="badge
                                @if($application->status === 'pending') bg-warning text-dark
                                @elseif($application->status === 'accepted') bg-success
                                @else bg-danger
                                @endif">
                                {{ ucfirst($application->status) }}
                            </span>
                        </div>
                        <div class="p-6 flex-grow">
                            @if($application->job->category)
                                <span class="badge bg-gray-600 text-gray-300 px-3 py-1 rounded-full text-sm mb-3 inline-block">{{ $application->job->category }}</span>
                            @endif

                            <p class="text-gray-300 text-sm mb-2">
                                <strong class="text-white">Budget:</strong> <span class="text-yellow-500">${{ $application->job->budget ?? 'Not specified' }}</span>
                            </p>

                            <p class="text-gray-400 text-sm mb-2">
                                <strong class="text-white">Applied:</strong> {{ $application->created_at->diffForHumans() }}
                            </p>

                            <p class="text-gray-400 text-sm mb-4">
                                <strong class="text-white">Cover Letter:</strong> {{ Str::limit($application->cover_letter, 100) }}
                            </p>

                            <a href="{{ route('applications.show', $application) }}" class="main-btn text-sm py-2 px-4 rounded">View Details</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
