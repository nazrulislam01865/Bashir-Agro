<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Website\Models\FocusArea;
use App\Modules\Website\Models\GalleryItem;
use App\Modules\Website\Models\HeroSlide;
use App\Modules\Website\Models\NavigationItem;
use App\Modules\Website\Models\Statistic;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard.index', [
            'counts' => [
                'Hero slides' => HeroSlide::count(),
                'Statistics' => Statistic::count(),
                'Focus areas' => FocusArea::count(),
                'Gallery images' => GalleryItem::count(),
            ],
            'navigationCount' => NavigationItem::count(),
        ]);
    }
}
