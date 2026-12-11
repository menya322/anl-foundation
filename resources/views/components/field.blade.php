{{--
    Labelled form field with inline, on-brand validation errors.
    type: text | email | tel | number | textarea | select ($options = [value => label])
    Extra attributes go on the control (e.g. x-model, min, inputmode).
--}}
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'options' => [],
    'placeholder' => null,
    'hint' => null,
])

@php
    $id = 'f-'.str_replace(['[', ']', '.'], '-', $name);
    $error = $errors->first($name);
    $current = old($name, $value);
    $describedBy = trim(($hint ? "{$id}-hint " : '').($error ? "{$id}-error" : ''));
    $control = 'block w-full rounded-lg border bg-white px-4 py-3 text-ink placeholder:text-muted focus:outline-none focus:ring-2 '
        .($error ? 'border-brand-orange-dark focus:ring-brand-orange-dark/30' : 'border-line focus:border-brand-green focus:ring-brand-green/30');
@endphp

<div {{ $attributes->only('class')->class('space-y-1.5') }}>
    <label for="{{ $id }}" class="block text-sm font-semibold text-ink">
        {{ $label }}
        @unless ($required)<span class="font-normal text-muted">(optional)</span>@endunless
    </label>

    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="4" @required($required)
                  @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                  @if ($error) aria-invalid="true" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                  {{ $attributes->except('class')->class($control) }}>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @required($required)
                @if ($error) aria-invalid="true" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                {{ $attributes->except('class')->class($control) }}>
            @if ($placeholder)<option value="">{{ $placeholder }}</option>@endif
            @foreach ($options as $optValue => $optLabel)
                <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ $current }}" @required($required)
               @if ($placeholder) placeholder="{{ $placeholder }}" @endif
               @if ($error) aria-invalid="true" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               {{ $attributes->except('class')->class($control) }}>
    @endif

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-sm text-muted">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="flex items-start gap-1.5 text-sm font-medium text-brand-orange-dark">
            <x-heroicon-o-exclamation-circle class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
            {{ $error }}
        </p>
    @endif
</div>
