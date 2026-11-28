@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-10">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-[0.2em] mb-2">Vehicle Management</p>
            <h1 class="text-3xl font-bold text-slate-900">Edit {{ $car->brand }} {{ $car->model }}</h1>
            <p class="text-slate-500 mt-1">Update this vehicle's details, price or photo.</p>
        </div>
        <a href="{{ route('admin.cars.index') }}" class="text-slate-600 hover:text-indigo-600 font-medium text-sm whitespace-nowrap">← Back to Cars</a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm">
        @include('admin.cars._form', [
            'action' => route('admin.cars.update', $car),
            'method' => 'PUT',
            'submitLabel' => 'Save Changes',
        ])
    </div>
</div>
@endsection
