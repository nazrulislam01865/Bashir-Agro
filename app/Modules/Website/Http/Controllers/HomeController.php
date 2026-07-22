<?php

namespace App\Modules\Website\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Website\Models\AboutPoint;
use App\Modules\Website\Models\AboutSection;
use App\Modules\Website\Models\ContactSection;
use App\Modules\Website\Models\CtaSection;
use App\Modules\Website\Models\DirectionCard;
use App\Modules\Website\Models\FocusArea;
use App\Modules\Website\Models\GalleryItem;
use App\Modules\Website\Models\HeroSection;
use App\Modules\Website\Models\HeroSlide;
use App\Modules\Website\Models\NavigationItem;
use App\Modules\Website\Models\OwnerMessage;
use App\Modules\Website\Models\SiteSetting;
use App\Modules\Website\Models\Statistic;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = SiteSetting::values();

        return view('frontend.home', [
            'settings' => $settings,
            'navigationItems' => NavigationItem::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'heroSection' => HeroSection::query()->first(),
            'heroSlides' => HeroSlide::query()->where('is_active', true)->orderBy('id')->get(),
            'statistics' => Statistic::query()->where('is_active', true)->orderBy('id')->get(),
            'about' => AboutSection::query()->first(),
            'aboutPoints' => AboutPoint::query()->where('is_active', true)->orderBy('id')->get(),
            'focusAreas' => FocusArea::query()->where('is_active', true)->orderBy('id')->get(),
            'directionCards' => DirectionCard::query()->where('is_active', true)->orderBy('id')->get(),
            'ownerMessage' => OwnerMessage::query()->first(),
            'galleryItems' => GalleryItem::query()->where('is_active', true)->orderBy('id')->get(),
            'contact' => ContactSection::query()->first(),
            'cta' => CtaSection::query()->first(),
        ]);
    }
}
