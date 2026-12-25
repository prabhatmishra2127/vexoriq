@extends('layouts.app')

@section('title', 'Custom ERP Development | Enterprise Software Solutions - Trixoiq')
@section('meta_description', 'Streamline your operations with custom Enterprise Resource Planning (ERP) software. Build scalable systems to manage your entire business.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('pages.services.partials.breadcrumb', ['current' => 'ERP Development'])

        <!-- Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-20">
            <div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 uppercase tracking-wider">
                    Enterprise Solutions
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white leading-tight mb-6">
                    Custom <span class="text-primary">ERP</span> Systems
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-8">
                    Connect your inventory, HR, finance, and operations into one seamless custom application designed specifically for your enterprise.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                        Consult with an Expert
                    </a>
                    <a href="{{ route('portfolio') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-white dark:bg-slate-800 text-dark dark:text-white border border-slate-200 dark:border-slate-700 font-semibold hover:border-primary hover:text-primary transition-colors shadow-sm">
                        View Our Work
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30 dark:opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100 dark:border-slate-700">
                        <span class="font-bold text-dark dark:text-white">Unified Operations</span>
                        <span class="px-2.5 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold">Real-Time Sync</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/50 border border-slate-100 dark:border-slate-700">
                            <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-1">Inventory</p>
                            <p class="text-sm font-bold text-dark dark:text-white">Multi-Warehouse</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/50 border border-slate-100 dark:border-slate-700">
                            <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-1">HRMS</p>
                            <p class="text-sm font-bold text-dark dark:text-white">Payroll &amp; Staff</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/50 border border-slate-100 dark:border-slate-700">
                            <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-1">Finance</p>
                            <p class="text-sm font-bold text-dark dark:text-white">GST &amp; Invoicing</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/50 border border-slate-100 dark:border-slate-700">
                            <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-1">Analytics</p>
                            <p class="text-sm font-bold text-dark dark:text-white">KPI Dashboards</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modules -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 md:p-12 shadow-sm border border-slate-100 dark:border-slate-700 mb-20">
            <h2 class="text-2xl sm:text-3xl font-bold font-manrope mb-8 sm:mb-10 text-dark dark:text-white text-center">Modules We Build</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center font-bold">1</div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-dark dark:text-white">Inventory &amp; Supply Chain</h3>
                        <p class="mt-1 text-slate-600 dark:text-slate-400 text-sm">Real-time tracking, automated reordering, and warehouse management.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center font-bold">2</div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-dark dark:text-white">Human Resources (HRMS)</h3>
                        <p class="mt-1 text-slate-600 dark:text-slate-400 text-sm">Payroll, attendance, performance tracking, and employee portals.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center font-bold">3</div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-dark dark:text-white">Finance &amp; Accounting</h3>
                        <p class="mt-1 text-slate-600 dark:text-slate-400 text-sm">Invoicing, expense tracking, and custom financial reporting.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center font-bold">4</div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-dark dark:text-white">Business Intelligence</h3>
                        <p class="mt-1 text-slate-600 dark:text-slate-400 text-sm">Custom dashboards, predictive analytics, and KPI tracking.</p>
                    </div>
                </div>
            </div>
        </div>

        @include('pages.services.partials.related-and-cta', [
            'relatedServices' => $relatedServices,
            'ctaTitle' => 'Ready to Unify Your Business Operations?',
            'ctaText' => 'Replace scattered spreadsheets and disconnected tools with one custom ERP tailored to your workflows.',
            'ctaButton' => 'Consult with an Expert',
        ])

    </div>
</div>
@endsection
