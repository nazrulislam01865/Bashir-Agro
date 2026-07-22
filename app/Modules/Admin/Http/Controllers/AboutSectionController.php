<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\AboutSectionRequest;
use App\Modules\Website\Models\AboutPoint;
use App\Modules\Website\Models\AboutSection;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AboutSectionController extends Controller
{
    public function edit(): View
    {
        return view('admin.about.edit', [
            'item' => AboutSection::query()->firstOrNew(),
            'points' => AboutPoint::query()->orderBy('id')->get(),
        ]);
    }

    public function update(AboutSectionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $item = AboutSection::query()->firstOrNew();
            $data = $request->safe()->except(['image', 'points']);
            $data['image_path'] = HandlesImages::store($request->file('image'), 'about', $item->image_path);
            $item->fill($data)->save();

            $kept = [];
            foreach ($request->validated('points', []) as $index => $pointData) {
                $point = AboutPoint::query()->findOrNew($pointData['id'] ?? null);
                $point->fill([
                    'text' => $pointData['text'],
                    'sort_order' => $index + 1,
                    'is_active' => (bool) ($pointData['is_active'] ?? false),
                ])->save();
                $kept[] = $point->id;
            }

            AboutPoint::query()->when($kept, fn ($query) => $query->whereNotIn('id', $kept))->delete();
        });

        return back()->with('success', 'About section updated.');
    }
}
