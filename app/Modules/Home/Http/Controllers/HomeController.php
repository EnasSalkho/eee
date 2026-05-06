<?php

namespace Modules\Home\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Home\Http\Resources\GuideResource;
use App\Modules\Home\Http\Resources\PageResource;
use App\Modules\Home\Http\Resources\PostResource;
use App\Modules\Home\Http\Resources\ProjectResource;
use App\Modules\Home\Http\Resources\SliderResource;
use App\Modules\Home\Http\Resources\TickerResource;
use Modules\Home\Services\GuideService;
use Modules\Home\Services\PageService;
use Modules\Home\Services\PostService;
use Modules\Home\Services\ProjectService;
use Modules\Home\Services\SliderService;
use Modules\Home\Services\TickerService;

class HomeController extends Controller
{
    public function __construct(
        protected SliderService $sliderService,
        protected TickerService $tickerService,
        protected ProjectService $projectService,
        protected PostService $postService,
        protected GuideService $guideService,
        protected PageService $pageService,
    ) {
    }

    public function index()
    {
        try {
            $sliders = $this->sliderService->getSliders();
            $tickers = $this->tickerService->getTickers();
            $projects = $this->projectService->getApprovedProjects(4);
            $posts = $this->postService->getLatestPosts(3);
            $guides = $this->guideService->getLatestGuides(3);

            try {
                $homePage = $this->pageService->getPageBySlug('home');
            } catch (\Exception $e) {
                $homePage = null;
            }
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve home page data: ' . $e->getMessage(), 500);
        }

        return $this->successResponse([
            'sliders' => SliderResource::collection($sliders),
            'tickers' => TickerResource::collection($tickers),
            'featured_projects' => ProjectResource::collection($projects),
            'latest_posts' => PostResource::collection($posts),
            'latest_guides' => GuideResource::collection($guides),
            'home_page' => $homePage ? new PageResource($homePage) : null,
        ], 'Home page data retrieved successfully');
    }
}
