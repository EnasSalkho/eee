<?php

namespace Modules\Home\Http\Controllers;

use App\Modules\Home\Http\Resources\TickerResource;
use Illuminate\Routing\Controller;
use Modules\Home\Services\TickerService;

class TickerController extends Controller
{
    protected TickerService $tickerService;

    public function __construct(TickerService $tickerService)
    {
        $this->tickerService = $tickerService;
    }

    public function index()
    {
        try {
            $tickers = $this->tickerService->getTicker();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve tickers: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'data' => TickerResource::collection($tickers),
            'message' => 'Tickers retrieved successfully',
        ]);
    }
}
