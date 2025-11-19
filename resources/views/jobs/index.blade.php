@extends('layouts.app')

@section('content')
<div class="py-12 px-4 sm:px-6 lg:px-8">
    <h2 class="text-3xl font-bold text-white mb-6">Browse Jobs</h2>

    <!-- Filter Form -->
    <div class="border border-yellow-500 rounded-lg shadow-lg mb-8 p-6">
        <div class="card-body">
            <form method="GET" action="{{ route('jobs.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div class="col-span-1 md:col-span-1">
                    <label for="category" class="block text-gray-300 text-sm font-bold mb-2">Category</label>
                    <select name="category" id="category" class="custom-select form-select block w-full bg-[#151515] border border-gray-600 text-white py-2 px-3 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-gray-300 text-sm font-bold mb-2">Budget Range</label>
                    <div class="flex space-x-2">
                        <input type="number" name="budget_min" id="budget_min" class="form-control block w-1/2 bg-[#151515] border border-gray-600 text-white py-2 px-3 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500" value="{{ request('budget_min') }}" placeholder="Min $">
                        <input type="number" name="budget_max" id="budget_max" class="form-control block w-1/2 bg-[#151515] border border-gray-600 text-white py-2 px-3 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500" value="{{ request('budget_max') }}" placeholder="Max $">
                    </div>
                </div>
                <div class="col-span-1 md:col-span-2 flex space-x-2">
                    <button type="submit" class="main-btn py-2 px-4 rounded-md font-semibold">Filter</button>
                    <a href="{{ route('jobs.index') }}" class="secondary-btn py-2 px-4 rounded-md font-semibold">Clear</a>
                </div>
            </form>
        </div>
    </div>

    @if ($jobs->isEmpty())
        <div class="alert alert-info bg-yellow-500 text-black p-4 rounded-md">No jobs found matching your criteria.</div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($jobs as $job)
                <div class="card-bg rounded-lg shadow-lg h-full flex flex-col">
                    <div class="p-6 flex-grow">
                        <h5 class="text-xl font-bold text-white mb-2">{{ $job->title }}</h5>
                        @if($job->category)
                            <span class="badge bg-yellow-500 text-black px-3 py-1 rounded-full text-sm font-semibold mb-3 inline-block">{{ $job->category }}</span>
                        @endif
                        <p class="text-gray-300 mt-2 mb-4">{{ Str::limit($job->description, 150) }}</p>
                        <div class="flex justify-between items-center text-gray-400 text-sm">
                            <div>
                                <strong class="text-white">Budget:</strong> <span class="text-yellow-500">${{ $job->budget ?? 'Not specified' }}</span>
                            </div>
                            <div class="text-right">
                                By <span class="text-white">{{ $job->user->name }}</span><br>
                                {{ $job->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                    <div class="mt-auto p-6 border-t border-gray-700">
                        <a href="{{ route('jobs.show', $job) }}" class="main-btn py-2 px-4 rounded-md font-semibold w-full text-center block">View Details & Apply</a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $jobs->links('pagination::tailwind') }}
        </div>
    @endif
</div>
@endsection
