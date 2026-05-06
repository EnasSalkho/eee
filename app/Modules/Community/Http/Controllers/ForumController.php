<?php

namespace App\Modules\Community\Controllers\API;

use App\Http\Controllers\Controller;
use App\Modules\Community\Models\Forum;
use Illuminate\Http\JsonResponse;

class ForumController extends Controller
{
    public function index(): JsonResponse
    {
        $forums = Forum::select('id', 'name', 'description')->get();
        
        return response()->json([
            'success' => true,
            'data' => $forums
        ]);
    }
}