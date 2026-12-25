@extends('layouts.public')

@section('title', 'Profil')

@section('content')
    <div class="wadah py-10">
        <x-page-header title="Profil institut">Sambutan rektor, visi, dan misi {{ config('app.name') }}.</x-page-header>

        <section class="kartu grid gap-6 p-5 md:grid-cols-[2fr_3fr] md:gap-8 md:p-8">
            <div>
                <x-photo :src="is_file(public_path('images/rektor.jpg')) ? asset('images/rektor.jpg') : null"
                         :alt="'Foto '.$settings['rector_name']" class="aspect-4/3 rounded-sm" />
                <p class="mt-3 font-semibold">{{ $settings['rector_name'] }}</p>
                <p class="text-tanah">Rektor {{ config('app.name') }}</p>
            </div>
            <div>
                <h2 class="text-2xl md:text-3xl">{{ $settings['welcome_title'] }}</h2>
                <x-paragraphs :text="$settings['welcome_body']" class="mt-4 text-lg" />
            </div>
        </section>

        <div class="mt-8 grid items-start gap-8 md:grid-cols-[2fr_3fr]">
            <section class="kartu p-5 md:p-8">
                <h2 class="text-2xl">Visi</h2>
                <p class="mt-3 text-lg">{{ $settings['vision'] }}</p>
            </section>
            <section class="kartu p-5 md:p-8">
                <h2 class="text-2xl">Misi</h2>
                <ol class="mt-3 list-decimal space-y-3 pl-5">
                    @foreach (preg_split('/\R+/', trim($settings['mission'])) as $mission)
                        <li>{{ $mission }}</li>
                    @endforeach
                </ol>
            </section>
        </div>
    </div>
@endsection
