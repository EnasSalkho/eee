<?php

namespace Modules\Home\Services;

use App\Modules\Home\Models\Ticker;

class TickerService
{
    public function getTickers()
    {
        return Ticker::where('is_active', true)
            ->orderBy('order_index')
            ->get();
    }
}
