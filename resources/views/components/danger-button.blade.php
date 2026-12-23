<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-xl border border-transparent bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500 focus:outline-none focus:ring-4 focus:ring-red-100 disabled:opacity-50 dark:bg-red-700 dark:hover:bg-red-600 dark:focus:ring-red-950']) }}>
    {{ $slot }}
</button>
