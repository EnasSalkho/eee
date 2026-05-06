<?php
namespace App\Modules\Community\Controllers\API;

use App\Http\Controllers\Controller;
use App\Modules\Community\Models\ForumPost;
use App\Modules\Community\Requests\StoreForumCommentRequest;
use Illuminate\Http\JsonResponse;

class ForumCommentController extends Controller
{
    // جلب تفاصيل موضوع معين مع كل تعليقاته وبيانات أصحابها
    public function showPostWithComments(ForumPost $post): JsonResponse
    {
        $post->load(['user:id,name,profile_image', 'comments.user:id,name,profile_image']);

        return response()->json([
            'success' => true,
            'data' => $post
        ]);
    }

    // إضافة تعليق على موضوع معين
    public function store(StoreForumCommentRequest $request, ForumPost $post): JsonResponse
    {
        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة التعليق بنجاح',
            'data' => $comment->load('user:id,name')
        ], 201);
    }
}