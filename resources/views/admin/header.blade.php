<header
    class="h-16 bg-white border-b border-slate-200/80 px-6 flex items-center justify-between gap-4 sticky top-0 z-20">

    <!-- Search Bar -->
    <div class="flex-1 max-w-md mx-auto">
        <div class="relative flex items-center">
            <span class="absolute left-3.5 text-slate-400 text-xs">
                <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text" placeholder="Search students, teachers, groups..."
                class="w-full pl-9 pr-16 py-2 text-xs sm:text-sm bg-slate-50 border border-slate-200/90 rounded-xl text-slate-700 placeholder-slate-400 focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
            <span
                class="absolute right-2.5 px-2 py-0.5 text-[10px] font-semibold text-slate-400 bg-white border border-slate-200 rounded-md">
                Ctrl K
            </span>
        </div>
    </div>

    <!-- Right Actions & Profile Dropdown -->
    <div class="flex items-center gap-3 relative">
        <button type="button"
            class="w-10 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 relative transition-colors">
            <i class="fa-regular fa-bell text-sm"></i>
            <span class="w-2 h-2 rounded-full bg-amber-500 absolute top-2.5 right-2.5 ring-2 ring-white"></span>
        </button>

        <details class="relative group">
            <summary
                class="w-10 h-10 rounded-xl bg-pink-600 text-white font-bold text-xs flex items-center justify-center shadow-sm cursor-pointer list-none [&::-webkit-details-marker]:hidden select-none">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </summary>

            <div class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-pink-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <div class="py-1.5 text-sm text-slate-700">
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                        <i class="fa-regular fa-user text-slate-400 text-xs w-4 text-center"></i>
                        <span>Settings &amp; Profile</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-sliders text-slate-400 text-xs w-4 text-center"></i>
                        <span>Preferences</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                        <i class="fa-regular fa-moon text-slate-400 text-xs w-4 text-center"></i>
                        <span>Toggle dark theme</span>
                    </a>
                </div>

                <div class="border-t border-slate-100 pt-1.5 mt-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50/60 transition-colors font-medium text-left cursor-pointer">
                            <i class="fa-solid fa-arrow-right-from-bracket text-xs w-4 text-center"></i>
                            <span>{{ __('Sign out') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </details>
    </div>

</header>
