<?php

namespace Modules\Home\Services;

use App\Modules\Home\Models\Page;

class PageService
{
    public function getPageBySlug(string $slug)
    {
        if (empty($slug)) {
            throw new \Exception('Page not found');
        }

        $page = Page::where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$page) {
            throw new \Exception('Page not found');
        }

        return $page;
    }
}
