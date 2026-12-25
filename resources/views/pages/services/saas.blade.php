@extends('layouts.app')

@section('title', 'SaaS Development Services | Multi-Tenant Cloud Products - Trixoiq')
@section('meta_description', 'Launch scalable multi-tenant SaaS products with subscription billing, role-based dashboards, APIs, and cloud-ready architecture.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('pages.services.partials.breadcrumb', ['current' => 'SaaS Development'])

        <!-- Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-20">
            <div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 uppercase tracking-wider">
                    SaaS Product Engineering
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white leading-tight mb-6">
                    Build Scalable <span class="text-primary">SaaS</span> Products Ready to Grow
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-8">
                    From MVP launch to multi-tenant enterprise platforms, we engineer secure Software-as-a-Service products with recurring billing, analytics, and clean cloud architecture.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                        Launch Your SaaS
                    </a>
                    <a href="{{ route('estimator') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-white dark:bg-slate-800 text-dark dark:text-white border border-slate-200 dark:border-slate-700 font-semibold hover:border-primary hover:text-primary transition-colors shadow-sm">
                        Estimate Cost
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30 dark:opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100 dark:border-slate-700">
                        <span class="font-bold text-dark dark:text-white">SaaS Platform Metrics</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">Live</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/50">
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">Active Workspaces</p>
                            <p class="text-2xl font-extrabold text-dark dark:text-white">128+</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/50">
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">Uptime SLA</p>
                            <p class="text-2xl font-extrabold text-primary">99.9%</p>
                        </div>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-slate-700/50">
                            <span class="font-medium text-slate-700 dark:text-slate-200">Multi-tenant Isolation</span>
                            <span class="text-emerald-500 font-bold">Enabled</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-slate-700/50">
                            <span class="font-medium text-slate-700 dark:text-slate-200">Subscriptions &amp; Webhooks</span>
                            <span class="text-primary font-bold">Synced</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-slate-700/50">
                            <span class="font-medium text-slate-700 dark:text-slate-200">Role-Based Access Control</span>
                            <span class="text-secondary font-bold">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Core Capabilities -->
        <div class="mb-20">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl font-bold font-manrope text-dark dark:text-white mb-4">Everything Your SaaS Product Needs</h2>
                <p class="text-slate-600 dark:text-slate-400 text-lg">Built from day one to onboard paying customers reliably and scale effortlessly.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Multi-Tenant Architecture</h3>
                    <p class="text-slate-600 dark:text-slate-400">Clean workspace separation, team invitations, and granular user permissions designed for B2B and B2C growth.</p>
                </div>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Subscription Management</h3>
                    <p class="text-slate-600 dark:text-slate-400">Automated plan upgrades, free trials, invoicing, and payment gateway integrations (Stripe, Razorpay) with webhook handling.</p>
                </div>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Scalable Infrastructure</h3>
                    <p class="text-slate-600 dark:text-slate-400">REST APIs, background queues, caching layers, and super-admin dashboards engineered to handle rapid user adoption.</p>
                </div>
            </div>
        </div>

        @include('pages.services.partials.related-and-cta', [
            'relatedServices' => $relatedServices,
            'ctaTitle' => 'Have a SaaS Idea Ready to Launch?',
            'ctaText' => 'Turn your product vision into a scalable, revenue-ready platform with clean architecture from day one.',
            'ctaButton' => 'Schedule a Strategy Call',
        ])

    </div>
</div>
@endsection
