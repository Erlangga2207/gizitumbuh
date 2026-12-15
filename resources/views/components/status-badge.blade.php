@props(['severity'])
<span {{ $attributes->merge(['class' => 'badge badge-'.$severity->value]) }}>
    <x-icon :name="$severity->icon()" size="16" />
    {{ $severity->label() }}
</span>
