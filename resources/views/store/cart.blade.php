@extends('layouts.store')

@section('title', 'Cart')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-orange-950 mb-6">Your cart</h1>
        <livewire:cart-page />
    </div>
@endsection
