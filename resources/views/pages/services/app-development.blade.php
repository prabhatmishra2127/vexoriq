@extends('layouts.app')

@section('title', 'Android & iOS App Development | Trixoiq')
@section('meta_description', 'Plan, design and launch an Android or iOS app with Trixoiq. Explore mobile UX design, app development and integration with your existing systems.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('pages.services.partials.breadcrumb', ['current' => 'App Development'])

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark dark:text-white leading-tight mb-6">
                    <span class="text-primary">App Development</span> for Android and iOS
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 dark:text-slate-400 mb-8">
                    What should customers be able to do from their phones? Tell us how they book a visit, place an order or track a delivery today. We’ll map the steps, build a prototype and test it with you before development starts.
                </p>
                <a href="{{ route('contact', ['service' => 'app-development']) }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                    Discuss Your App
                </a>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30 dark:opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl space-y-4 text-slate-600 dark:text-slate-300">
                    <h2 class="text-lg font-bold text-dark dark:text-white">Android &amp; iOS development</h2>
                    <p>We build for the devices your customers use, test on different screen sizes and prepare your app for store submission.</p>
                    <h2 class="text-lg font-bold text-dark dark:text-white">Mobile experience</h2>
                    <p>We simplify forms, make controls easy to reach and show users how to recover when a connection drops.</p>
                    <h2 class="text-lg font-bold text-dark dark:text-white">Security and growth</h2>
                    <p>We connect the app to your existing systems, set access permissions for each role and test how the app handles peak traffic.</p>
                </div>
            </div>
        </div>
        @include('pages.services.partials.related-and-cta')
    </div>
</div>
@endsection
