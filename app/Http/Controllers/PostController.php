<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('public.news.index', [
            'posts' => Post::published()->orderByDesc('published_at')->paginate(9),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published, 404);

        return view('public.news.show', [
            'post'   => $post,
            'recent' => Post::published()->whereKeyNot($post->id)->orderByDesc('published_at')->limit(4)->get(),
        ]);
    }
}
