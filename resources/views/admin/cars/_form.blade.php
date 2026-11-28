{{--
    Shared Add / Edit car form.
    Expects: $categories, optional $car (edit mode), $action, $method ('POST'|'PUT'), $submitLabel
--}}
@php
    $car = $car ?? null;
    $input = 'w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500';
    $label = 'block text-xs font-medium text-slate-700 mb-1.5';
    $error = 'mt-1.5 text-xs text-red-600';
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-8">

    <!-- Vehicle -->
    <div>
        <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Vehicle</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="brand" class="{{ $label }}">Brand</label>
                <input id="brand" type="text" name="brand" value="{{ old('brand', $car?->brand) }}" required class="{{ $input }}" placeholder="e.g. Toyota">
                @error('brand') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="model" class="{{ $label }}">Model</label>
                <input id="model" type="text" name="model" value="{{ old('model', $car?->model) }}" required class="{{ $input }}" placeholder="e.g. RAV4">
                @error('model') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="category_id" class="{{ $label }}">Category</label>
                <select id="category_id" name="category_id" required class="{{ $input }}">
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $car?->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="year" class="{{ $label }}">Year</label>
                <input id="year" type="number" name="year" min="1990" max="{{ date('Y') + 1 }}" value="{{ old('year', $car?->year) }}" required class="{{ $input }}" placeholder="{{ date('Y') }}">
                @error('year') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <hr class="border-slate-100">

    <!-- Specs & Pricing -->
    <div>
        <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Specs & Pricing</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label for="daily_rate" class="{{ $label }}">Daily Rate (USD)</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-slate-400">$</span>
                    <input id="daily_rate" type="number" name="daily_rate" step="0.01" min="1" value="{{ old('daily_rate', $car?->daily_rate) }}" required class="{{ $input }} pl-7" placeholder="75.00">
                </div>
                @error('daily_rate') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="seats" class="{{ $label }}">Seats</label>
                <input id="seats" type="number" name="seats" min="1" max="15" value="{{ old('seats', $car?->seats) }}" required class="{{ $input }}" placeholder="5">
                @error('seats') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="color" class="{{ $label }}">Color</label>
                <input id="color" type="text" name="color" value="{{ old('color', $car?->color) }}" required class="{{ $input }}" placeholder="e.g. White">
                @error('color') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="transmission" class="{{ $label }}">Transmission</label>
                <select id="transmission" name="transmission" required class="{{ $input }}">
                    <option value="">Select transmission</option>
                    <option value="automatic" @selected(old('transmission', $car?->transmission) === 'automatic')>Automatic</option>
                    <option value="manual" @selected(old('transmission', $car?->transmission) === 'manual')>Manual</option>
                </select>
                @error('transmission') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="status" class="{{ $label }}">Status</label>
                <select id="status" name="status" required class="{{ $input }}">
                    @foreach(['available' => 'Available', 'rented' => 'Rented', 'maintenance' => 'Maintenance'] as $value => $text)
                        <option value="{{ $value }}" @selected(old('status', $car?->status ?? 'available') === $value)>{{ $text }}</option>
                    @endforeach
                </select>
                @error('status') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <hr class="border-slate-100">

    <!-- Photo & Description -->
    <div>
        <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Photo & Description</h3>
        <div class="space-y-5">
            <div>
                <label for="image" class="{{ $label }}">Photo</label>
                <div class="flex items-center gap-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4">
                    @if($car?->image)
                        <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}" class="h-16 w-24 rounded-lg object-cover border border-slate-200">
                    @else
                        <div class="flex h-16 w-24 items-center justify-center rounded-lg bg-white border border-slate-200 text-2xl" aria-hidden="true">📷</div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="mt-1 text-xs text-slate-400">JPG, PNG or WebP, up to 5 MB.{{ $car?->image ? ' Leave empty to keep the current photo.' : '' }}</p>
                    </div>
                </div>
                @error('image') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="description" class="{{ $label }}">Description</label>
                <textarea id="description" name="description" rows="4" class="{{ $input }}" placeholder="A short description customers will see on the car page.">{{ old('description', $car?->description) }}</textarea>
                @error('description') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="pt-2 flex justify-end gap-3">
        <a href="{{ route('admin.cars.index') }}" class="inline-flex items-center px-5 py-2.5 border border-slate-200 rounded-xl text-slate-600 text-sm font-semibold hover:bg-slate-50 transition-colors">Cancel</a>
        <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">{{ $submitLabel }}</button>
    </div>
    {{-- Hidden fields last, so space-y spacing starts at the first visible field --}}
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif
</form>
