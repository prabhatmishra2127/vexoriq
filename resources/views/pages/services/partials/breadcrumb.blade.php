<nav aria-label="Breadcrumb" class="mb-8">
    <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
        <li>
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
        </li>
        <li aria-hidden="true">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </li>
        <li>
            <a href="{{ route('services.index') }}" class="hover:text-primary transition-colors">Services</a>
        </li>
        <li aria-hidden="true">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </li>
        <li class="font-semibold text-slate-800 dark:text-slate-200" aria-current="page">{{ $current }}</li>
    </ol>
</nav>
