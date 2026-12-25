@props(['url' => null])

<div x-data="{ preview: @js($url) }">
    <x-form.field name="image" label="Foto" :help="'JPG, PNG, atau WebP, maksimal 2 MB.'.($url ? ' Kosongkan jika tidak ingin mengganti foto.' : '')">
        <template x-if="preview">
            <img :src="preview" alt="Pratinjau foto" class="mb-3 aspect-4/3 w-48 rounded-sm border border-garis object-cover">
        </template>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="isian"
               @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : @js($url)"
               @error('image') aria-invalid="true" aria-describedby="image-salah" @enderror>
    </x-form.field>
</div>
