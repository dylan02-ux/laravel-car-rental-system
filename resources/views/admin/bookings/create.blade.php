@extends('layouts.app')

@section('content')
@php
    $input = 'w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500';
    $label = 'block text-xs font-medium text-slate-700 mb-1.5';
@endphp

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-10">

    <!-- Page Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-[0.2em] mb-2">Rental Management</p>
            <h1 class="text-3xl font-bold text-slate-900">Assign New Rental</h1>
            <p class="text-slate-500 mt-1">Manually create a booking for a phone or walk-in customer.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="text-slate-600 hover:text-indigo-600 font-medium text-sm whitespace-nowrap">
            ← Back to Bookings
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <p class="font-semibold mb-1">Please fix the following:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm">
        <form action="{{ route('admin.bookings.store') }}" method="POST" class="space-y-8" data-rental-form>

            <!-- Customer Details -->
            <div>
                <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Customer Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="customer_name" class="{{ $label }}">Full Name</label>
                        <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required class="{{ $input }}" placeholder="e.g. Sarah Ahmed">
                    </div>
                    <div>
                        <label for="customer_email" class="{{ $label }}">Email Address</label>
                        <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" required class="{{ $input }}" placeholder="e.g. sarah@example.com">
                    </div>
                    <div>
                        <label for="customer_phone" class="{{ $label }}">Phone Number</label>
                        <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required class="{{ $input }}" placeholder="e.g. +964 750 123 4567">
                    </div>
                    <div>
                        <label for="customer_address" class="{{ $label }}">Address <span class="text-slate-400 font-normal">(optional)</span></label>
                        <input id="customer_address" type="text" name="customer_address" value="{{ old('customer_address') }}" class="{{ $input }}" placeholder="e.g. 60 Meter St, Erbil">
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- Vehicle & Schedule -->
            <div>
                <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Vehicle & Schedule</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="car_id" class="{{ $label }}">Vehicle</label>
                        <select id="car_id" name="car_id" required class="{{ $input }}" data-rate-select>
                            <option value="">Select a car</option>
                            @foreach($cars as $car)
                                <option value="{{ $car->id }}" data-rate="{{ $car->daily_rate }}"
                                    @selected(old('car_id', $selectedCarId ?? null) == $car->id)>
                                    {{ $car->brand }} {{ $car->model }} (${{ number_format($car->daily_rate, 2) }}/day)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="start_date" class="{{ $label }}">Start Date</label>
                        <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}" min="{{ now()->toDateString() }}" required class="{{ $input }}" data-start>
                    </div>
                    <div>
                        <label for="end_date" class="{{ $label }}">End Date</label>
                        <input id="end_date" type="date" name="end_date" value="{{ old('end_date') }}" min="{{ now()->addDay()->toDateString() }}" required class="{{ $input }}" data-end>
                    </div>
                </div>

                <!-- Live price summary -->
                <div class="mt-5 flex items-center justify-between rounded-xl bg-slate-50 border border-slate-100 px-5 py-4 text-sm">
                    <span class="text-slate-500" data-summary-days>Select a car and dates to see the total</span>
                    <span class="text-lg font-bold text-indigo-600" data-summary-total></span>
                </div>
                <p class="mt-2 text-xs text-red-600 hidden" data-date-error>End date must be after the start date.</p>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center px-5 py-2.5 border border-slate-200 rounded-xl text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">Cancel</a>
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">Save Booking</button>
            </div>
            {{-- Hidden fields last, so space-y spacing starts at the first visible field --}}
            @csrf
        </form>
    </div>
</div>

@include('partials.rental-dates-script')
@endsection
