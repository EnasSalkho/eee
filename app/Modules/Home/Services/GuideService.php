<?php

namespace Modules\Home\Services;

use App\Modules\Home\Models\Guide;

class GuideService
{
    public function getGuidesByCategory(string $category)
    {
        $guides = Guide::where('category', $category)
            ->where('is_active', true)
            ->orderByDesc('published_at')
            ->get();

        if ($guides->isEmpty()) {
            throw new \Exception('No guides found for this category');
        }

        return $guides;
    }

    public function getLatestGuides(int $limit = 3)
    {
        return Guide::where('is_active', true)
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }
}
