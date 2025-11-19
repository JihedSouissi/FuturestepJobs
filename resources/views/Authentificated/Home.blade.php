@extends('layouts.app')

@section('content')
<?php
/** @var \App\Models\User $user */
$user = Auth::user();
?>
<div class="section-bg">
    <!-- Hero Section -->
    <section class="relative py-12 md:py-20 overflow-hidden section-bg">
        <div class="container mx-auto px-4 sm:px-8 lg:px-16">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="space-y-8">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
                        Welcome back, {{ $user ? ($user->name ?? 'Guest') : 'Guest' }}!
                    </h1>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('jobs.create') }}" class="main-btn px-8 py-4 rounded-md font-bold text-lg transition-colors">
                            Post a Job
                        </a>
                        <a href="{{ route('jobs.index') }}" class="secondary-btn px-8 py-4 rounded-md font-bold text-lg hover:bg-yellow-400 hover:text-gray-900 transition-colors">
                            Browse Jobs
                        </a>
                    </div>
                </div>

                <!-- Right Graphic -->
                <div class="flex justify-center lg:justify-end">
                    <div class="relative flex items-center justify-center">
                        <div class="relative">
                            <img src="{{ asset('Images/artificial-intelligence.png') }}"
                                alt="Dashboard Graphic"
                                class="w-24 h-24 animate-float"
                                loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Your Activity Stats -->
    <section class="section-bg py-12 md:py-20">
        <div class="container mx-auto px-4 sm:px-8 lg:px-16">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 md:mb-16">YOUR ACTIVITY</h2>

            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Jobs Posted -->
                <div class="card-bg rounded-xl p-8 text-center transition-all">
                    <div class="mb-6 flex justify-center">
                        <div class="w-16 h-16 bg-yellow-400 rounded-full flex items-center justify-center">
                            <span class="text-gray-900 font-bold text-2xl">{{ $user ? $user->jobs->count() : 0 }}</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-4">JOBS POSTED</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        You've posted {{ $user ? $user->jobs->count() : 0 }} jobs on our platform.
                    </p>
                </div>

                <!-- Available Jobs -->
                <div class="card-bg rounded-xl p-8 text-center transition-all">
                    <div class="mb-6 flex justify-center">
                        <div class="w-16 h-16 bg-yellow-400 rounded-full flex items-center justify-center">
                            <span class="text-gray-900 font-bold text-2xl">{{ \App\Models\Job::whereDoesntHave('applications', fn($q) => $q->where('status', 'accepted'))->count() }}</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-4">AVAILABLE JOBS</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        There are {{ \App\Models\Job::whereDoesntHave('applications', fn($q) => $q->where('status', 'accepted'))->count() }} jobs available for freelancing.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Actions -->
    <section class="section-bg py-12 md:py-20">
        <div class="container mx-auto px-4 sm:px-8 lg:px-16">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 md:mb-16">QUICK ACTIONS</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <a href="{{ route('jobs.index') }}" class="card-bg rounded-xl p-6 text-center hover:bg-[#333333] transition-all cursor-pointer group">
                    <div class="mb-4 flex justify-center">
                        <div class="w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center">
                            <img src="{{ asset('Images/maps-and-flags.png') }}" alt="Browse Jobs" class="w-10 h-10 object-contain group-hover:scale-110 transition-transform" loading="lazy">
                        </div>
                    </div>
                    <h3 class="font-semibold text-sm">BROWSE JOBS</h3>
                </a>

                <a href="{{ route('jobs.create') }}" class="card-bg rounded-xl p-6 text-center hover:bg-[#333333] transition-all cursor-pointer group">
                    <div class="mb-4 flex justify-center">
                        <div class="w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center">
                            <img src="{{ asset('Images/thunder.png') }}" alt="Post New Job" class="w-10 h-10 object-contain group-hover:scale-110 transition-transform" loading="lazy">
                        </div>
                    </div>
                    <h3 class="font-semibold text-sm">POST NEW JOB</h3>
                </a>

                <a href="{{ route('jobs.my') }}" class="card-bg rounded-xl p-6 text-center hover:bg-[#333333] transition-all cursor-pointer group">
                    <div class="mb-4 flex justify-center">
                        <div class="w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center">
                            <img src="{{ asset('Images/user.png') }}" alt="My Jobs" class="w-10 h-10 object-contain group-hover:scale-110 transition-transform" loading="lazy">
                        </div>
                    </div>
                    <h3 class="font-semibold text-sm">MY JOBS</h3>
                </a>

                <a href="{{ route('profile.edit') }}" class="card-bg rounded-xl p-6 text-center hover:bg-[#333333] transition-all cursor-pointer group">
                    <div class="mb-4 flex justify-center">
                        <div class="w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center">
                            <img src="{{ asset('Images/user (1).png') }}" alt="Profile" class="w-10 h-10 object-contain group-hover:scale-110 transition-transform" loading="lazy">
                        </div>
                    </div>
                    <h3 class="font-semibold text-sm">EDIT PROFILE</h3>
                </a>
            </div>
        </div>
    </section>

    <!-- Recent Jobs -->
    <section class="section-bg py-12 md:py-20">
        <div class="container mx-auto px-4 sm:px-8 lg:px-16">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 md:mb-16">RECENT JOBS</h2>
            
            @if (\App\Models\Job::whereDoesntHave('applications', fn($q) => $q->where('status', 'accepted'))->count() > 0)
                <div class="grid gap-6">
                    @foreach(\App\Models\Job::whereDoesntHave('applications', fn($q) => $q->where('status', 'accepted'))->latest()->limit(6)->get() as $job)
                        <div class="card-bg rounded-xl p-6 flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="flex-1 md:pr-6">
                                <h4 class="text-xl font-bold text-white">{{ $job->title }}</h4>
                                <p class="text-gray-300 mt-2">{{ Str::limit($job->description, 150) }}</p>
                                <p class="text-sm text-gray-400 mt-2">
                                    By {{ $job->user ? ($job->user->name ?? 'Unknown') : 'Unknown' }} • {{ $job->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="text-right md:text-right mt-4 md:mt-0 md:ml-6">
                                <div class="text-lg font-bold text-yellow-400">${{ $job->budget ?? 'N/A' }}</div>
                                @if($job->category)
                                    <span class="inline-block bg-yellow-400 text-gray-900 text-xs px-2 py-1 rounded-full mt-2">{{ $job->category }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-12">
                    <a href="{{ route('jobs.index') }}" class="main-btn px-6 py-3 rounded-md hover:bg-yellow-300 transition-colors font-bold">
                        View All Jobs
                    </a>
                </div>
            @else
                <div class="text-center">
                    <img src="{{ asset('Images/pexels-fauxels-3184465-760x430.jpg') }}" alt="No jobs" class="mx-auto w-32 h-24 object-cover rounded-lg mb-6" loading="lazy">
                    <h3 class="text-2xl font-bold mb-4">No Jobs Yet</h3>
                    <p class="text-gray-300 mb-8">
                        Be the first to post a job and get started with freelancing!
                    </p>
                    <a href="{{ route('jobs.create') }}" class="main-btn px-6 py-3 rounded-md font-bold inline-block">
                        Post First Job
                    </a>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
