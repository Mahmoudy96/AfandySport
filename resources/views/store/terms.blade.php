@extends('layouts.store')

@section('title', 'Terms of Service')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-orange-950 mb-2">Terms of Service</h1>
        <p class="text-sm text-orange-800/70 mb-8">Last updated: {{ date('F j, Y') }}</p>

        <div class="max-w-none text-orange-950/90 space-y-4 text-sm leading-relaxed">
            <p>
                These Terms of Service (“Terms”) govern your use of {{ config('app.name') }}’s website and services.
                By accessing or using our site, you agree to these Terms. If you do not agree, do not use the service.
            </p>
            <p>
                <strong class="text-orange-950">Placeholder.</strong> Replace this page with terms drafted for your
                jurisdiction, business model, and products. A qualified attorney should review your final terms.
            </p>
            <h2 class="text-lg font-semibold text-orange-950 pt-2">Use of the service</h2>
            <p>
                You agree to use the service only for lawful purposes and in a way that does not infringe the rights of
                others or restrict their use of the service.
            </p>
            <h2 class="text-lg font-semibold text-orange-950 pt-2">Orders and pricing</h2>
            <p>
                Product descriptions, availability, and prices may change without notice. We reserve the right to refuse
                or cancel orders at our discretion.
            </p>
            <h2 class="text-lg font-semibold text-orange-950 pt-2">Contact</h2>
            <p>
                For questions about these Terms, contact us using the details you publish for your business.
            </p>
        </div>
    </div>
@endsection
