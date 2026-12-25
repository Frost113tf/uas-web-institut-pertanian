<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('public.posts.index', [
            'posts' => SampleData::paginate(SampleData::posts(), 9),
        ]);
    }

    public function show(string $slug): View
    {
        $post = SampleData::posts()->firstWhere('slug', $slug) ?? abort(404);

        return view('public.posts.show', ['post' => $post]);
    }
}
