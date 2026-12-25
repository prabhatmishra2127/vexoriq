@extends('layouts.app')

@section('title', 'Website Development | Trixoiq')
@section('meta_description', 'High-conversion, custom business websites designed to generate leads and showcase your brand authority. Fast, secure, and mobile-optimized.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('pages.services.partials.breadcrumb', ['current' => 'Website Development'])

        <!-- Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-20">
            <div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 uppercase tracking-wider">
                    Web Presence
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white leading-tight mb-6">
                    Websites That <span class="text-primary">Convert</span> Visitors into Clients
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-8">
                    Your website is your 24/7 salesperson. We build custom, lightning-fast business websites that establish authority and drive measurable results.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact', ['service' => 'business-website']) }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                        Get a Website Proposal
                    </a>
                    <a href="{{ route('portfolio') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-white dark:bg-slate-800 text-dark dark:text-white border border-slate-200 dark:border-slate-700 font-semibold hover:border-primary hover:text-primary transition-colors shadow-sm">
                        View Our Work
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30 dark:opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center space-x-2 pb-4 mb-5 border-b border-slate-100 dark:border-slate-700">
                        <span class="w-3 h-3 rounded-full bg-red-400"></span>
                        <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                        <span class="ml-2 text-xs text-slate-400 font-mono">yourbusiness.com</span>
                    </div>
                    <div class="space-y-3">
                        <div class="h-4 w-3/4 bg-primary/10 rounded-full"></div>
                        <div class="h-3 w-full bg-slate-100 dark:bg-slate-700 rounded-full"></div>
                        <div class="h-3 w-1/2 bg-slate-100 dark:bg-slate-700 rounded-full"></div>
                        <div class="pt-4 grid grid-cols-2 md:grid-cols-3 gap-3">
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/50 text-center">
                                <p class="text-xs font-bold text-primary">Fast</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Speed</p>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/50 text-center">
                                <p class="text-xs font-bold text-emerald-500">SEO</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Ready</p>
                            </div>
                            <div class="col-span-2 md:col-span-1 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/50 text-center">
                                <p class="text-xs font-bold text-secondary">100%</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Mobile</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features -->
        <div class="mb-20">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="text-3xl font-bold font-manrope text-dark dark:text-white mb-4">Built for Trust, Speed &amp; Leads</h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-3xl mx-auto">Every business website we deliver is engineered to perform across devices and search engines.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 text-center">
                    <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-dark dark:text-white">Blazing Fast Speed</h3>
                    <p class="text-slate-600 dark:text-slate-400">We optimize every asset so your site loads instantly, improving both user experience and Google rankings.</p>
                </div>

                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 text-center">
                    <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-dark dark:text-white">Mobile Optimized</h3>
                    <p class="text-slate-600 dark:text-slate-400">Over 60% of web traffic is mobile. Your site will look stunning and function perfectly on every device size.</p>
                </div>

                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 text-center">
                    <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-dark dark:text-white">SEO Foundations</h3>
                    <p class="text-slate-600 dark:text-slate-400">Built with correct semantic HTML, meta tags, and schema markup to ensure search engines understand your content.</p>
                </div>
            </div>
        </div>

        @include('pages.services.partials.related-and-cta', [
            'relatedServices' => $relatedServices,
            'ctaTitle' => 'Need a High-Converting Business Website?',
            'ctaText' => 'Share your goals and we will craft a fast, modern website that turns visitors into real inquiries.',
            'ctaButton' => 'Get a Website Proposal',
        ])

    </div>
</div>
@endsection
