@extends('layouts.app')

@section('title', 'Laravel Development Services | Expert Laravel Agency - Trixoiq')
@section('meta_description', 'Hire expert Laravel developers for custom web applications, APIs, and complex business software. We build scalable and secure Laravel solutions.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('pages.services.partials.breadcrumb', ['current' => 'Laravel Development'])

        <!-- Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-20">
            <div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 uppercase tracking-wider">
                    Expert Laravel Development
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white leading-tight mb-6">
                    Custom <span class="text-primary">Laravel</span> Web Applications
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-8">
                    We build high-performance, secure, and scalable web applications using the Laravel framework. From complex MVPs to enterprise-grade portals.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                        Start Your Project
                    </a>
                    <a href="{{ route('portfolio') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-white dark:bg-slate-800 text-dark dark:text-white border border-slate-200 dark:border-slate-700 font-semibold hover:border-primary hover:text-primary transition-colors shadow-sm">
                        View Our Work
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30 dark:opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    </div>
                    <pre class="text-sm text-slate-800 dark:text-slate-300 font-mono overflow-x-auto"><code><span class="text-purple-600 dark:text-purple-400">Route::</span><span class="text-blue-600 dark:text-blue-400">get</span>('/success', <span class="text-orange-600 dark:text-orange-400">function</span> () {
    <span class="text-purple-600 dark:text-purple-400">return</span> <span class="text-blue-600 dark:text-blue-400">response</span>()->json([
        'status' => 'Agency Hired',
        'result' => 'Scalable Application Built',
        'framework' => 'Laravel 12.x'
    ]);
});</code></pre>
                </div>
            </div>
        </div>

        <!-- Features / Why Laravel -->
        <div class="mb-20">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="text-3xl font-bold font-manrope text-dark dark:text-white mb-4">Why Choose Laravel for Your Business?</h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-3xl mx-auto">Laravel is the PHP framework for web artisans. It provides a robust structure for creating complex applications quickly and securely.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Enterprise Security</h3>
                    <p class="text-slate-600 dark:text-slate-400">Built-in protection against SQL injection, cross-site request forgery, and cross-site scripting. Your data is safe with us.</p>
                </div>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">High Performance</h3>
                    <p class="text-slate-600 dark:text-slate-400">Integrated caching systems like Redis and Memcached ensure your application loads lightning fast, even under heavy traffic.</p>
                </div>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Highly Scalable</h3>
                    <p class="text-slate-600 dark:text-slate-400">As your business grows, your application grows with it. Laravel easily integrates with AWS, Forge, and horizontal scaling tools.</p>
                </div>
            </div>
        </div>

        @include('pages.services.partials.related-and-cta', [
            'relatedServices' => $relatedServices,
            'ctaTitle' => 'Ready to Build Your Custom Application?',
            'ctaText' => "Let's discuss your project requirements and see how our Laravel expertise can help you achieve your business goals.",
            'ctaButton' => 'Schedule a Free Consultation',
        ])

    </div>
</div>
@endsection
