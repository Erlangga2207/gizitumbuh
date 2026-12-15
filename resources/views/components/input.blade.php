@props(['name', 'label', 'type' => 'text', 'suffix' => null, 'hint' => null, 'value' => null])
@php
    $id = $attributes->get('id', $name);
    $error = $errors->first($name);
    $describedBy = trim(($error ? $id.'-error ' : '').($hint ? $id.'-hint' : ''));
@endphp
<div>
    <label for="{{ $id }}" class="field-label">{{ $label }}</label>
    <div class="relative">
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
            @if ($error) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('id')->merge(['class' => 'field-input'.($suffix ? ' pr-12' : '')]) }}>
        @if ($suffix)
            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-sm font-medium text-muted-foreground">{{ $suffix }}</span>
        @endif
    </div>
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-sm text-muted-foreground">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="field-error"><x-icon name="octagon-alert" size="16" />{{ $error }}</p>
    @endif
</div>
