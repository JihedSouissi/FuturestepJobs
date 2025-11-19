<x-auth-layout>
<div class="w-96 -rotate-[0.17deg]">
    <!-- Header -->
    <div class="text-center mb-10">
        <h1 class="w-96 h-16 font-popins font-medium text-5xl leading-[64px] text-center text-white mx-auto">Get started now</h1>
    </div>

    <!-- Signup Form -->
    <form class="flex flex-col gap-4 mx-auto" method="POST" action="{{ route('register') }}">
        @csrf
        <!-- Name Field -->
        <div class="mb-3 flex flex-col">
            <label class="w-48 h-4 font-popins font-medium text-xl leading-7 flex items-center text-white mb-3" for="name">Name</label>
            <input type="text" id="name" placeholder="Enter your name" class="w-96 h-12 px-5 border border-white rounded-xl text-gray-400 font-popins font-medium text-lg leading-7 outline-none transition-colors focus:border-yellow-400 mx-auto" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            <div class="ml-0 mt-2 text-red-400 font-popins font-medium text-base">
                @error('name')
                    {{ $message }}
                @enderror
            </div>
        </div>

        <!-- Email Field -->
        <div class="mb-3 flex flex-col">
            <label class="w-48 h-4 font-popins font-medium text-xl leading-7 flex items-center text-white mb-3" for="email">Email</label>
            <input type="email" id="email" placeholder="Enter your Email" class="w-96 h-12 px-5 border border-white rounded-xl text-gray-400 font-popins font-medium text-lg leading-7 outline-none transition-colors focus:border-yellow-400 mx-auto" name="email" value="{{ old('email') }}" required autocomplete="username">
            <div class="ml-0 mt-2 text-red-400 font-popins font-medium text-base">
                @error('email')
                    {{ $message }}
                @enderror
            </div>
        </div>

        <!-- Password Field -->
        <div class="mb-3 flex flex-col">
            <label class="w-48 h-4 font-popins font-medium text-xl leading-7 flex items-center text-white mb-3" for="password">Password</label>
            <input type="password" id="password" placeholder="Enter your password" class="w-96 h-12 px-5 border border-white rounded-xl text-gray-400 font-popins font-medium text-lg leading-7 outline-none transition-colors focus:border-yellow-400 mx-auto" name="password" required autocomplete="new-password">
            <div class="ml-0 mt-2 text-red-400 font-popins font-medium text-base">
                @error('password')
                    {{ $message }}
                @enderror
            </div>
        </div>

        <!-- Confirm Password Field -->
        <div class="mb-3 flex flex-col">
            <label class="w-48 h-4 font-popins font-medium text-xl leading-7 flex items-center text-white mb-3" for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" placeholder="Enter your password" class="w-96 h-12 px-5 border border-white rounded-xl text-gray-400 font-popins font-medium text-lg leading-7 outline-none transition-colors focus:border-yellow-400 mx-auto" name="password_confirmation" required autocomplete="new-password">
            <div class="ml-0 mt-2 text-red-400 font-popins font-medium text-base">
                @error('password_confirmation')
                    {{ $message }}
                @enderror
            </div>
        </div>

        <!-- Signup Button -->
        <div class="mb-3">
            <button type="submit" class="w-32 h-12 bg-yellow-400 rounded-2xl border-none font-popins font-medium text-lg leading-7 flex items-center justify-center text-black cursor-pointer mx-auto transition-colors hover:bg-yellow-300">
                Sign-up
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center">
            <p class="w-80 h-5 font-popins font-medium text-base leading-6 flex items-center justify-center text-white">
                Already have an account ? <a href="{{ route('login') }}" class="text-yellow-400 no-underline ml-1 hover:underline">log-in</a>
            </p>
        </div>
    </form>
</div>
</x-auth-layout>
