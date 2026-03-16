<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        return Post::with(['user', 'comments.user', 'likes'])
            ->latest()
            ->paginate(10);
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required_without:image|string|nullable',
            'image' => 'required_without:content|image|mimes:jpeg,png,jpg,gif|max:2048|nullable'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post = $request->user()->posts()->create([
            'content' => $request->content,
            'image' => $imagePath,
        ]);

        return response()->json($post->load(['user', 'comments.user', 'likes']), 201);
    }

    public function show(Post $post)
    {
        return $post->load(['user', 'comments.user', 'likes']);
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        $request->validate([
            'content' => 'required|string',
        ]);

        $post->update([
            'content' => $request->content,
        ]);

        return response()->json($post);
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return response()->json(null, 204);
    }
}
