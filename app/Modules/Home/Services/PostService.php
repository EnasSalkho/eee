<?php

namespace Modules\Home\Services;

use App\Modules\Home\Models\Post ;


class PostService
{
    public function getPosts($filters = [])
    {
        $query = Post::where('is_active', true);
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('content', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['sort']) && $filters['sort'] === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        return $query->get();
    }

    public function getLatestPosts(int $limit = 3)
    {
        return Post::where('is_active', true)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getPostBySlug($slug)
    {
        if (!$slug) {
            throw new \Exception('Post not found');
        }

        $post = Post::where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$post) {
            throw new \Exception('Post not found');
        }

        return $post;
    }
}
