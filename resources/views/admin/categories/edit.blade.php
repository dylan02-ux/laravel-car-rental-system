@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-10">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-[0.2em] mb-2">Category Management</p>
            <h1 class="text-3xl font-bold text-slate-900">Edit {{ $category->name }}</h1>
            <p class="text-slate-500 mt-1">Rename this category or update its description.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="text-slate-600 hover:text-indigo-600 font-medium text-sm whitespace-nowrap">← Back to Categories</a>
    </div>
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-5">
            <div>
                <label for="name" class="block text-xs font-medium text-slate-700 mb-1.5">Category Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required placeholder="e.g. SUV"
                       class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-medium text-slate-700 mb-1.5">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="What kind of vehicles belong in this category?"
                          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">{{ old('description', $category->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-5 py-2.5 border border-slate-200 rounded-xl text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">Cancel</a>
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">Save Changes</button>
            </div>
            {{-- Hidden fields last, so space-y spacing starts at the first visible field --}}
            @csrf
            @method('PUT')
        </form>
    </div>
</div>
@endsection
