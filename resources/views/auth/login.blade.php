<x-auth-layout>
<div class="w-96 -rotate-[0.17deg]">
    <!-- Header -->
    <div class="text-center mb-10">
        <h1 class="w-auto h-32 font-popins font-medium text-5xl leading-[64px] text-center text-white mx-auto">Log into FutureStepJobs</h1>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 text-center">
            <x-auth-session-status :status="session('status')" />
        </div>
    @endif

    <!-- Signin Form -->
    <form class="flex flex-col gap-4 mx-auto" method="POST" action="{{ route('login') }}">
        @csrf
        <!-- Email Field -->
        <div class="mb-3 flex flex-col">
            <label class="w-48 h-4 font-popins font-medium text-xl leading-7 flex items-center text-white mb-3" for="email">Email</label>
            <input type="email" id="email" placeholder="Enter your Email" class="w-96 h-12 px-5 border border-white rounded-xl text-gray-400 font-popins font-medium text-lg leading-7 outline-none transition-colors focus:border-yellow-400 mx-auto" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            <div class="ml-0 mt-2 text-red-400 font-popins font-medium text-base">
                @error('email')
                    {{ $message }}
                @enderror
            </div>
        </div>

        <!-- Password Field -->
        <div class="mb-3 flex flex-col">
            <label class="w-48 h-4 font-popins font-medium text-xl leading-7 flex items-center text-white mb-3" for="password">Password</label>
            <input type="password" id="password" placeholder="Enter your password" class="w-96 h-12 px-5 border border-white rounded-xl text-gray-400 font-popins font-medium text-lg leading-7 outline-none transition-colors focus:border-yellow-400 mx-auto" name="password" required autocomplete="current-password">
            <div class="ml-0 mt-2 text-red-400 font-popins font-medium text-base">
                @error('password')
                    {{ $message }}
                @enderror
            </div>
        </div>

        <!-- Remember Me -->
        <div class="block mb-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-yellow-400 shadow-sm focus:ring-yellow-500" name="remember">
                <span class="ml-2 text-sm text-white">Remember me</span>
            </label>
        </div>

        <!-- Signin Button -->
        <div class="mb-3">
            <button type="submit" class="w-32 h-12 bg-yellow-400 rounded-2xl border-none font-popins font-medium text-lg leading-7 flex items-center justify-center text-black cursor-pointer mx-auto transition-colors hover:bg-yellow-300">
                Log in
            </button>
        </div>

        <!-- Links -->
        <div class="text-center mb-3">
            @if (Route::has('password.request'))
                <p class="text-white font-popins font-medium text-base leading-6">
                    <a href="{{ route('password.request') }}" class="text-yellow-400 no-underline hover:underline">Forgot your password?</a>
                </p>
            @endif
        </div>

        <!-- Signup Link -->
        <div class="text-center">
            <p class="w-80 h-5 font-popins font-medium text-base leading-6 flex items-center justify-center text-white">
                Don't have an account ? <a href="{{ route('register') }}" class="text-yellow-400 no-underline ml-1 hover:underline">signup</a>
            </p>
        </div>
    </form>
</div>
</x-auth-layout>
