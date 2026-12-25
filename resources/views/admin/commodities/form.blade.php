@extends('layouts.admin')

@section('title', $commodity->exists ? 'Ubah komoditas' : 'Tambah komoditas')

@section('content')
    <x-admin.form :model="$commodity" route="admin.komoditas">
        <div class="grid items-start gap-6 md:grid-cols-2">
            <x-form.input name="name" label="Nama" :value="$commodity->name" required maxlength="150" />
            <x-form.input name="latin_name" label="Nama latin" :value="$commodity->latin_name" maxlength="150" />
            <x-form.input name="variety" label="Varietas" :value="$commodity->variety" maxlength="100" />
            <x-form.select name="category" label="Kategori" :options="App\Enums\CommodityCategory::options()" :value="$commodity->category?->value" placeholder="Pilih kategori" required />
            <x-form.input name="garden_block" label="Blok kebun" :value="$commodity->garden_block" required maxlength="20" placeholder="Contoh: A-03" />
            <x-form.input name="area_m2" label="Luas tanam (m²)" type="number" step="0.01" :value="$commodity->area_m2" />
            <x-form.input name="planting_season" label="Musim tanam" :value="$commodity->planting_season" maxlength="100" placeholder="Contoh: Oktober sampai Maret" />
            <x-form.select name="growth_status" label="Status tanam" :options="App\Enums\GrowthStatus::options()" :value="$commodity->growth_status?->value" placeholder="Pilih status" required />
            <x-form.input name="planted_at" label="Tanggal tanam" type="date" :value="$commodity->planted_at?->toDateString()" />
            <x-form.input name="harvest_estimate_at" label="Perkiraan panen" type="date" :value="$commodity->harvest_estimate_at?->toDateString()" />
            <x-form.select name="study_program_id" label="Prodi pengelola" :options="$studyPrograms" :value="$commodity->study_program_id" placeholder="Tanpa prodi pengelola" />
        </div>
        <x-form.textarea name="description" label="Deskripsi" :value="$commodity->description" required rows="8" help="Pisahkan paragraf dengan satu baris kosong." />
        <x-form.image :url="$commodity->image_url" />
        <x-form.publish :checked="$commodity->is_published" />
    </x-admin.form>
@endsection
