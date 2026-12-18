<section class="pt-10 pb-16 sm:pt-12 sm:pb-20 bg-white dark:bg-slate-950 transition-colors duration-200 relative overflow-hidden" id="about">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
            
            <!-- Left Side: Image & Metrics -->
            <div class="mb-12 lg:mb-0 relative max-w-[290px] sm:max-w-[350px] lg:max-w-[380px] mx-auto">
                <div class="absolute inset-0 bg-primary/10 -translate-x-3 translate-y-3 sm:-translate-x-4 sm:translate-y-4 rounded-2xl sm:rounded-3xl"></div>
                <img src="{{ asset('images/prabhat-mishra.jpg') }}" alt="Prabhat Mishra - Agency Leader" class="relative rounded-2xl sm:rounded-3xl shadow-2xl w-full object-cover object-top h-[300px] sm:h-[360px] lg:h-[400px]">
                
                <!-- Metrics Card Overlapping -->
                <div class="relative sm:absolute -mt-8 sm:mt-0 sm:-bottom-6 sm:-right-6 bg-white dark:bg-slate-900 rounded-2xl shadow-xl p-3.5 sm:p-5 border border-slate-100 dark:border-slate-800 flex flex-wrap gap-4 sm:gap-6 justify-around sm:justify-center max-w-[92%] sm:max-w-none mx-auto sm:mx-0 z-20">
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-primary font-manrope">50+</div>
                        <div class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider mt-1">Projects<br>Delivered</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-secondary font-manrope">15+</div>
                        <div class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider mt-1">Systems<br>Built</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-accent font-manrope">10+</div>
                        <div class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider mt-1">Tech<br>Used</div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Content & Expertise -->
            <div class="pl-0 lg:pl-8 mt-8 lg:mt-0">
                <span class="text-secondary font-bold tracking-wider uppercase text-xs sm:text-sm flex items-center gap-2"><div class="w-8 h-0.5 bg-secondary"></div> Agency Leader</span>
                <h2 class="mt-3 sm:mt-4 text-2xl sm:text-4xl font-bold font-manrope text-dark dark:text-white mb-4 sm:mb-6 leading-tight">Hi, I'm <span class="text-dark dark:text-white">Prabhat Mishra</span>.</h2>
                <p class="text-slate-600 dark:text-slate-300 mb-6 sm:mb-8 leading-relaxed text-base sm:text-lg">
                    I help businesses, educational institutes, and startups build scalable websites, management systems, and digital products that improve efficiency and growth.
                </p>
                
                <h3 class="text-xs sm:text-sm font-bold text-dark dark:text-white uppercase tracking-wider mb-3 sm:mb-4">Core Expertise</h3>
                <div class="flex flex-wrap gap-2 sm:gap-3 mb-8 sm:mb-10">
                    <span class="px-3 sm:px-4 py-1.5 sm:py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm hover:border-primary hover:text-primary dark:hover:border-primary dark:hover:text-primary transition-colors cursor-default">Laravel</span>
                    <span class="px-3 sm:px-4 py-1.5 sm:py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm hover:border-primary hover:text-primary dark:hover:border-primary dark:hover:text-primary transition-colors cursor-default">MERN</span>
                    <span class="px-3 sm:px-4 py-1.5 sm:py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm hover:border-primary hover:text-primary dark:hover:border-primary dark:hover:text-primary transition-colors cursor-default">React</span>
                    <span class="px-3 sm:px-4 py-1.5 sm:py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm hover:border-primary hover:text-primary dark:hover:border-primary dark:hover:text-primary transition-colors cursor-default">PHP</span>
                    <span class="px-3 sm:px-4 py-1.5 sm:py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm hover:border-primary hover:text-primary dark:hover:border-primary dark:hover:text-primary transition-colors cursor-default">Django</span>
                    <span class="px-3 sm:px-4 py-1.5 sm:py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm hover:border-primary hover:text-primary dark:hover:border-primary dark:hover:text-primary transition-colors cursor-default">Database Design</span>
                </div>

                <a href="{{ route('contact') }}" class="w-full sm:w-auto inline-flex items-center justify-center bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 hover:-translate-y-1 text-base px-8 py-3.5 transition-transform text-center">Discuss Your Project</a>
            </div>
        </div>
    </div>
</section>
