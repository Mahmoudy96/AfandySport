@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-orange-950 mb-6">Checkout</h1>
        <livewire:checkout-page />
    </div>
@endsection
