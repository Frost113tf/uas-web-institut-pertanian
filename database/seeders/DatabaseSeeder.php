<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->createUser('Rudi Hartono', UserRole::Admin);
        $editor = $this->createUser('Humas Institut Pertanian Meratus', UserRole::Editor);

        foreach ($this->data('settings') as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }

        foreach ($this->data('study_programs') as $row) {
            StudyProgram::create($row);
        }

        foreach ($this->data('facilities') as $row) {
            Facility::create($this->withImage($row, 'facilities'));
        }

        // Daftar menampilkan yang terakhir ditambah dulu, jadi data pertama disimpan paling akhir.
        foreach (array_reverse($this->data('posts')) as $row) {
            Post::create([...$this->withImage($row, 'posts'), 'user_id' => $editor->id]);
        }

        foreach (array_reverse($this->data('announcements')) as $row) {
            Announcement::create([...$row, 'user_id' => $editor->id]);
        }

        foreach (array_reverse($this->data('commodities')) as $row) {
            $studyProgram = StudyProgram::firstWhere('name', $row['study_program']);

            Commodity::create([
                ...Arr::except($this->withImage($row, 'commodities'), 'study_program'),
                'study_program_id' => $studyProgram->id,
            ]);
        }
    }

    private function createUser(string $name, UserRole $role): User
    {
        $account = config("seed.{$role->value}");

        if (blank($account['email']) || blank($account['password'])) {
            throw new RuntimeException("Isi email dan password akun awal {$role->value} (SEED_*) di .env sebelum menjalankan seeder.");
        }

        return User::create([...$account, 'name' => $name, 'role' => $role]);
    }

    private function data(string $file): array
    {
        return require database_path("data/{$file}.php");
    }

    /** Mengunggah foto contoh ke disk penyimpanan, lalu mengganti kunci image menjadi image_path. */
    private function withImage(array $row, string $folder): array
    {
        $file = database_path('data/images/'.($row['image'] ?? ''));
        $row['image_path'] = is_file($file) ? Storage::putFile($folder, new File($file)) : null;

        return Arr::except($row, 'image');
    }
}
