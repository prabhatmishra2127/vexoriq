@php
    $featuredTestimonials = \Illuminate\Support\Facades\Cache::remember('featured_testimonials', 3600, function () {
        return \App\Models\Testimonial::where('is_hidden', false)
                            ->where('is_featured', true)
                            ->latest()
                            ->take(5)
                            ->get();
    });
@endphp

@if($featuredTestimonials->count() > 0)
<section class="py-14 sm:py-20 bg-gray-50 dark:bg-slate-900 transition-colors duration-200 overflow-hidden" id="testimonials">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-10 sm:mb-16">
            <span class="text-blue-600 dark:text-blue-400 font-bold tracking-wider uppercase text-xs sm:text-sm mb-2 block">Social Proof</span>
            <h2 class="text-2xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-3 sm:mb-4">
                Success Stories From Clients
            </h2>
            <p class="text-sm sm:text-lg lg:text-xl text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">
                See what business owners and technical leaders are saying about our collaboration and the digital products we've built together.
            </p>
        </div>

        <!-- Alpine.js Carousel -->
        <div x-data="{
                activeSlide: 0,
                slides: {{ $featuredTestimonials->count() }},
                hovering: false,
                timer: null,
                touch: null,
                init() {
                    this.hovering = window.matchMedia('(hover: hover)').matches && this.$el.matches(':hover')
                    this.schedule()
                },
                schedule() {
                    clearTimeout(this.timer)
                    if (this.slides > 1 && !document.hidden && !this.hovering && !this.touch) {
                        this.timer = setTimeout(() => this.next(), 3000)
                    }
                },
                destroy() { clearTimeout(this.timer) },
                goTo(index) {
                    this.activeSlide = (index + this.slides) % this.slides
                    this.schedule()
                },
                next() { this.goTo(this.activeSlide + 1) },
                prev() { this.goTo(this.activeSlide - 1) },
                swipe(end) {
                    if (!this.touch) return
                    const dx = end.clientX - this.touch.clientX
                    const dy = end.clientY - this.touch.clientY
                    this.touch = null
                    if (Math.abs(dx) > Math.max(45, Math.abs(dy))) {
                        dx < 0 ? this.next() : this.prev()
                    } else {
                        this.schedule()
                    }
                }
            }"
            @pointerenter="if ($event.pointerType === 'mouse') { hovering = true; schedule() }"
            @pointerleave="if ($event.pointerType === 'mouse') { hovering = false; schedule() }"
            @visibilitychange.document="schedule()"
            @keydown.left.prevent="prev()" @keydown.right.prevent="next()"
            role="region" aria-roledescription="carousel" aria-label="Client stories"
            class="relative max-w-5xl mx-auto">
            <!-- Slides Container -->
            <div @touchstart.passive="touch = $event.touches[0]; schedule()" @touchcancel="touch = null; schedule()" @touchend="swipe($event.changedTouches[0])"
                 class="relative overflow-hidden rounded-2xl shadow-xl bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700">
                <div class="flex transition-transform duration-500 ease-in-out" :style="'transform: translateX(-' + (activeSlide * 100) + '%)'">
                    @foreach($featuredTestimonials as $testimonial)
                    <div class="w-full flex-shrink-0" :aria-hidden="activeSlide !== {{ $loop->index }}">
                        <div class="p-5 sm:p-10 md:p-16 flex flex-col md:flex-row items-center gap-6 sm:gap-10 text-center md:text-left">
                            <!-- Image -->
                            <div class="w-20 h-20 sm:w-32 sm:h-32 md:w-48 md:h-48 flex-shrink-0 relative">
                                <div class="absolute inset-0 bg-blue-600 rounded-full blur-xl opacity-20 dark:opacity-40"></div>
                                @if($testimonial->photo)
                                    @if(Str::startsWith($testimonial->photo, 'http'))
                                        <img class="w-full h-full rounded-full object-cover border-4 border-white dark:border-slate-800 relative z-10 shadow-lg" src="{{ $testimonial->photo }}" alt="{{ $testimonial->client_name }}">
                                    @else
                                        <img class="w-full h-full rounded-full object-cover border-4 border-white dark:border-slate-800 relative z-10 shadow-lg" src="{{ Storage::url($testimonial->photo) }}" alt="{{ $testimonial->client_name }}">
                                    @endif
                                @else
                                    <div class="w-full h-full rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 font-bold text-4xl border-4 border-white dark:border-slate-800 relative z-10 shadow-lg">
                                        {{ substr($testimonial->client_name, 0, 1) }}
                                    </div>
                                @endif
                                <!-- Quote Badge -->
                                <div class="absolute bottom-0 right-0 bg-yellow-400 text-white p-2 sm:p-3 rounded-full shadow-lg z-20 transform translate-x-1 sm:translate-x-1/4 translate-y-1 sm:translate-y-1/4">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" /></svg>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 text-center md:text-left">
                                <div class="flex justify-center md:justify-start text-yellow-400 mb-3 sm:mb-4">
                                    @for($i = 0; $i < $testimonial->rating; $i++)
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    @endfor
                                </div>
                                <p class="text-base sm:text-xl md:text-2xl text-gray-700 dark:text-gray-300 font-medium italic mb-4 sm:mb-6 leading-relaxed">
                                    "{{ $testimonial->feedback }}"
                                </p>
                                <div>
                                    <h4 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">{{ $testimonial->client_name }}</h4>
                                    <p class="text-xs sm:text-sm text-blue-600 dark:text-blue-400 font-medium">
                                        {{ $testimonial->designation }}@if($testimonial->company_name && $testimonial->designation), @endif{{ $testimonial->company_name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($featuredTestimonials->count() > 1)
            <!-- Controls -->
            <button @click="prev()" aria-label="Previous testimonial" class="absolute left-1 sm:left-0 top-1/2 -translate-y-1/2 sm:-translate-x-4 md:-translate-x-6 w-9 h-9 sm:w-12 sm:h-12 bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm rounded-full shadow-lg border border-gray-100 dark:border-slate-700 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors z-10 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button @click="next()" aria-label="Next testimonial" class="absolute right-1 sm:right-0 top-1/2 -translate-y-1/2 sm:translate-x-4 md:translate-x-6 w-9 h-9 sm:w-12 sm:h-12 bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm rounded-full shadow-lg border border-gray-100 dark:border-slate-700 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors z-10 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

            <!-- Dots -->
            <div class="flex items-center justify-center mt-8 space-x-2">
                <template x-for="i in slides" :key="i">
                    <button @click="goTo(i - 1)" :aria-label="`Show story ${i}`"
                            class="h-3 rounded-full transition-all duration-300"
                            :class="activeSlide === i - 1 ? 'bg-blue-600 w-8' : 'w-3 bg-gray-300 dark:bg-slate-600 hover:bg-gray-400 dark:hover:bg-slate-500'"></button>
                </template>
            </div>
            
            @endif

            <div class="text-center mt-10">
                @php
                    $totalTestimonialsCount = \Illuminate\Support\Facades\Cache::remember('total_testimonials_count', 3600, function() {
                        return \App\Models\Testimonial::where('is_hidden', false)->count();
                    });
                @endphp
                <a href="{{ route('testimonials.index') }}" class="inline-flex items-center text-blue-600 dark:text-blue-400 font-semibold hover:text-blue-800 dark:hover:text-blue-300 transition-colors">
                    View all {{ $totalTestimonialsCount }} client reviews
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

        </div>
    </div>
</section>
@endif
