@props(['name', 'label', 'value' => null, 'type' => 'text', 'required' => false, 'help' => null, 'wrapper' => ''])

<x-form.field :$name :$label :$required :$help :class="$wrapper">
    {{-- Password tidak pernah diisi ulang. --}}
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}"
           @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-salah" @enderror {{ $attributes->class('isian') }}>
</x-form.field>
