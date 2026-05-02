<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Resources\PostResource;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    // Task 1.1: Bulk Creation
    public function bulkStore(Request $request) {
        $validator = Validator::make($request->all(), [
            'posts' => 'required|array',
            'posts.*.title' => 'required',
            'posts.*.body' => 'required',
            'posts.*.user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        Post::insert($request->posts); // একবারে সব পোস্ট সেভ হবে
        return response()->json(['message' => 'Bulk posts created!'], 201);
    }

    // Task 1.2: Fetch Latest 10 with Optimization
    public function getLatestPosts() {
        $posts = Post::with('user') // Eager Loading (No N+1 problem)
                     ->withCount('comments') // কমেন্ট সংখ্যা গুনে নেবে
                     ->latest()
                     ->limit(10)
                     ->get();

        return PostResource::collection($posts);
    }
}
