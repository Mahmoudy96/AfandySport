@extends('layouts.store')

@section('title', 'Order history')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-10">
        <h1 class="text-2xl font-bold text-orange-950">Your orders</h1>
        <p class="mt-1 text-sm text-orange-900/70">Purchases linked to your account.</p>

        @if ($orders->isEmpty())
            <p class="mt-8 rounded-xl border border-orange-200 bg-orange-50/80 px-4 py-8 text-center text-sm text-orange-900/70">
                No orders yet. <a href="{{ route('store.index') }}" class="font-medium text-orange-800 underline hover:text-orange-700">Browse the shop</a>
            </p>
        @else
            <ul class="mt-8 space-y-6">
                @foreach ($orders as $order)
                    <li class="rounded-xl border border-orange-200 bg-orange-50/80 p-4">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <p class="font-mono text-sm font-semibold text-orange-950">{{ $order->reference }}</p>
                            <p class="text-sm text-orange-900/60">{{ $order->created_at->format('M j, Y g:i A') }}</p>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-orange-950">{{ store_money($order->total) }}</p>
                        <ul class="mt-3 space-y-1 border-t border-orange-200/80 pt-3">
                            @foreach ($order->items as $item)
                                <li class="flex justify-between gap-3 text-xs text-orange-900/80">
                                    <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                                    <span class="shrink-0">{{ store_money($item->line_total) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
