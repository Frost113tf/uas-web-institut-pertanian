@props(['text'])

{{-- Isi disimpan sebagai teks biasa. Baris kosong memisahkan paragraf, dan tiap paragraf tetap di-escape. --}}
<div {{ $attributes->class('max-w-[70ch] space-y-4') }}>
    @foreach (preg_split('/\R\s*\R/', trim($text)) as $paragraph)
        <p>{{ $paragraph }}</p>
    @endforeach
</div>
