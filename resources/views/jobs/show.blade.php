@extends('layouts.app')

@section('content')
<div class="py-12 section-bg">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="card-bg rounded-lg shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-700">
                        <h2 class="text-2xl font-bold text-white mb-2">{{ $job->title }}</h2>
                        @if($job->category)
                            <span class="badge bg-yellow-500 text-black px-3 py-1 rounded-full text-sm font-semibold">{{ $job->category }}</span>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="mb-6">
                            <h5 class="text-lg font-semibold text-white mb-3">Description</h5>
                            <p class="text-gray-300 leading-relaxed">{{ $job->description }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <strong class="text-white">Budget:</strong> <span class="text-yellow-500">${{ $job->budget ?? 'Not specified' }}</span>
                            </div>
                            <div>
                                <strong class="text-white">Posted by:</strong> <span class="text-gray-300">{{ $job->user->name }}</span>
                            </div>
                        </div>

                        <div class="text-sm text-gray-400">
                            Posted {{ $job->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                @if(!$hasApplied && $job->user_id !== auth()->id())
                    <div class="card-bg rounded-lg shadow-lg overflow-hidden mt-8">
                        <div class="p-6 border-b border-gray-700">
                            <h5 class="text-lg font-semibold text-white">Apply for this Job</h5>
                        </div>
                        <div class="p-6">
                            <form action="{{ route('applications.store', $job) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label for="cover_letter" class="block text-sm font-medium text-gray-300 mb-2">Cover Letter <span class="text-red-500">*</span></label>
                                    <textarea
                                        class="w-full px-3 py-2 border border-gray-600 rounded-md shadow-sm bg-gray-800 text-white focus:border-yellow-400 focus:ring-yellow-400"
                                        id="cover_letter"
                                        name="cover_letter"
                                        rows="6"
                                        placeholder="Tell the employer why you're the right person for this job..."
                                        required
                                        minlength="50"
                                        maxlength="2000"
                                    >{{ old('cover_letter') }}</textarea>
                                    <div class="text-xs text-gray-400 mt-1">Minimum 50 characters, maximum 2000 characters</div>
                                    @error('cover_letter')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="main-btn font-semibold py-2 px-4 rounded">Submit Application</button>
                            </form>
                        </div>
                    </div>
                @elseif($hasApplied)
                    <div class="bg-blue-500/20 border border-blue-400 text-blue-400 px-4 py-3 rounded-md mt-8">
                        <i class="fas fa-check-circle mr-2"></i> You have already applied to this job.
                        <a href="{{ route('applications.index') }}" class="text-blue-300 hover:text-blue-200 underline ml-1">View your applications</a>
                    </div>
                @elseif($job->user_id === auth()->id())
                    <div class="bg-yellow-500/20 border border-yellow-400 text-yellow-400 px-4 py-3 rounded-md mt-8">
                        <i class="fas fa-info-circle mr-2"></i> This is your own job posting.
                    </div>
                @endif
        </div>

            <div class="lg:col-span-1">
                <div class="card-bg rounded-lg shadow-lg overflow-hidden">
                    <div class="p-4 border-b border-gray-700">
                        <h6 class="text-sm font-semibold text-white">Job Actions</h6>
                    </div>
                    <div class="p-4 space-y-3">
                        <a href="{{ route('jobs.index') }}" class="secondary-btn font-semibold py-2 px-4 rounded w-full text-center block">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Jobs
                        </a>
                        @if($job->user_id === auth()->id())
                            <a href="{{ route('jobs.my') }}" class="main-btn font-semibold py-2 px-4 rounded w-full text-center block">
                                <i class="fas fa-list mr-2"></i> View My Jobs
                            </a>
                        @endif
                    </div>
                </div>
            </div>
    </div>
</div>
@endsection
