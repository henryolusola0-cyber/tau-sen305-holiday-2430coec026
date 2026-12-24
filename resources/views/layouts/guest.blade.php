<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'TAU-SEN 305 Blog Platform'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        </script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_.95fr]">
            <aside class="relative hidden min-h-screen overflow-hidden bg-emerald-950 px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
                <div class="absolute -right-36 -top-32 h-[34rem] w-[34rem] rounded-full border border-white/10"></div>
                <div class="absolute -right-16 -top-12 h-[25rem] w-[25rem] rounded-full border border-white/10"></div>
                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-lime-300 text-emerald-950">
                        <x-brand-mark class="h-6 w-6" />
                    </span>
                    <span>
                        <span class="block text-sm font-bold tracking-wide">TAU-SEN 305</span>
                        <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.18em] text-emerald-200">Multi-user blog platform</span>
                    </span>
                </a>
                <div class="relative max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-lime-300">A place for curious minds</p>
                    <h1 class="mt-6 font-serif text-5xl leading-[1.08] tracking-tight xl:text-6xl">Learn something.<br>Share something.</h1>
                    <p class="mt-6 max-w-md text-lg leading-8 text-emerald-100/80">Join students sharing ideas, experiments, and lessons from the world of technology.</p>
                    <div class="mt-10 flex items-center gap-3 text-sm text-emerald-100/75">
                        <span class="h-px w-10 bg-lime-300"></span>
                        Posts made stronger by community.
                    </div>
                </div>
                <p class="relative text-xs text-emerald-100/60">© {{ now()->year }} TAU-SEN 305 · Ideas shared by students, for students.</p>
            </aside>

            <main class="relative flex min-h-screen flex-col items-center justify-center bg-stone-50 px-4 py-16 dark:bg-slate-950 sm:px-8">
                <div class="absolute right-4 top-4 sm:right-8 sm:top-8">
                    <button type="button" onclick="toggleTheme()" aria-label="Toggle color theme" class="icon-button">
                        <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9 9 0 1020.354 15.354z"/></svg>
                        <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>
                </div>
                <div class="w-full max-w-md">
                    <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                        <span class="site-brand-mark"><x-brand-mark class="h-6 w-6" /></span>
                        <span>
                            <span class="site-brand-name">TAU-SEN 305</span>
                            <span class="site-brand-caption">Blog platform</span>
                        </span>
                    </a>
                    <div class="auth-panel">
                        {{ $slot }}
                    </div>
                    <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">TAU-SEN 305 · A blog for the student community.</p>
                </div>
            </main>
        </div>
    </body>
</html>
