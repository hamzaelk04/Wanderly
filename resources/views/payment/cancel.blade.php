@extends('layouts.app')

@section('content')
    <section class="grow flex flex-col items-center justify-center px-4 py-12 md:py-20 text-center">
        <span class="material-symbols-outlined text-6xl text-on-surface-variant mb-6">cancel</span>
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-on-surface mb-4">Payment Cancelled</h1>
        <p class="text-on-surface-variant text-lg max-w-md mx-auto mb-8">
            Your payment was cancelled and you have not been charged.
        </p>
        <a href="{{ url('/events') }}"
            class="inline-flex items-center gap-2 bg-primary text-on-primary font-bold px-6 py-3 rounded-full">
            Browse events
        </a>
    </section>
@endsection
