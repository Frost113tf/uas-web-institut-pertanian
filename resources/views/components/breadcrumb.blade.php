@props(['parent', 'route', 'current'])

<nav aria-label="Remah roti" class="mb-6">
    <ol class="flex flex-wrap gap-x-2">
        <li><a class="tautan" href="{{ route('beranda') }}">Beranda</a><span aria-hidden="true" class="ml-2">/</span></li>
        <li><a class="tautan" href="{{ route($route) }}">{{ $parent }}</a><span aria-hidden="true" class="ml-2">/</span></li>
        <li aria-current="page">{{ $current }}</li>
    </ol>
</nav>
