@extends('layouts.app')

@section('title', 'Website Optimization Services | Speed, Core Web Vitals & SEO - Trixoiq')
@section('meta_description', 'Make your website lightning fast. Fix Core Web Vitals, reduce load times, improve technical SEO, and boost conversion rates.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('pages.services.partials.breadcrumb', ['current' => 'Website Optimization'])

        <!-- Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-20">
            <div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 uppercase tracking-wider">
                    Speed &amp; Performance
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white leading-tight mb-6">
                    Turn Slow Sites Into <span class="text-primary">Fast, High-Converting</span> Assets
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-8">
                    Every second of delay costs leads and rankings. We audit, tune, and optimize your website for blazing speed, passing Core Web Vitals, and higher conversions.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact', ['service' => 'website-optimization']) }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                        Request a Speed Audit
                    </a>
                    <a href="{{ route('portfolio') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-white dark:bg-slate-800 text-dark dark:text-white border border-slate-200 dark:border-slate-700 font-semibold hover:border-primary hover:text-primary transition-colors shadow-sm">
                        View Our Work
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30 dark:opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100 dark:border-slate-700">
                        <span class="font-bold text-dark dark:text-white">Performance Target</span>
                        <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 px-2.5 py-1 rounded-full">Core Web Vitals</span>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-1.5">
                                <span class="text-slate-700 dark:text-slate-300">Performance</span>
                                <span class="text-emerald-600 dark:text-emerald-400">95+ / 100</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: 96%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-1.5">
                                <span class="text-slate-700 dark:text-slate-300">Technical SEO</span>
                                <span class="text-primary">98+ / 100</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: 98%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-1.5">
                                <span class="text-slate-700 dark:text-slate-300">Best Practices &amp; Accessibility</span>
                                <span class="text-secondary">95+ / 100</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                <div class="h-full bg-secondary rounded-full" style="width: 95%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Optimization Areas -->
        <div class="mb-20">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl font-bold font-manrope text-dark dark:text-white mb-4">What We Optimize</h2>
                <p class="text-slate-600 dark:text-slate-400 text-lg">End-to-end technical improvements that make a measurable impact on both Google rankings and user experience.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Lightning Fast Load Times</h3>
                    <p class="text-slate-600 dark:text-slate-400">Image compression, lazy loading, CSS/JS minification, database query tuning, and smart caching for sub-second responses.</p>
                </div>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Core Web Vitals Fixes</h3>
                    <p class="text-slate-600 dark:text-slate-400">Resolve LCP, INP, and CLS issues across desktop and mobile so your website meets Google's page experience standards.</p>
                </div>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Conversion Rate Boost</h3>
                    <p class="text-slate-600 dark:text-slate-400">Fix mobile UX bottlenecks, clarify calls-to-action, and tighten technical SEO metadata so more visitors become leads.</p>
                </div>
            </div>
        </div>

        @include('pages.services.partials.related-and-cta', [
            'relatedServices' => $relatedServices,
            'ctaTitle' => 'Ready to Speed Up Your Website?',
            'ctaText' => 'Share your website URL and we will identify the highest-impact performance and SEO fixes for you.',
            'ctaButton' => 'Get a Free Audit',
        ])

    </div>
</div>
@endsection
