<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('public.posts.index', [
            'posts' => Post::published()->latest('published_at')->paginate(9)->withQueryString(),
        ]);
    }

    public function show(string $slug): View
    {
        return view('public.posts.show', [
            'post' => Post::published()->with('user')->where('slug', $slug)->firstOrFail(),
        ]);
    }
}
