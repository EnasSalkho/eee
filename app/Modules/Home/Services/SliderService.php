<?php

namespace Modules\Home\Services;

use App\Modules\Home\Models\Slider;

class SliderService
{
    public function getSliders()
    {
        return Slider::where('is_active', true)
            ->orderBy('order_index')
            ->get();
    }
}
