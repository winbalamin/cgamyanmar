<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::orderByDesc('published_at')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['category' => 'news', 'is_published' => true, 'published_at' => now()]),
        ]);
    }

    public function store(Request $request)
    {
        Post::create($this->validated($request));

        return redirect()->route('admin.posts.index')->with('status', 'Post created.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.posts.index')->with('status', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return back()->with('status', 'Post deleted.');
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title_my'     => ['required', 'string', 'max:255'],
            'title_en'     => ['nullable', 'string', 'max:255'],
            'slug'         => ['nullable', 'string', 'max:255', 'alpha_dash'],
            'excerpt_my'   => ['nullable', 'string', 'max:500'],
            'excerpt_en'   => ['nullable', 'string', 'max:500'],
            'body_my'      => ['nullable', 'string'],
            'body_en'      => ['nullable', 'string'],
            'category'     => ['required', 'in:news,announcement,achievement'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');

        if (blank($data['slug'] ?? null)) {
            $base = Str::slug($data['title_en'] ?: $data['title_my']);
            $base = $base !== '' ? $base : 'post';
            $slug = $base;
            $i = 1;
            while (Post::where('slug', $slug)->when($post, fn ($q) => $q->whereKeyNot($post->id))->exists()) {
                $slug = $base . '-' . ++$i;
            }
            $data['slug'] = $slug;
        }

        return $data;
    }
}
