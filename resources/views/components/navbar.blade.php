<header class="border-b border-slate-800 bg-slate-900 shadow-sm">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:flex-wrap md:items-center md:justify-between lg:px-8">
        <a class="inline-flex min-w-0 items-center gap-3 text-lg font-bold text-white no-underline hover:text-blue-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white" href="{{ auth()->check() ? route('students.index') : route('login') }}" aria-label="Seraj home">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-blue-300/60 bg-blue-600 text-sm font-bold text-white" aria-hidden="true">S</span>
            <span class="truncate">Seraj Training Institute</span>
        </a>
        <nav class="flex flex-wrap items-center gap-2 text-sm font-semibold md:justify-end" aria-label="Main navigation">
            @auth
                <a class="{{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-blue-100 hover:bg-slate-800 hover:text-white' }} rounded-md px-3 py-2 no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="{{ route('students.index') }}">Students</a>
                <a class="{{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-blue-100 hover:bg-slate-800 hover:text-white' }} rounded-md px-3 py-2 no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="{{ route('courses.index') }}">Courses</a>
                @php
                    $userNameParts = collect(preg_split('/\s+/', trim(auth()->user()->name)))->filter();
                    $userInitials = $userNameParts->take(2)
                        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                        ->implode('');
                @endphp
                <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-blue-200/20 bg-white/10 px-2 py-1 text-white" aria-label="Signed in as {{ auth()->user()->name }}">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-white/70 bg-blue-100 text-xs font-bold text-blue-900" aria-hidden="true">{{ $userInitials }}</span>
                    <span class="hidden grid gap-0.5 sm:grid">
                        <span class="truncate text-xs font-bold">{{ auth()->user()->name }}</span>
                        <span class="{{ auth()->user()->role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-800' }} w-fit rounded-full px-2 text-[10px] font-bold uppercase">
                            {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Regular user' }}
                        </span>
                    </span>
                </span>
                <form class="m-0" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="cursor-pointer rounded-md border border-red-200 px-3 py-2 text-sm font-semibold text-red-100 hover:border-white hover:bg-white hover:text-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" type="submit">Logout</button>
                </form>
            @endauth
            @guest
                <a class="rounded-md px-3 py-2 text-blue-100 no-underline hover:bg-slate-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="{{ route('register') }}">Register</a>
                <a class="rounded-md px-3 py-2 text-blue-100 no-underline hover:bg-slate-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="{{ route('login') }}">Login</a>
            @endguest
        </nav>
    </div>
</header>
