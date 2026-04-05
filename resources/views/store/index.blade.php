@extends('layouts.store')

@section('title', 'Shop')

@section('content')
    <section class="relative overflow-hidden border-b border-orange-200/60 bg-gradient-to-br from-orange-100 via-store-beige to-orange-50">
        <div class="absolute inset-0 opacity-30 bg-cover bg-center hidden sm:block" style="background-image: url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=1920&q=80');"></div>
        <div class="relative max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="max-w-2xl">
                <p class="text-orange-800 text-xs font-semibold uppercase tracking-widest">Equipment & apparel</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-orange-950 sm:text-4xl">{{ config('app.name') }}</h1>
                <p class="mt-3 text-base text-orange-900/85 leading-relaxed">
                    Quality gear for football, basketball, running, fitness, and the outdoors — curated for players and teams who care about performance.
                </p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h2 class="text-xl font-bold text-orange-950 mb-6">Catalog</h2>
        <livewire:store-catalog />
    </section>
@endsection
