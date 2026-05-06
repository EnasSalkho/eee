<?php

namespace Modules\Home\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Home\Http\Resources\PageResource;
use Modules\Home\Services\PageService;

class PageController extends Controller
{
    protected PageService $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    public function show(string $slug)
    {
        try {
            $page = $this->pageService->getPageBySlug($slug);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 404);
        }

        return $this->successResponse(
            new PageResource($page),
            'Page retrieved successfully'
        );
    }
}
