<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\HeroSlideRequest;
use App\Modules\Website\Models\HeroSection;
use App\Modules\Website\Models\HeroSlide;
use App\Modules\Website\Models\SiteSetting;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        return view('admin.hero-slides.index', [
            'hero' => HeroSection::query()->firstOrNew(),
            'items' => HeroSlide::query()->orderBy('id')->get(),
            'sectionSettings' => SiteSetting::query()
                ->whereIn('key', ['hero_primary_button', 'hero_secondary_button'])
                ->pluck('value', 'key'),
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-slides.form', ['item' => new HeroSlide()]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'hero-slides');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) HeroSlide::query()->max('sort_order') + 1;
        HeroSlide::create($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide created.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.form', ['item' => $heroSlide]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'hero-slides', $heroSlide->image_path);
        $data['is_active'] = $request->boolean('is_active');
        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide updated.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        HandlesImages::delete($heroSlide->image_path);
        $heroSlide->delete();

        return back()->with('success', 'Hero slide deleted.');
    }
}
