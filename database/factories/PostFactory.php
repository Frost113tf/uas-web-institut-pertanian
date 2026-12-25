<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => 'Panen Raya',
            'excerpt' => 'Ringkasan berita.',
            'body' => 'Isi berita.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ];
    }
}
