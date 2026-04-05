@extends('layouts.store')

@section('title', 'Privacy Policy')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-orange-950 mb-2">Privacy Policy</h1>
        <p class="text-sm text-orange-800/70 mb-8">Last updated: {{ date('F j, Y') }}</p>

        <div class="max-w-none text-orange-950/90 space-y-4 text-sm leading-relaxed">
            <p>
                This Privacy Policy describes how {{ config('app.name') }} (“we”, “us”) collects, uses, and shares
                information when you use our website and services.
            </p>
            <p>
                <strong class="text-orange-950">Placeholder.</strong> Replace this page with a policy that matches your
                actual data practices and applicable laws (for example GDPR, Israeli privacy law, or others that apply
                to your users). A qualified professional should review your final policy.
            </p>
            <h2 class="text-lg font-semibold text-orange-950 pt-2">Information we collect</h2>
            <p>
                We may collect information you provide directly (such as account and order details) and technical
                information automatically (such as device and usage data) as needed to operate the service.
            </p>
            <h2 class="text-lg font-semibold text-orange-950 pt-2">How we use information</h2>
            <p>
                We use information to provide and improve the service, process orders, communicate with you, and comply
                with legal obligations.
            </p>
            <h2 class="text-lg font-semibold text-orange-950 pt-2">Third parties</h2>
            <p>
                We may use service providers (for example hosting, analytics, or sign-in providers) that process data on
                our behalf according to their terms and our agreements with them.
            </p>
            <h2 class="text-lg font-semibold text-orange-950 pt-2">Contact</h2>
            <p>
                For privacy-related requests, contact us using the details you publish for your business.
            </p>
        </div>
    </div>
@endsection
