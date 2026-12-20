<section class="relative bg-slate-50 dark:bg-slate-900 overflow-hidden pt-16 sm:pt-20 pb-10 sm:pb-14 transition-colors duration-200">
    <!-- Full-Width Top Hero Banner -->
    <div class="relative w-full h-[200px] sm:h-[300px] md:h-[380px] lg:h-[440px] xl:h-[500px] overflow-hidden bg-slate-100 dark:bg-slate-800">
        <img src="{{ asset('images/hero-banner.jpg') }}"
             alt="Trixoiq - Web Development & Modern Software Solutions"
             class="w-full h-full object-cover object-center"
             loading="eager">
        <!-- Subtle Bottom Blend into Content -->
        <div class="absolute inset-x-0 bottom-0 h-16 sm:h-24 bg-gradient-to-t from-slate-50 via-slate-50/40 to-transparent dark:from-slate-900 dark:via-slate-900/40 pointer-events-none"></div>
    </div>

    <!-- Abstract Background Accents Behind Hero Content -->
    <div class="relative">
        <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-20 -right-[10%] w-[60%] h-[80%] rounded-full bg-gradient-to-br from-primary/15 to-accent/10 blur-3xl"></div>
            <div class="absolute bottom-0 -left-[10%] w-[45%] h-[70%] rounded-full bg-gradient-to-tr from-secondary/15 to-primary/10 blur-3xl"></div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8 relative z-10 text-center">
            <!-- Trust Badges -->
            <div class="flex flex-wrap justify-center gap-2 sm:gap-2.5 mb-5 sm:mb-6">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 text-[11px] sm:text-xs font-semibold border border-emerald-100 dark:border-emerald-800/40">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Fast Delivery
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 text-[11px] sm:text-xs font-semibold border border-blue-100 dark:border-blue-800/40">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg> SEO Optimized
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 text-[11px] sm:text-xs font-semibold border border-purple-100 dark:border-purple-800/40">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> Responsive
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-orange-50 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 text-[11px] sm:text-xs font-semibold border border-orange-100 dark:border-orange-800/40">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg> Ongoing Support
                </span>
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white tracking-tight mb-4 sm:mb-5 leading-[1.15] max-w-4xl mx-auto">
                Build Modern <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-secondary to-accent">Websites &amp; Web Applications</span> That Grow Your Business
            </h1>
            
            <p class="text-sm sm:text-base lg:text-lg text-slate-600 dark:text-slate-300 mb-7 sm:mb-8 leading-relaxed max-w-2xl mx-auto">
                Helping startups, educational institutes, businesses and entrepreneurs build scalable digital solutions with premium design and clean code.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mb-9 sm:mb-12 justify-center">
                <a href="{{ route('estimator') }}" class="w-full sm:w-auto inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-base px-7 sm:px-8 py-3.5 shadow-blue-500/20 shadow-xl hover:-translate-y-1 transition-all font-bold">Estimate Project Cost</a>
                <a href="{{ route('portfolio') }}" class="w-full sm:w-auto inline-flex items-center justify-center bg-white dark:bg-slate-800 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white hover:border-blue-600 hover:text-blue-600 rounded-xl text-base px-7 sm:px-8 py-3.5 font-bold">View My Work</a>
            </div>

            <!-- Statistics with Animated Counters -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-8 pt-6 sm:pt-8 border-t border-slate-200/70 dark:border-slate-800 max-w-3xl mx-auto" id="stats-container">
                <div>
                    <div class="text-2xl sm:text-3xl font-bold font-manrope text-dark dark:text-white flex items-baseline justify-center">
                        <span class="counter" data-target="20">0</span><span class="text-primary">+</span>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">Projects</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold font-manrope text-dark dark:text-white flex items-baseline justify-center">
                        <span class="counter" data-target="10">0</span><span class="text-secondary">+</span>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">Technologies</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold font-manrope text-dark dark:text-white flex items-baseline justify-center">
                        <span class="counter" data-target="100">0</span><span class="text-accent">%</span>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">Commitment</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold font-manrope text-dark dark:text-white flex items-baseline justify-center">
                        <span class="counter" data-target="3">0</span><span class="text-primary">+</span>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">Years Learning</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Animated Counters Script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.counter');
        const speed = 200; 

        const animateCounters = (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const updateCount = () => {
                        const target = +counter.getAttribute('data-target');
                        const count = +counter.innerText;
                        const inc = target / speed;

                        if (count < target) {
                            counter.innerText = Math.ceil(count + inc);
                            setTimeout(updateCount, 15);
                        } else {
                            counter.innerText = target;
                        }
                    };
                    updateCount();
                    observer.unobserve(counter); // Only animate once
                }
            });
        };

        const observer = new IntersectionObserver(animateCounters, {
            threshold: 0.5
        });

        counters.forEach(counter => {
            observer.observe(counter);
        });
    });
</script>