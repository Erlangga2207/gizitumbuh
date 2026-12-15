@props(['name', 'label', 'options' => [], 'value' => null])
@php
    $error = $errors->first($name);
    $current = old($name, $value);
@endphp
<fieldset @if ($error) aria-describedby="{{ $name }}-error" @endif>
    <legend class="field-label">{{ $label }}</legend>
    <div class="grid grid-cols-2 gap-3">
        @foreach ($options as $optionValue => $optionLabel)
            <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-md border border-input-border bg-surface px-4 py-3 text-base font-medium transition-colors hover:bg-surface-muted has-checked:border-primary has-checked:bg-primary-soft has-checked:text-primary has-focus-visible:ring-2 has-focus-visible:ring-ring">
                <input type="radio" name="{{ $name }}" value="{{ $optionValue }}" class="size-4 accent-primary"
                    @checked((string) $current === (string) $optionValue) {{ $attributes }}>
                {{ $optionLabel }}
            </label>
        @endforeach
    </div>
    @if ($error)
        <p id="{{ $name }}-error" class="field-error"><x-icon name="octagon-alert" size="16" />{{ $error }}</p>
    @endif
</fieldset>
