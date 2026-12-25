<!-- Related Services -->
@if(!empty($relatedServices))
<section class="mt-20 pt-12 border-t border-slate-200 dark:border-slate-800">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <span class="text-primary font-semibold tracking-wider uppercase text-xs flex items-center gap-2">
                <span class="w-6 h-0.5 bg-primary inline-block"></span> Explore More
            </span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold font-manrope text-dark dark:text-white">Related Services</h2>
        </div>
        <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-blue-700 transition-colors">
            <span>View All Services</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
        @foreach($relatedServices as $service)
            <x-card.service-premium
                :title="$service['title']"
                :href="route($service['route'])"
                :benefits="$service['benefits']"
                :icon="$service['icon']"
            />
        @endforeach
    </div>
</section>
@endif

<!-- Unified CTA Section -->
<section class="mt-20 bg-primary rounded-3xl p-8 md:p-16 text-center text-white relative overflow-hidden shadow-xl">
    <div class="relative z-10 max-w-2xl mx-auto">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-manrope mb-4">
            {{ $ctaTitle ?? 'Ready to Build Your Next Digital Solution?' }}
        </h2>
        <p class="text-blue-100 text-base sm:text-lg mb-8">
            {{ $ctaText ?? "Let's discuss your requirements and build a fast, scalable system tailored to your business goals." }}
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4">
            <a href="{{ route('contact', ['service' => Str::after(request()->route()->getName(), 'services.')]) }}" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-primary font-bold hover:bg-gray-100 transition-colors shadow-lg">
                {{ $ctaButton ?? 'Get a Free Quote' }}
            </a>
            <a href="{{ route('estimator') }}" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white/10 hover:bg-blue-500 text-white border border-white/20 font-semibold transition-colors">
                Estimate Project Cost
            </a>
        </div>
    </div>
    <svg class="absolute top-0 right-0 transform translate-x-1/3 -translate-y-1/4 w-96 h-96 text-white opacity-10 pointer-events-none" fill="currentColor" viewBox="0 0 100 100"><circle cx="50" cy="50" r="50"></circle></svg>
    <svg class="absolute bottom-0 left-0 w-64 h-64 text-blue-400 opacity-20 pointer-events-none" fill="currentColor" viewBox="0 0 100 100"><circle cx="50" cy="50" r="50"></circle></svg>
</section>
