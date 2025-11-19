@extends('layouts.app')

@section('content')
<div class="py-12 section-bg">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="card-bg rounded-lg shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                        <h4 class="text-xl font-bold text-white">Application Details</h4>
                        <span class="badge
                            @if($application->status === 'pending') bg-warning text-dark
                            @elseif($application->status === 'accepted') bg-success
                            @else bg-danger
                            @endif">
                            {{ ucfirst($application->status) }}
                        </span>
                    </div>
                    <div class="p-6">
                        <div class="mb-6">
                            <h5 class="text-lg font-semibold text-white">Job: {{ $application->job->title }}</h5>
                            @if($application->job->category)
                                <span class="badge bg-gray-600 text-gray-300 px-3 py-1 rounded-full text-sm mt-2 inline-block">{{ $application->job->category }}</span>
                            @endif
                            <p class="text-gray-300 mt-3 leading-relaxed">{{ $application->job->description }}</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <strong class="text-white">Budget:</strong> <span class="text-yellow-500">${{ $application->job->budget ?? 'Not specified' }}</span>
                                </div>
                                <div>
                                    <strong class="text-white">Posted by:</strong> <span class="text-gray-300">{{ $application->job->user->name }}</span>
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-700">

                        <div class="mb-6">
                            <h5 class="text-lg font-semibold text-white mb-4">Your Application</h5>
                            <div class="mb-4">
                                <strong class="text-white">Cover Letter:</strong>
                                <div class="mt-2 p-4 bg-gray-800 border border-gray-600 rounded">
                                    <p class="text-gray-300 whitespace-pre-wrap">{{ $application->cover_letter }}</p>
                                </div>
                            </div>
                            <p class="text-gray-400 text-sm">
                                <strong class="text-white">Applied on:</strong> {{ $application->created_at->format('M j, Y \a\t g:i A') }}
                            </p>
                        </div>

                        @if($application->status === 'pending')
                            <div class="bg-blue-500/20 border border-blue-400 text-blue-400 px-4 py-3 rounded-md">
                                <i class="fas fa-clock mr-2"></i> Your application is being reviewed. You'll be notified when there's an update.
                            </div>
                        @elseif($application->status === 'accepted')
                            <div class="bg-green-500/20 border border-green-400 text-green-400 px-4 py-3 rounded-md">
                                <i class="fas fa-check-circle mr-2"></i> Congratulations! Your application has been accepted.
                            </div>
                        @else
                            <div class="bg-red-500/20 border border-red-400 text-red-400 px-4 py-3 rounded-md">
                                <i class="fas fa-times-circle mr-2"></i> Unfortunately, your application was not accepted at this time.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="card-bg rounded-lg shadow-lg overflow-hidden">
                    <div class="p-4 border-b border-gray-700">
                        <h6 class="text-sm font-semibold text-white">Actions</h6>
                    </div>
                    <div class="p-4 space-y-3">
                        <a href="{{ route('applications.index') }}" class="secondary-btn font-semibold py-2 px-4 rounded w-full text-center block">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Applications
                        </a>
                        <a href="{{ route('jobs.show', $application->job) }}" class="main-btn font-semibold py-2 px-4 rounded w-full text-center block">
                            <i class="fas fa-eye mr-2"></i> View Job Details
                        </a>
                        <a href="{{ route('jobs.index') }}" class="secondary-btn font-semibold py-2 px-4 rounded w-full text-center block">
                            <i class="fas fa-search mr-2"></i> Browse More Jobs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
