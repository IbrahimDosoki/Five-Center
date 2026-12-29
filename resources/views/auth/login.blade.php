<x-guest-layout>
    <div class="mb-6">
        <span class="block text-xs font-bold tracking-widest text-indigo-600 uppercase mb-1">Welcome back</span>
        <h2 class="text-2xl font-bold text-gray-900 leading-tight">Sign in to FIVE CENTER</h2>
        <p class="text-sm text-gray-500 mt-2">Use your center email or center credentials to continue.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
        @csrf

        <!-- Email Address -->
        <div class="relative">
            <x-input-label for="email" :value="__('Email address')" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@fivecenter.edu.eg" />
            </div>
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-indigo-600 hover:text-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <x-text-input id="password" class="block w-full pl-10 pr-10"
                                x-bind:type="showPassword ? 'text' : 'password'"
                                name="password"
                                required autocomplete="current-password"
                                placeholder="Enter your password" />
                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <svg x-show="!showPassword" class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.253 0 2.426.228 3.506.642M19.88 18.88a10.015 10.015 0 00-3.536-1.45M21 21l-9-9m11.33 1.33A10.025 10.025 0 0121 12c-1.274-4.057-5.064-7-9.542-7-1.253 0-2.426.228-3.506.642" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center group cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 cursor-pointer" name="remember">
                <span class="ms-2 text-sm text-gray-600 group-hover:text-gray-900 transition-colors">{{ __('Remember me on this device') }}</span>
            </label>
        </div>

        <div class="mt-6">
            <x-primary-button>
                {{ __('Sign in') }}
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </x-primary-button>
        </div>
    </form>

    <!-- Demo Accounts (Simplified Placeholder as seen in screenshot) -->
    <div class="mt-8 pt-8 border-t border-gray-100">
        <div class="bg-gray-50/80 rounded-xl p-4 border border-dashed border-gray-300">
            <div class="flex items-center gap-2 mb-3">
                <div class="text-amber-500">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </div>
                <span class="text-xs font-bold text-gray-900 uppercase tracking-wider">Demo accounts</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div class="p-2 bg-white rounded-lg border border-gray-200 text-left">
                    <span class="block text-[10px] font-bold text-gray-400 uppercase leading-none mb-1">Admin</span>
                    <span class="text-xs font-medium text-gray-700">Dr. Hala Mostafa</span>
                </div>
                <div class="p-2 bg-white rounded-lg border border-gray-200 text-left">
                    <span class="block text-[10px] font-bold text-gray-400 uppercase leading-none mb-1">Teacher</span>
                    <span class="text-xs font-medium text-gray-700">Ahmed Ibrahim</span>
                </div>
                <div class="p-2 bg-white rounded-lg border border-gray-200 text-left">
                    <span class="block text-[10px] font-bold text-gray-400 uppercase leading-none mb-1">Assistant</span>
                    <span class="text-xs font-medium text-gray-700">Mariam Hassan</span>
                </div>
                <div class="p-2 bg-white rounded-lg border border-gray-200 text-left">
                    <span class="block text-[10px] font-bold text-gray-400 uppercase leading-none mb-1">Student</span>
                    <span class="text-xs font-medium text-gray-700">Omar El-Sayed</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 text-center">
        <p class="text-sm text-gray-500">
            New student? 
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-500 underline underline-offset-4 decoration-indigo-200 hover:decoration-indigo-500 transition-all">
                Create an account
            </a>
        </p>
    </div>
</x-guest-layout>
