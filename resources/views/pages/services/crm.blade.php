@extends('layouts.app')

@section('title', 'Custom CRM Development Services | Trixoiq')
@section('meta_description', 'Boost your sales and manage leads effectively with our custom CRM development services. Tailored to your unique business workflow.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('pages.services.partials.breadcrumb', ['current' => 'CRM Development'])

        <!-- Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-20">
            <div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 uppercase tracking-wider">
                    Custom CRM Solutions
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white leading-tight mb-6">
                    Manage Leads &amp; <span class="text-primary">Close Deals</span> Faster
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-8">
                    Stop forcing your business into off-the-shelf CRMs. We build custom Customer Relationship Management systems tailored perfectly to your unique sales process.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact', ['service' => 'crm']) }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                        Discuss Your CRM
                    </a>
                    <a href="{{ route('portfolio') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-white dark:bg-slate-800 text-dark dark:text-white border border-slate-200 dark:border-slate-700 font-semibold hover:border-primary hover:text-primary transition-colors shadow-sm">
                        View Our Work
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30 dark:opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-4 border-b border-slate-100 dark:border-slate-700">
                            <span class="font-bold text-dark dark:text-white">Recent Leads</span>
                            <span class="text-sm text-emerald-500 font-medium">+12% this week</span>
                        </div>
                        <div class="flex items-center space-x-4 p-3 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">A</div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-dark dark:text-white">Acme Corp</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Enterprise Deal</p>
                            </div>
                            <div class="px-2.5 py-1 bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-xs font-semibold rounded-full">Won</div>
                        </div>
                        <div class="flex items-center space-x-4 p-3 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold">G</div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-dark dark:text-white">Global Tech</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">CRM Implementation</p>
                            </div>
                            <div class="px-2.5 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-500 text-xs font-semibold rounded-full">Negotiation</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features -->
        <div class="mb-20">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="text-3xl font-bold font-manrope text-dark dark:text-white mb-4">Why a Custom CRM?</h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-3xl mx-auto">Built around your team's real sales pipeline without recurring per-seat licensing fees.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">No Per-User Fees</h3>
                    <p class="text-slate-600 dark:text-slate-400">Stop paying expensive monthly subscriptions for every employee. You own the software, allowing unlimited users without recurring licensing costs.</p>
                </div>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Exact Workflow Match</h3>
                    <p class="text-slate-600 dark:text-slate-400">Off-the-shelf CRMs dictate how you work. A custom CRM is designed around how your team already operates, reducing training time and increasing adoption.</p>
                </div>
                <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark dark:text-white mb-3">Seamless Integrations</h3>
                    <p class="text-slate-600 dark:text-slate-400">Connect your CRM directly to your website, ERP, accounting software, and marketing tools via custom APIs for a unified business ecosystem.</p>
                </div>
            </div>
        </div>

        @include('pages.services.partials.related-and-cta', [
            'relatedServices' => $relatedServices,
            'ctaTitle' => 'Ready to Build a CRM Around Your Sales Team?',
            'ctaText' => 'Tell us about your lead workflow and we will design a custom CRM that saves hours every week.',
            'ctaButton' => 'Discuss Your CRM',
        ])

    </div>
</div>
@endsection
