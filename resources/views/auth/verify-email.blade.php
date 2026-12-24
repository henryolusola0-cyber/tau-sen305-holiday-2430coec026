<x-guest-layout>
    <div class="mb-7">
        <p class="eyebrow">One last step</p>
        <h1 class="editorial-title mt-3 text-3xl">{{ __('Verify your email') }}</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-400">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col-reverse items-stretch justify-between gap-4 sm:flex-row sm:items-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>{{ __('Resend Verification Email') }}</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-stone-100 hover:text-emerald-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
