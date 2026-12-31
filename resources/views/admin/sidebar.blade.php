<aside
    class="w-[250px] bg-sidebar text-slate-300 flex flex-col justify-between shrink-0 select-none sticky top-0 h-screen overflow-y-auto sidebar-scroll">

    <div>
        <!-- Sidebar Brand Header -->
        <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800/80">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-brand-500 flex items-center justify-center text-white font-extrabold text-base shadow-md">
                    5
                </div>
                <div class="flex flex-col">
                    <span class="font-extrabold text-white text-sm tracking-tight leading-tight">FIVE CENTER</span>
                    <span class="text-[9px] font-bold text-indigo-400 tracking-[0.16em] uppercase leading-tight">EDTECH SUITE</span>
                </div>
            </a>
            <button type="button"
                class="w-7 h-7 rounded-lg bg-slate-800/80 hover:bg-slate-700 flex items-center justify-center text-slate-400 text-xs transition-colors"
                title="Collapse sidebar">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>

        @php
            $activeClass = 'bg-brand-500/15 text-white font-semibold border-l-2 border-brand-500';
            $inactiveClass = 'text-slate-400 hover:text-white hover:bg-slate-800/50 transition-colors';
        @endphp

        <!-- Navigation Links -->
        <nav class="p-4 space-y-6 text-sm">

            <!-- OVERVIEW -->
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">OVERVIEW</p>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('dashboard', '*.dashboard') ? $activeClass : $inactiveClass }}">
                    <i class="fa-solid fa-table-cells-large {{ request()->routeIs('dashboard', '*.dashboard') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                    <span class="capitalize">{{ Auth::user()->role }} Dashboard</span>
                </a>
            </div>

            <!-- MANAGEMENT -->
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">MANAGEMENT</p>
                <div class="space-y-1">
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('students.*', '*.students.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-solid fa-user-plus {{ request()->routeIs('students.*', '*.students.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Students</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('teachers.*', '*.teachers.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-solid fa-graduation-cap {{ request()->routeIs('teachers.*', '*.teachers.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Teachers</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('assistants.*', '*.assistants.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-solid fa-user-gear {{ request()->routeIs('assistants.*', '*.assistants.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Assistants</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('subjects.*', '*.subjects.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-solid fa-book-open {{ request()->routeIs('subjects.*', '*.subjects.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Subjects</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('groups.*', '*.groups.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-solid fa-layer-group {{ request()->routeIs('groups.*', '*.groups.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Groups &amp; Classes</span>
                    </a>
                    <a href="{{ route('admin.academic-years.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.academic-years.*', 'admin.academic-years.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-solid fa-calendar {{ request()->routeIs('admin.academic-years.*', 'admin.academic-years.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Academic Years</span>
                    </a>
                </div>
            </div>

            <!-- OPERATIONS -->
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">OPERATIONS</p>
                <div class="space-y-1">
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('schedule.*', '*.schedule.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-regular fa-calendar-days {{ request()->routeIs('schedule.*', '*.schedule.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Schedule</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('attendance.*', '*.attendance.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-regular fa-clipboard {{ request()->routeIs('attendance.*', '*.attendance.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Attendance</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('exams.*', '*.exams.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-regular fa-file-lines {{ request()->routeIs('exams.*', '*.exams.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Exams &amp; Results</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('payments.*', '*.payments.*') ? $activeClass : $inactiveClass }}">
                        <i class="fa-regular fa-credit-card {{ request()->routeIs('payments.*', '*.payments.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                        <span>Payments &amp; Finance</span>
                    </a>
                </div>
            </div>

            <!-- INSIGHTS & SYSTEM -->
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">INSIGHTS</p>
                <a href="#"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('reports.*', '*.reports.*') ? $activeClass : $inactiveClass }}">
                    <i class="fa-solid fa-chart-column {{ request()->routeIs('reports.*', '*.reports.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                    <span>Reports &amp; Analytics</span>
                </a>
            </div>
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-500 tracking-widest uppercase mb-2">SYSTEM</p>
                <a href="#"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('settings.*', '*.settings.*') ? $activeClass : $inactiveClass }}">
                    <i class="fa-solid fa-gear {{ request()->routeIs('settings.*', '*.settings.*') ? 'text-brand-400' : '' }} text-xs w-4 text-center"></i>
                    <span>Settings</span>
                </a>
            </div>

        </nav>
    </div>

    <!-- Bottom Profile -->
    <div class="p-4 border-t border-slate-800/80">
        <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-800/50">
            <div class="w-9 h-9 rounded-xl bg-pink-600 flex items-center justify-center text-white font-bold text-xs shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="overflow-hidden">
                <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-[11px] text-slate-400 truncate capitalize">{{ Auth::user()->role }}</p>
            </div>
        </div>
    </div>

</aside>