<section class="pt-8 pb-10 sm:pt-12 sm:pb-12 bg-slate-50 dark:bg-slate-900 transition-colors duration-200 relative" id="services">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 sm:mb-16">
            <div class="max-w-2xl">
                <span class="text-primary font-semibold tracking-wider uppercase text-sm flex items-center gap-2"><div class="w-8 h-0.5 bg-primary"></div> Our Expertise</span>
                <h2 class="mt-4 text-3xl sm:text-4xl font-bold font-manrope text-dark dark:text-white">High-Impact Digital Solutions</h2>
            </div>
            <div class="mt-6 md:mt-0 flex flex-wrap gap-3">
                <a href="{{ route('services.index') }}" class="inline-flex items-center justify-center px-6 py-2.5 font-semibold rounded-lg bg-primary text-white hover:bg-blue-700 shadow-sm hover:shadow transition-all duration-200">
                    View All Services
                </a>
                <a href="{{ route('portfolio') }}" class="inline-flex items-center justify-center px-6 py-2.5 font-medium rounded-lg border-2 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-primary hover:text-primary dark:hover:border-primary dark:hover:text-primary bg-white dark:bg-slate-800 shadow-sm hover:shadow transition-all duration-200">
                    View Case Studies
                </a>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" style="grid-auto-rows: 1fr">
            @foreach(config('offerings') as $service)
                <x-card.service-premium
                    :title="$service['title']"
                    :href="route($service['route'])"
                    :benefits="$service['benefits']"
                    :icon="$service['icon']"
                />
            @endforeach
        </div>
    </div>
</section>
