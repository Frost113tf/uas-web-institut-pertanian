<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::with('user')->latest('id')->paginate(10)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        Post::create([...$request->dataWithImage('posts'), 'user_id' => $request->user()->id]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->update($request->dataWithImage('posts'));

        return redirect()->route('admin.berita.index')->with('success', 'Berita disimpan.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita dihapus.');
    }
}
