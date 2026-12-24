<nav x-data="{ open: false }" class="site-header">
    <div class="page-container flex h-[76px] items-center justify-between gap-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="site-brand-mark">
                <x-brand-mark class="h-6 w-6" />
            </span>
            <span>
                <span class="site-brand-name">TAU-SEN 305</span>
                <span class="site-brand-caption">Writer workspace</span>
            </span>
        </a>

        <div class="hidden items-center gap-2 md:flex">
            <a href="{{ route('home') }}" class="site-nav-link">Public journal</a>
            <a href="{{ route('posts.create') }}" class="primary-button">Write a story</a>
            <button type="button" onclick="toggleTheme()" aria-label="Toggle color theme" class="icon-button">
                <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9 9 0 1020.354 15.354z"/></svg>
                <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-3 rounded-full border border-stone-200 bg-white py-1.5 pl-1.5 pr-4 text-sm font-semibold text-slate-700 transition hover:border-stone-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-lime-200 text-xs font-bold text-emerald-950 dark:bg-emerald-800 dark:text-emerald-100">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        {{ Auth::user()->name }}
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m7 10 5 5 5-5"/></svg>
                    </button>
                </x-slot>
                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile settings') }}</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log out') }}</x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="workspace-mobile-navigation"
            aria-label="Toggle navigation"
            class="icon-button md:hidden"
        >
            <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-show="open" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <div id="workspace-mobile-navigation" x-show="open" x-cloak class="border-t border-stone-200 px-4 py-4 dark:border-slate-800 md:hidden">
        <div class="mx-auto flex max-w-7xl flex-col gap-2">
            <a href="{{ route('home') }}" class="site-nav-link">Public journal</a>
            <a href="{{ route('posts.create') }}" class="primary-button">Write a story</a>
            <a href="{{ route('profile.edit') }}" class="site-nav-link">Profile settings</a>
            <button type="button" onclick="toggleTheme()" class="site-nav-link text-left">Switch color theme</button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="site-nav-link w-full text-left text-rose-700 dark:text-rose-300">Log out</button>
            </form>
        </div>
    </div>
</nav>
