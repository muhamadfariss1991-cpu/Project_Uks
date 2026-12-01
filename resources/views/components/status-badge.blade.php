@props(['status'])

@php
    $classes = match ($status) {
        'Ditangani' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Istirahat di UKS' => 'bg-amber-50 text-amber-700 border-amber-200',
        'Pulang' => 'bg-sky-50 text-sky-700 border-sky-200',
        'Dirujuk' => 'bg-blue-50 text-blue-700 border-blue-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ $status }}
</span>
