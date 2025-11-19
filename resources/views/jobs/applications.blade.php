@extends('layouts.app')

@section('content')
<div class="py-12 section-bg">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Applications for: {{ $job->title }}</h2>
                <p class="text-gray-400 mb-0">{{ $applications->count() }} application{{ $applications->count() !== 1 ? 's' : '' }} received</p>
            </div>
            <a href="{{ route('jobs.my') }}" class="secondary-btn font-semibold py-2 px-4 rounded">Back to My Jobs</a>
        </div>

        @if (session('success'))
            <div class="bg-green-500/20 border border-green-400 text-green-400 px-4 py-3 rounded-md mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if ($applications->isEmpty())
            <div class="bg-blue-500/20 border border-blue-400 text-blue-400 px-4 py-3 rounded-md">
                <i class="fas fa-info-circle mr-2"></i> No applications received yet for this job.
                <a href="{{ route('jobs.show', $job) }}" class="text-blue-300 hover:text-blue-200 underline ml-1">View job details</a>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($applications as $application)
                    <div class="card-bg rounded-lg shadow-lg overflow-hidden">
                        <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                            <div>
                                <h5 class="text-lg font-semibold text-white mb-1">{{ $application->user->name }}</h5>
                                <small class="text-gray-400">Applied {{ $application->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="badge px-3 py-1 rounded-full text-xs font-semibold
                                    @if($application->status === 'pending')
                                    @elseif($application->status === 'accepted')
                                    @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                                @if($application->status === 'pending')
                                    <form method="POST" action="{{ route('applications.update', $application) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="accepted">
                                        <button type="submit" class="main-btn text-sm font-semibold py-1 px-3 rounded">Accept</button>
                                    </form>
                                    <form method="POST" action="{{ route('applications.update', $application) }}" class="inline ml-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-1 px-3 rounded">Reject</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-6">
                                <h6 class="text-sm font-semibold text-white mb-3">Cover Letter:</h6>
                                <div class="bg-gray-800 p-4 rounded border border-gray-600">
                                    <p class="text-gray-300 whitespace-pre-wrap">{{ $application->cover_letter }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <strong class="text-white">Job:</strong> <span class="text-gray-300">{{ $application->job->title }}</span>
                                </div>
                                <div>
                                    <strong class="text-white">Budget:</strong> <span class="text-yellow-500">${{ $application->job->budget ?? 'Not specified' }}</span>
                                </div>
                            </div>

                            @if($application->job->category)
                                <div class="mt-4">
                                    <strong class="text-white">Category:</strong>
                                    <span class="badge bg-gray-600 text-gray-300 px-3 py-1 rounded-full text-sm ml-2">{{ $application->job->category }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
