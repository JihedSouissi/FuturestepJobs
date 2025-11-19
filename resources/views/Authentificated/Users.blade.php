<x-app-layout>
@section('content')
    <div class="py-12 section-bg">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="cardv2-bg sm:rounded-lg">
                <div class="p-6 text-white">
                    <h3 class="text-xl font-bold mb-6 ">Browse Profiles</h3>

                    @if($users->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($users as $user)
                                <div class="card-bg border border-gray-700 rounded-lg p-5 flex flex-col items-center text-center hover:shadow-2xl transition-all duration-300 hover:border-yellow-400/70 group relative overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-1 bg-yellow-400 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out"></div>
                                    @if($user->profile_picture)
                                        <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile Picture" class="w-24 h-24 rounded-full object-cover border-2 border-yellow-400 mb-3">
                                    @else
                                        <div class="w-24 h-24 rounded-full bg-gray-800 flex items-center justify-center border-2 border-yellow-400 mb-3">
                                            <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <h4 class="text-xl font-bold text-white group-hover:text-yellow-400 transition-colors">{{ $user->name }}</h4>
                                    <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                                    <p class="text-md text-gray-300 font-medium mt-1">
                                        {{ $user->main_job ?? 'No profession specified' }}
                                    </p>

                                    <div class="mt-4">
                                        <a href="{{ route('users.show', $user->id) }}" class="inline-flex items-center px-4 py-2 main1-btn border border-transparent rounded-md font-semibold text-xs text-gray-900 uppercase tracking-widest hover:bg-yellow-300 active:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition ease-in-out duration-150">
                                            View Profile
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-gray-400">No other user profiles found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
</x-app-layout>
