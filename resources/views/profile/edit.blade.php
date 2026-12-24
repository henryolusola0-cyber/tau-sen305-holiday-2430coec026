<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="eyebrow">Account preferences</p>
            <h1 class="editorial-title mt-2 text-4xl sm:text-5xl">{{ __('Your profile') }}</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500 dark:text-slate-400">Manage your details, sign-in security, and account.</p>
        </div>
    </x-slot>

    <div class="page-container py-8 sm:py-12">
        <div class="mx-auto max-w-5xl grid gap-5">
            <section class="surface-card p-6 sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <section class="surface-card p-6 sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            <section class="rounded-3xl border border-rose-200 bg-rose-50/50 p-6 sm:p-8 dark:border-rose-950 dark:bg-rose-950/10">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>
        </div>
    </div>

    <x-site-footer />
</x-app-layout>
