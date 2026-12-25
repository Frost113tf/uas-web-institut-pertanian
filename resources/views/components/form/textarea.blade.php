@props(['name', 'label', 'value' => null, 'required' => false, 'help' => null, 'rows' => 6])

<x-form.field :$name :$label :$required :$help>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-salah" @enderror {{ $attributes->class('isian') }}>{{ old($name, $value) }}</textarea>
</x-form.field>
