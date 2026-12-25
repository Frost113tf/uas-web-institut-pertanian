@props(['name', 'label', 'options', 'value' => null, 'placeholder' => null, 'required' => false, 'help' => null])

<x-form.field :$name :$label :$required :$help>
    <select id="{{ $name }}" name="{{ $name }}" @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-salah" @enderror {{ $attributes->class('isian') }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</x-form.field>
