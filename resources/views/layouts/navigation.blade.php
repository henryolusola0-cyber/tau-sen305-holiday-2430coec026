<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/95">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-600 text-white">
                <x-brand-mark class="h-5 w-5" />
            </span>
            <div>
                <p class="font-bold leading-none text-slate-950 dark:text-white">TAU-SEN 305</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Author dashboard</p>
            </div>
        </a>

        <div class="hidden items-center gap-2 sm:flex">
            <a href="{{ route('home') }}" class="secondary-button">View public blog</a>
            <button type="button" onclick="toggleTheme()" aria-label="Toggle color theme" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9 9 0 1020.354 15.354z"/></svg>
                <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        {{ Auth::user()->name }}
                    </button>
                </x-slot>
                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        <button @click="open = !open" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 text-slate-600 sm:hidden dark:border-slate-700 dark:text-slate-300" aria-label="Open navigation">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
    <div x-show="open" x-cloak class="border-t border-slate-200 px-4 py-4 sm:hidden dark:border-slate-800">
        <div class="flex flex-col gap-2">
            <a href="{{ route('home') }}" class="secondary-button">View public blog</a>
            <a href="{{ route('profile.edit') }}" class="secondary-button">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="secondary-button w-full text-red-600 dark:text-red-400">Log out</button>
            </form>
        </div>
    </div>
</nav>
