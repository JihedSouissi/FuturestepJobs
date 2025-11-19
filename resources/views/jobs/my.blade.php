@extends('layouts.app')

@section('content')
<div class="py-12 section-bg">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="cardv2-bg rounded-lg shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-700">
                <h2 class="text-2xl font-bold text-white">My Posted Jobs</h2>
            </div>
            <div class="p-6">
                @if (session('success'))
                    <div class="bg-green-500/20 border border-green-400 text-green-400 px-4 py-3 rounded-md mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($jobs->isEmpty())
                    <p class="text-gray-300 text-center py-8">You haven't posted any jobs yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="border-b border-gray-700">
                                    <th class="text-left py-3 px-4 text-white font-semibold">Title</th>
                                    <th class="text-left py-3 px-4 text-white font-semibold">Budget</th>
                                    <th class="text-left py-3 px-4 text-white font-semibold">Category</th>
                                    <th class="text-left py-3 px-4 text-white font-semibold">Applications</th>
                                    <th class="text-left py-3 px-4 text-white font-semibold">Posted At</th>
                                    <th class="text-left py-3 px-4 text-white font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jobs as $job)
                                    <tr class="border-b border-gray-800 hover:bg-gray-800/50">
                                        <td class="py-3 px-4 text-gray-300">{{ $job->title }}</td>
                                        <td class="py-3 px-4 text-yellow-500">${{ $job->budget ?? 'N/A' }}</td>
                                        <td class="py-3 px-4 text-gray-300">{{ $job->category ?? 'N/A' }}</td>
                                        <td class="py-3 px-4">
                                            <span class="bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-semibold">{{ $job->applications()->count() }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-gray-400 text-sm">{{ $job->created_at->diffForHumans() }}</td>
                                        <td class="py-3 px-4 space-x-2">
                                            <a href="{{ route('jobs.applications', $job) }}" class="main-btn text-xs py-1 px-3 rounded">
                                                View Applications
                                            </a>
                                            <a href="{{ route('jobs.show', $job) }}" class="secondary-btn text-xs py-1 px-3 rounded">
                                                View Job
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
