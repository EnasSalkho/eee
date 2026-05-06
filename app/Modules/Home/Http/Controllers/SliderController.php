<?php

namespace Modules\Home\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Home\Http\Resources\SliderResource;
use Modules\Home\Services\SliderService;

class SliderController extends Controller
{
    protected SliderService $sliderService;

    public function __construct(SliderService $sliderService)
    {
        $this->sliderService = $sliderService;
    }

    public function index()
    {
        try {
            $sliders = $this->sliderService->getSliders();
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve sliders: ' . $e->getMessage(), 500);
        }

        return $this->successResponse(
            SliderResource::collection($sliders),
            'Sliders retrieved successfully'
        );
    }
}
