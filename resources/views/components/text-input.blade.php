@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'px-3 py-2.5 text-sm border-slate-200 bg-white focus:border-indigo-500 focus:ring-indigo-500/20 focus:ring-2 rounded-xl shadow-sm']) !!}>
