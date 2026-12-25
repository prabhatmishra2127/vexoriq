@extends('layouts.app')

@section('title', 'SEO Services | Technical, Local and On-Page SEO | Trixoiq')
@section('meta_description', 'Explore Trixoiq SEO services, from keyword research and local search to technical fixes, content improvements and reporting on organic enquiries.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('pages.services.partials.breadcrumb', ['current' => 'SEO Services'])

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-20">
            <div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white leading-tight mb-6">
                    <span class="text-primary">SEO Services</span> for businesses that rely on search
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-8">
                    We study how potential customers search for your services, identify pages they struggle to find and prioritize changes that can lead to more relevant visits and enquiries.
                </p>
                <a href="{{ route('contact', ['service' => 'seo']) }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                    Get a Quote
                </a>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30 dark:opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl">
                    <svg aria-hidden="true" class="w-12 h-12 text-primary mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! config('offerings.seo.icon') !!}</svg>
                    <h2 class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-4">Key Benefits</h2>
                    <ul class="space-y-3 text-lg font-semibold text-dark dark:text-white">
                        @foreach(config('offerings.seo.benefits') as $benefit)
                            <li><span class="text-primary mr-2" aria-hidden="true">✓</span>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-6 text-sm text-slate-600 dark:text-slate-400">We measure progress against your current performance. Results depend on competition, site history and the changes implemented.</p>
                </div>
            </div>
        </div>

        <h2 class="text-3xl sm:text-4xl font-bold font-manrope text-dark dark:text-white mb-8">What our SEO work covers</h2>
        @php
            $areas = [
                'Keyword Research & Competitor Analysis' => 'We compare the searches that bring visitors to competing sites with your existing pages and map customer questions to the right content.',
                'On-Page SEO' => 'We refine titles, headings, search snippets and internal links so visitors can find the right page and see what to do next.',
                'Off-Page SEO' => 'We review backlinks and identify relevant industry directories, publications and partners that could feature your expertise.',
                'Technical SEO' => 'We check crawling, indexing, redirects, duplicate URLs and mobile performance, then prioritize fixes that affect important pages.',
                'Local SEO' => 'We align business listings and location pages with the areas you serve and the services customers search for nearby.',
                'Google Business Profile Optimization' => 'We review categories, opening hours, service details, photos and contact links to keep your profile accurate and useful.',
                'Content Optimization' => 'We update outdated information, answer questions customers ask before buying and connect helpful articles to relevant service pages.',
                'SEO Audits & Performance Reporting' => 'We establish a baseline and report on search impressions, clicks and tracked enquiries. Each report explains what changed and what to tackle next.',
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($areas as $title => $description)
                <article class="bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">{{ $title }}</h3>
                    <p class="text-slate-600 dark:text-slate-400">{{ $description }}</p>
                </article>
            @endforeach
        </div>
        @include('pages.services.partials.related-and-cta', [
            'ctaTitle' => 'Where should your SEO work start?',
            'ctaText' => 'Share your website, priority services and target locations so we can scope the first round of improvements.',
            'ctaButton' => 'Get a Quote',
        ])
    </div>
</div>
@endsection
