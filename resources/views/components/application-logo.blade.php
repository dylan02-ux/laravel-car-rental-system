{{-- CarRental brand mark: indigo tile with the car icon + wordmark. Pass size/spacing classes via attributes. --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-600 text-2xl shadow-lg shadow-indigo-600/30" aria-hidden="true">🚗</span>
    <span class="text-2xl font-bold tracking-tight text-slate-900">Car<span class="text-indigo-600">Rental</span></span>
</span>
