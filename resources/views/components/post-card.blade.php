@props(['post'])

<article class="kartu relative flex flex-col overflow-hidden hover:border-daun">
    <x-photo :src="$post->image_url" alt="" class="aspect-video" />
    <div class="p-4">
        <time datetime="{{ $post->published_at->toDateString() }}" class="text-sm font-semibold text-tanah">{{ $post->published_at->translatedFormat('j F Y') }}</time>
        <h3 class="mt-1 text-lg">
            <a href="{{ route('berita.show', $post->slug) }}" class="after:absolute after:inset-0">{{ $post->title }}</a>
        </h3>
        <p class="mt-2">{{ $post->excerpt }}</p>
    </div>
</article>
