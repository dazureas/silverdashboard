@props(['active', 'icon', 'label'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 px-4 py-3 text-sm font-bold text-primary bg-primary/10 rounded-xl transition-all duration-200 shadow-sm ring-1 ring-primary/20'
            : 'flex items-center gap-3 px-4 py-3 text-sm font-semibold text-mutedc hover:text-textc hover:bg-bg rounded-xl transition-all duration-200 group';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    <i data-lucide="{{ $icon }}" class="w-5 h-5 shrink-0 {{ ($active ?? false) ? 'text-primary' : 'text-mutedc group-hover:text-textc' }}"></i>
    <span x-show="!sidebarCollapsed" x-transition.opacity class="truncate">
        {{ $label }}
    </span>
</a>