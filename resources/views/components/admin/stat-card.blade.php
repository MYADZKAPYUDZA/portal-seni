@props(['label', 'value', 'note' => '', 'icon' => 'info'])

<div class="flex flex-col justify-between gap-4 rounded-lg border border-outline-variant bg-surface-container-lowest p-6">
    <div class="flex items-center justify-between gap-3">
        <span class="type-label-sm text-on-surface-variant">{{ $label }}</span>
        <x-icon :name="$icon" class="h-5 w-5 shrink-0 text-primary" />
    </div>
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <span class="type-headline-md text-on-background">{{ $value }}</span>
        @if ($note !== '')
            <span class="text-xs text-on-surface-variant">{{ $note }}</span>
        @endif
    </div>
</div>
