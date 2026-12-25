@extends('layouts.public')

@section('content')
    <section class="border-b border-garis bg-white">
        <div class="wadah grid items-center gap-8 py-8 md:grid-cols-2 md:py-14">
            <x-photo :src="is_file(public_path('images/hero.jpg')) ? asset('images/hero.jpg') : null"
                     alt="Tiga mahasiswa mengamati bibit tanaman di rumah pembibitan" class="aspect-3/2 rounded-md md:order-2" />
            <div>
                <h1 class="text-4xl leading-tight md:text-5xl">{{ $settings['hero_title'] }}</h1>
                <p class="mt-4 max-w-prose text-lg">{{ $settings['hero_text'] }}</p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('komoditas.index') }}" class="tombol tombol-utama">Lihat komoditas kebun</a>
                    <a href="{{ route('program-studi.index') }}" class="tombol tombol-garis">Lihat program studi</a>
                </div>
            </div>
        </div>
    </section>

    <div class="wadah space-y-14 py-12">
        <section>
            <x-section-heading title="Komoditas kebun percobaan" :href="route('komoditas.index')" link="Lihat semua komoditas" />
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($commodities as $commodity)
                    <x-commodity-card :commodity="$commodity" />
                @empty
                    <p>Belum ada komoditas yang diterbitkan.</p>
                @endforelse
            </div>
        </section>

        <section class="kartu grid gap-6 p-5 md:grid-cols-[2fr_3fr] md:p-8">
            <x-photo :src="is_file(public_path('images/rektor.jpg')) ? asset('images/rektor.jpg') : null"
                     :alt="'Foto '.$settings['rector_name']" class="aspect-4/3 rounded-sm" />
            <div>
                <h2 class="text-lg text-tanah">Sambutan rektor</h2>
                <blockquote class="mt-3 font-heading text-xl font-semibold leading-relaxed md:text-2xl">&ldquo;{{ $settings['welcome_quote'] }}&rdquo;</blockquote>
                <p class="mt-4 font-semibold">{{ $settings['rector_name'] }}</p>
                <p class="text-tanah">Rektor {{ config('app.name') }}</p>
                <a href="{{ route('profil') }}" class="tautan mt-4 inline-flex items-center gap-2 py-1">Baca sambutan lengkap <x-icon name="kanan" class="size-4" /></a>
            </div>
        </section>

        <div class="grid gap-x-8 gap-y-14 lg:grid-cols-[2fr_1fr]">
            <section>
                <x-section-heading title="Berita kampus" :href="route('berita.index')" link="Semua berita" />
                <div class="grid gap-5 md:grid-cols-3">
                    @forelse ($posts as $post)
                        <x-post-card :post="$post" />
                    @empty
                        <p>Belum ada berita.</p>
                    @endforelse
                </div>
            </section>

            <section>
                <x-section-heading title="Pengumuman" :href="route('pengumuman.index')" link="Lihat semua" />
                <ul class="kartu divide-y divide-garis">
                    @forelse ($announcements as $announcement)
                        <li class="p-4">
                            <time datetime="{{ $announcement->published_at->toDateString() }}" class="text-sm font-semibold text-tanah">{{ $announcement->published_at->translatedFormat('j F Y') }}</time>
                            <a href="{{ route('pengumuman.show', $announcement->slug) }}" class="mt-1 block font-semibold underline-offset-4 hover:text-daun hover:underline">{{ $announcement->title }}</a>
                        </li>
                    @empty
                        <li class="p-4">Belum ada pengumuman.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <section>
            <x-section-heading title="Program studi" :href="route('program-studi.index')" link="Lihat semua prodi" />
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($studyPrograms as $studyProgram)
                    <article class="kartu relative flex flex-col p-5 hover:border-daun">
                        <p class="text-sm font-semibold text-tanah">{{ $studyProgram->level }}</p>
                        <h3 class="mt-1 text-lg"><a href="{{ route('program-studi.show', $studyProgram->slug) }}" class="after:absolute after:inset-0">{{ $studyProgram->name }}</a></h3>
                        <p class="mt-auto pt-4">Akreditasi {{ $studyProgram->accreditation }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section>
            <x-section-heading title="Fasilitas" :href="route('fasilitas.index')" link="Lihat semua fasilitas" />
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($facilities as $facility)
                    <figure class="kartu overflow-hidden">
                        <x-photo :src="$facility->image_url" :alt="'Foto '.$facility->name" class="aspect-4/3" />
                        <figcaption class="p-4 font-heading text-lg font-bold">{{ $facility->name }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    </div>
@endsection
