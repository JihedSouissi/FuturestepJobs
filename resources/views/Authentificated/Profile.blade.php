<x-app-layout>
@section('content')
    <div class="py-12 section-bg">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Profile Header Card -->
            <div class="card-bg overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center space-x-6 justify-between">
                        <div class="flex items-center space-x-6">
                            @if(optional($user)->profile_picture)
                                <img src="{{ asset('storage/' . optional($user)->profile_picture) }}" alt="Profile Picture" class="w-20 h-20 rounded-full object-cover border-2 border-yellow-400">
                            @else
                                <div class="w-20 h-20 rounded-full bg-gray-800 flex items-center justify-center border-2 border-yellow-400">
                                    <svg class="w-10 h-10 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h1 class="text-2xl font-bold text-white">{{ optional($user)->name ?? 'N/A' }}</h1>
                                <p class="text-gray-400">{{ optional($user)->email ?? 'N/A' }}</p>
                                @if(optional($user)->main_job)
                                    <p class="text-lg text-gray-300 font-medium">{{ optional($user)->main_job }}</p>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="main-btn font-bold py-2 px-4 rounded">
                            Edit Profile
                        </a>
                    </div>

                    @if(optional($user)->cv_description)
                        <div class="mt-4 pt-4 border-t border-gray-700">
                            <p class="text-gray-300 leading-relaxed">{{ optional($user)->cv_description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Video Introduction -->
            @if(optional($user)->video_introduction)
            <div class="card-bg overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-white mb-3">Video Introduction</h3>
                    <video class="w-full max-w-lg rounded-lg shadow-sm" controls>
                        <source src="{{ asset('storage/' . optional($user)->video_introduction) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
            @endif

            <!-- Professional Information Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Education & Experience -->
                <div class="space-y-6">

                    <!-- Education -->
                    @php $educations = optional($user)->educations()->orderBy('start_date', 'desc')->get(); @endphp
                    @if($educations->count() > 0)
                    <div class="card-bg overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Education</h3>
                            <div class="space-y-3">
                                @foreach($educations as $education)
                                <div class="border-l-4 border-yellow-400 pl-4 py-2">
                                    <h4 class="font-medium text-white">{{ $education->degree }}</h4>
                                    <p class="text-gray-400 text-sm">{{ $education->institution }}</p>
                                    <p class="text-gray-500 text-xs">
                                        {{ $education->start_date?->format('M Y') }} -
                                        @if($education->end_date) {{ $education->end_date->format('M Y') }} @else Present @endif
                                    </p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Work Experience -->
                    @php $workExperiences = optional($user)->workExperiences()->orderBy('start_date', 'desc')->get(); @endphp
                    @if($workExperiences->count() > 0)
                    <div class="card-bg overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Experience</h3>
                            <div class="space-y-3">
                                @foreach($workExperiences as $work)
                                <div class="border-l-4 border-yellow-400 pl-4 py-2">
                                    <h4 class="font-medium text-white">{{ $work->position }}</h4>
                                    <p class="text-gray-400 text-sm">{{ $work->company_name }}</p>
                                    <p class="text-gray-500 text-xs">
                                        {{ $work->start_date?->format('M Y') }} -
                                        @if($work->end_date) {{ $work->end_date->format('M Y') }} @elseif($work->current_job) Present @endif
                                    </p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                </div>

                <!-- Skills & Languages -->
                <div class="space-y-6">

                    <!-- Skills -->
                    @php $skills = optional($user)->skills()->get(); @endphp
                    @if($skills->count() > 0)
                    <div class="card-bg overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Skills</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($skills as $skill)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-800 text-gray-300">
                                    {{ $skill->skill_name }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Languages -->
                    @php $languages = optional($user)->languages()->get(); @endphp
                    @if($languages->count() > 0)
                    <div class="card-bg overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Languages</h3>
                            <div class="grid grid-cols-2 gap-3">
                                @foreach($languages as $language)
                                <div class="flex justify-between items-center p-3 bg-gray-800 rounded-lg">
                                    <span class="font-medium text-white">{{ $language->language_name }}</span>
                                    <span class="text-sm text-gray-400 capitalize">{{ $language->proficiency_level }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                </div>

            </div>

            <!-- Accepted Applications -->
            @php $acceptedApplications = optional($user)->applications()->where('status', 'accepted')->with('job')->get(); @endphp
            @if($acceptedApplications->count() > 0)
            <div class="card-bg overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Accepted Applications</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($acceptedApplications as $application)
                        <div class="bg-yellow-500/20 border border-yellow-400 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-medium text-white">{{ $application->job->title }}</h4>
                                    <p class="text-gray-400 text-sm">{{ $application->job->company_name }}</p>
                                </div>
                                <span class="bg-yellow-400 text-gray-900 text-xs font-medium px-2 py-1 rounded-full">
                                    Accepted
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Empty State -->
            @if(!(optional($user)->profile_picture) && !(optional($user)->main_job) && !(optional($user)->cv_description) && !(optional($user)->video_introduction) && optional($user)->educations()->count() == 0 && optional($user)->skills()->count() == 0 && optional($user)->languages()->count() == 0 && optional($user)->workExperiences()->count() == 0)
            <div class="card-bg overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-white">Profile Incomplete</h3>
                    <p class="mt-1 text-sm text-gray-400">Add your information to complete your profile.</p>
                    <div class="mt-6">
                        <a href="{{ route('profile.edit') }}" class="main-btn font-bold py-2 px-4 rounded">
                            Complete Profile
                        </a>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
@endsection
</x-app-layout>
