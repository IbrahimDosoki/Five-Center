@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-emerald-600 bg-emerald-50 border border-emerald-200 p-3 rounded-lg mb-4']) }}>
        {{ $status }}
    </div>
@endif
