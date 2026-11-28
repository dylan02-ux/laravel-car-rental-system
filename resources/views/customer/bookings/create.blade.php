@extends('layouts.app')

@section('content')
@php
    $input = 'w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500';
    $label = 'block text-sm font-medium text-slate-700 mb-1.5';
@endphp

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-10">
    <a href="{{ route('cars.show', $car) }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-indigo-600 mb-4">
        ← Back to vehicle
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        @if($car->image)
            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}" class="w-full h-56 object-cover">
        @endif

        <div class="p-6 sm:p-8">
            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-[0.2em] mb-2">Book this car</p>
            <h1 class="text-2xl font-bold text-slate-900 mb-1">{{ $car->brand }} {{ $car->model }}</h1>
            <p class="text-slate-500 mb-6">
                ${{ number_format($car->daily_rate, 2) }}/day &middot; {{ $car->seats }} {{ Str::plural('seat', $car->seats) }} &middot; {{ ucfirst($car->transmission) }}
            </p>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bookings.storePublic', $car) }}" method="POST" class="space-y-5"
                  data-rental-form data-rate="{{ $car->daily_rate }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="{{ $label }}">Full Name</label>
                        <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required class="{{ $input }}">
                    </div>
                    <div>
                        <label for="customer_phone" class="{{ $label }}">Phone Number</label>
                        <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required class="{{ $input }}" placeholder="+964 750 123 4567">
                    </div>
                </div>

                <div>
                    <label for="customer_email" class="{{ $label }}">Email</label>
                    <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email) }}" required class="{{ $input }}">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="{{ $label }}">Pick-up Date</label>
                        <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}" min="{{ now()->toDateString() }}" required class="{{ $input }}" data-start>
                    </div>
                    <div>
                        <label for="end_date" class="{{ $label }}">Return Date</label>
                        <input id="end_date" type="date" name="end_date" value="{{ old('end_date') }}" min="{{ now()->addDay()->toDateString() }}" required class="{{ $input }}" data-end>
                    </div>
                </div>
                <p class="-mt-2 text-xs text-red-600 hidden" data-date-error>Return date must be after the pick-up date.</p>

                <div>
                    <label for="payment_method" class="{{ $label }}">Payment Method</label>
                    <select id="payment_method" name="payment_method" required class="{{ $input }}">
                        <option value="">Select a method</option>
                        <option value="credit_card" @selected(old('payment_method') === 'credit_card')>Credit Card</option>
                        <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                        <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank Transfer</option>
                    </select>
                </div>

                <!-- Live price summary -->
                <div class="flex items-center justify-between rounded-xl bg-indigo-50 border border-indigo-100 px-5 py-4">
                    <div>
                        <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Estimated total</p>
                        <p class="text-sm text-slate-600 mt-0.5" data-summary-days>Choose your dates to see the total</p>
                    </div>
                    <p class="text-2xl font-bold text-indigo-600" data-summary-total></p>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl shadow-sm transition-colors">
                    Submit Booking Request
                </button>
                {{-- Hidden fields last, so space-y spacing starts at the first visible field --}}
                @csrf
            </form>
        </div>
    </div>
</div>

@include('partials.rental-dates-script')
@endsection
