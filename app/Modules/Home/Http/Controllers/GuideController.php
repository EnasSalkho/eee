<?php

namespace Modules\Home\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Home\Http\Resources\GuideResource;
use Modules\Home\Services\GuideService;

class GuideController extends Controller
{
    protected GuideService $guideService;

    public function __construct(GuideService $guideService)
    {
        $this->guideService = $guideService;
    }

    public function indexByCategory(string $category)
    {
        try {
            $guides = $this->guideService->getGuidesByCategory($category);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 404);
        }

        return $this->successResponse(
            GuideResource::collection($guides),
            'Guides retrieved successfully'
        );
    }
}
