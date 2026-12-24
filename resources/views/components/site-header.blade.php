<nav x-data="{ open: false }" class="site-header">
    <div class="page-container flex h-[76px] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="TAU-SEN 305 community journal home">
            <span class="site-brand-mark">
                <x-brand-mark class="h-6 w-6" />
            </span>
            <span>
                <span class="site-brand-name">TAU-SEN 305</span>
                <span class="site-brand-caption">Community journal</span>
            </span>
        </a>

        <div class="hidden items-center gap-2 md:flex">
            <a href="{{ route('home') }}" class="site-nav-link">Explore stories</a>
            @auth
                <a href="{{ route('dashboard') }}" class="site-nav-link">My workspace</a>
                <a href="{{ route('posts.create') }}" class="primary-button">Write a story</a>
            @else
                <a href="{{ route('login') }}" class="site-nav-link">Sign in</a>
                <a href="{{ route('register') }}" class="primary-button">Join the journal</a>
            @endauth
            <button type="button" onclick="toggleTheme()" aria-label="Toggle color theme" class="icon-button">
                <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9 9 0 1020.354 15.354z"/></svg>
                <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>
        </div>

        <div class="flex items-center gap-2 md:hidden">
            <button type="button" onclick="toggleTheme()" aria-label="Toggle color theme" class="icon-button">
                <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9 9 0 1020.354 15.354z"/></svg>
                <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>
            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="public-mobile-navigation"
                aria-label="Toggle navigation"
                class="icon-button"
            >
                <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    <div id="public-mobile-navigation" x-show="open" x-cloak class="border-t border-stone-200 px-4 py-4 dark:border-slate-800 md:hidden">
        <div class="mx-auto flex max-w-7xl flex-col gap-2">
            <a href="{{ route('home') }}" class="site-nav-link">Explore stories</a>
            @auth
                <a href="{{ route('dashboard') }}" class="site-nav-link">My workspace</a>
                <a href="{{ route('posts.create') }}" class="primary-button">Write a story</a>
            @else
                <a href="{{ route('login') }}" class="site-nav-link">Sign in</a>
                <a href="{{ route('register') }}" class="primary-button">Join the journal</a>
            @endauth
        </div>
    </div>
</nav>
