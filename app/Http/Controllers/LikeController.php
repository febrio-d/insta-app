<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Post $post)
    {
        $user = $request->user();
        
        $existingLike = $post->likes()->where('user_id', $user->id)->first();

        if ($existingLike) {
            $existingLike->delete();
            return response()->json(['status' => 'unliked']);
        }

        $post->likes()->create([
            'user_id' => $user->id
        ]);

        return response()->json(['status' => 'liked'], 201);
    }
}
