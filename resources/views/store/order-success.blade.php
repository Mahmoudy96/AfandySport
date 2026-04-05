@extends('layouts.store')

@section('title', 'Order confirmed')

@section('content')
    <div class="max-w-lg mx-auto px-4 py-16 text-center">
        <div class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-orange-200 text-orange-800 text-2xl">✓</div>
        <h1 class="mt-6 text-2xl font-bold text-orange-950">Thank you!</h1>
        <p class="mt-2 text-sm text-orange-900/70">
            Your order has been recorded. This is a demo — no payment was processed.
        </p>
        @if (session('order_id'))
            <p class="mt-6 rounded-lg border border-orange-200 bg-orange-50 px-4 py-3 font-mono text-sm text-orange-950">
                Order reference: <strong>{{ session('order_id') }}</strong>
            </p>
            <p class="mt-2 text-sm text-orange-900/60">
                Total: {{ store_money(session('order_total')) }}
            </p>
        @endif
        <a href="{{ route('store.index') }}" class="mt-8 inline-block rounded-lg bg-orange-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-orange-500">
            Back to shop
        </a>
    </div>
@endsection
