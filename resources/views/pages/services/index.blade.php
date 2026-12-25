@extends('layouts.app')

@section('title', 'Our Services | Trixoiq')
@section('meta_description', 'Explore website development, SEO services, app development, CRM development, school management systems and website optimization from Trixoiq.')

@section('content')
    <div style="padding-top: 5rem;" class="bg-slate-50 dark:bg-slate-900 min-h-screen transition-colors duration-200">
        @include('sections.services')
    </div>
@endsection
