<?php

namespace App\Modules\Community\Controllers\API;

use App\Http\Controllers\Controller;
use App\Modules\Community\Models\Forum;
use App\Modules\Community\Models\ForumPost;
use App\Modules\Community\Requests\StoreForumPostRequest;
use Illuminate\Http\JsonResponse;

class ForumPostController extends Controller
{
    public function index(Forum $forum): JsonResponse
    {
        $posts = $forum->posts()
            ->with('user:id,name,profile_image')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }

    public function store(StoreForumPostRequest $request, Forum $forum): JsonResponse
    {
        $post = $forum->posts()->create([
            'user_id' => auth()->id(), 
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم نشر الموضوع بنجاح',
            'data' => $post->load('user:id,name')
        ], 201);
    }
}