<?php

namespace Modules\Home\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Home\Http\Resources\PostResource;
use Illuminate\Http\Request;
use Modules\Home\Services\PostService;

class PostController extends Controller
{
    protected PostService $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'sort']);

        try {
            $posts = $this->postService->getPosts($filters);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve posts: ' . $e->getMessage(), 500);
        }

        return $this->successResponse(PostResource::collection($posts), 'Posts retrieved successfully');
    }

    public function show(string $slug)
    {
        try {
            $post = $this->postService->getPostBySlug($slug);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 404);
        }

        return $this->successResponse(new PostResource($post), 'Post retrieved successfully');
    }
}
