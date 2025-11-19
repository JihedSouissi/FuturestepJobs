<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-bold text-3xl md:text-4xl text-white leading-tight">
                    {{ __('Browse Jobs') }}
                </h2>
                <p class="text-gray-300 mt-2">{{ $jobs->total() }} jobs available</p>
            </div>

            <!-- Search and Sort Section -->
            <div class="flex flex-col sm:flex-row gap-4 lg:items-center mt-6 lg:mt-0">
                <!-- Search Bar -->
                <div class="relative flex-grow">
                    <form action="{{ route('jobs.index') }}" method="GET" class="flex w-full">
                        <input type="text" name="search" placeholder="Search jobs, skills, companies..."
                               class="bg-gray-800 text-white border border-gray-600 rounded-l-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent text-sm flex-grow"
                               value="{{ request('search') }}">
                        <button type="submit" class="bg-yellow-400 text-gray-900 px-5 rounded-r-lg hover:bg-yellow-300 transition-colors font-medium flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Sort Dropdown -->
                <div class="relative flex-shrink-0">
                    <select name="sort" class="bg-gray-800 text-white border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent text-sm appearance-none pr-10 w-full sm:w-auto">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="budget_high">Highest Budget</option>
                        <option value="budget_low">Lowest Budget</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

@section('content')
    <div class="py-12 section-bg">
        <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar for Filters -->
                <div class="lg:w-1/4">
                    <div class="card-bg rounded-xl p-6 shadow-xl sticky top-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-white">Filters</h3>
                            @if(request()->hasAny(['search', 'category', 'min_budget', 'max_budget']))
                                <a href="{{ route('jobs.index') }}" class="text-yellow-400 hover:text-yellow-300 text-sm font-medium transition-colors">
                                    Clear all
                                </a>
                            @endif
                        </div>

                        <form action="{{ route('jobs.index') }}" method="GET" class="space-y-6">
                            <!-- Keywords -->
                            <div class="space-y-2">
                                <label for="search" class="block text-white text-sm font-semibold">Keywords</label>
                                <input type="text" name="search" id="search" placeholder="Job title, skills..."
                                       class="w-full bg-gray-800 text-white border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent text-sm transition-all placeholder-gray-500"
                                       value="{{ request('search') }}">
                            </div>

                            <!-- Category -->
                            <div class="space-y-2">
                                <label for="category" class="block text-white text-sm font-semibold ">Category</label>
                                <select name="category" id="category"
                                        class="w-full bg-gray-800 text-white border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent text-sm transition-all appearance-none cursor-pointer custom-select">
                                    <option value="">All Categories</option>
                                    <option value="development" {{ request('category') == 'development' ? 'selected' : '' }}>Development</option>
                                    <option value="design" {{ request('category') == 'design' ? 'selected' : '' }}>Design & Creative</option>
                                    <option value="ai" {{ request('category') == 'ai') ? 'selected' : '' }}>AI Services</option>
                                    <option value="marketing" {{ request('category') == 'marketing' ? 'selected' : '' }}>Marketing & Sales</option>
                                    <option value="translation" {{ request('category') == 'translation' ? 'selected' : '' }}>Translation</option>
                                    <option value="admin" {{ request('category') == 'admin' ? 'selected' : '' }}>Admin & Support</option>
                                    <option value="finance" {{ request('category') == 'finance' ? 'selected' : '' }}>Finance & Accounting</option>
                                    <option value="legal" {{ request('category') == 'legal' ? 'selected' : '' }}>Legal</option>
                                    <option value="hr" {{ request('category') == 'hr' ? 'selected' : '' }}>HR & Training</option>
                                    <option value="engineering" {{ request('category') == 'engineering' ? 'selected' : '' }}>Engineering & Architecture</option>
                                </select>
                            </div>

                            <!-- Budget Range -->
                            <div class="space-y-3">
                                <label class="block text-white text-sm font-semibold">Budget Range</label>
                                <div class="space-y-3">
                                    <input type="number" name="min_budget" id="min_budget" placeholder="Min $"
                                           class="w-full bg-gray-800 text-white border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent text-sm transition-all placeholder-gray-500"
                                           value="{{ request('min_budget') }}">
                                    <input type="number" name="max_budget" id="max_budget" placeholder="Max $"
                                           class="w-full bg-gray-800 text-white border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent text-sm transition-all placeholder-gray-500"
                                           value="{{ request('max_budget') }}">
                                </div>
                            </div>

                            <button type="submit"
                                    class="w-full main-btn font-bold py-3 px-4 rounded-lg text-sm transition-all hover:shadow-lg">
                                Apply Filters
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Main Content Area for Job Listings -->
                <div class="lg:w-3/4 lg:max-w-4xl lg:mx-auto">
                    <div class="card-bg rounded-xl p-6 shadow-lg">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-white">Available Jobs</h3>
                            <div class="text-sm text-gray-300">
                                Showing {{ $jobs->count() }} of {{ $jobs->total() }} jobs
                            </div>
                        </div>

                        @forelse ($jobs as $job)
                            <div class="card-bg rounded-xl p-6 mb-4 hover:shadow-2xl transition-all duration-300 border border-gray-700 hover:border-yellow-400/70 group relative overflow-hidden">
                                <div class="absolute top-0 left-0 w-full h-1 bg-yellow-400 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out"></div>
                                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                    <!-- Job Info -->
                                    <div class="flex-1">
                                        <div class="flex items-start justify-between mb-3">
                                            <h4 class="text-2xl font-bold text-white group-hover:text-yellow-400 transition-colors leading-tight">{{ $job->title }}</h4>
                                            <div class="text-right">
                                                <div class="text-3xl font-bold text-yellow-400">${{ number_format($job->budget, 0) }}</div>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-4 mb-3 text-sm text-gray-400">
                                            @if($job->company)
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                    </svg>
                                                    {{ $job->company }}
                                                </div>
                                            @endif
                                            @if($job->location)
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    </svg>
                                                    {{ $job->location }}
                                                </div>
                                            @endif
                                        </div>

                                        <p class="text-gray-300 text-base leading-relaxed mb-4">{{ Str::limit($job->description, 250) }}</p>

                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center text-xs text-gray-500">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                Posted by {{ $job->user->name ?? 'Anonymous' }}
                                                <span class="mx-2">•</span>
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $job->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="lg:ml-6 lg:flex-shrink-0 flex items-center justify-center">
                                        <a href="{{ route('jobs.show', $job) }}"
                                           class="inline-flex items-center justify-center w-full lg:w-auto main-btn font-bold py-3 px-6 rounded-lg text-sm transition-all hover:shadow-lg hover:scale-105 group-hover:bg-yellow-300 group-hover:text-gray-900">
                                            View Details & Apply
                                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-16">
                                <div class="mb-6">
                                    <svg class="w-24 h-24 mx-auto text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 0V8a2 2 0 01-2 2H8a2 2 0 01-2-2V6m8 0H8m0 0V4"></path>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-2">No jobs found</h3>
                                <p class="text-gray-400 mb-6">Try adjusting your filters or search terms</p>
                                <a href="{{ route('jobs.index') }}" class="secondary-btn py-3 px-6 rounded-lg text-base font-medium">
                                    Clear all filters
                                </a>
                            </div>
                        @endforelse

                        <!-- Pagination -->
                        @if($jobs->hasPages())
                            <div class="mt-8 pt-6 border-t border-gray-700">
                                {{ $jobs->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
</x-app-layout>
