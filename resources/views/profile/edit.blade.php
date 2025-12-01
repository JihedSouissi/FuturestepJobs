<x-app-layout>
@section('content')
    <div class="py-12 section-bg">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left: Profile summary -->
            <aside class="p-4 sm:p-6 card-bg overflow-hidden shadow-sm sm:rounded-lg sticky top-20">
                <div class="flex flex-col items-center text-center space-y-4">
                    @php $u = Auth::user(); @endphp
                    <div class="w-28 h-28 rounded-full overflow-hidden ring-2 ring-yellow-400/40">
                        @if(optional($u)->profile_picture)
                            <img src="{{ asset('storage/' . optional($u)->profile_picture) }}" alt="Profile" class="w-full h-full object-cover" />
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-700 text-yellow-300 font-bold">{{ strtoupper(substr($u->name ?? 'U',0,1)) }}</div>
                        @endif
                    </div>
                    <div class="text-white text-lg font-semibold">{{ $u->name }}</div>
                    <div class="text-sm text-gray-300">{{ $u->main_job ?? '—' }}</div>
                    <div class="w-full mt-2 flex gap-2">
                        <a href="{{ route('profile.show') }}" class="main-btn w-full text-center py-2 rounded-md">View profile</a>
                    </div>
                    <div class="w-full text-sm text-gray-400 mt-2">
                        <div class="flex justify-between border-t border-gray-700 pt-2">
                            <span>Skills</span>
                            <span>{{ optional($u)->skills()->count() }}</span>
                        </div>
                        <div class="flex justify-between border-t border-gray-700 pt-2 mt-2">
                            <span>Education</span>
                            <span>{{ optional($u)->educations()->count() }}</span>
                        </div>
                        <div class="flex justify-between border-t border-gray-700 pt-2 mt-2">
                            <span>Experience</span>
                            <span>{{ optional($u)->workExperiences()->count() }}</span>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="md:col-span-2 space-y-6">
            <div class="p-4 sm:p-8 card-bg overflow-hidden shadow-sm sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

                <div class="p-4 sm:p-8 card-bg overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 card-bg overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
</x-app-layout>
