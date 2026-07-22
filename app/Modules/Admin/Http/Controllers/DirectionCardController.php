<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\DirectionCardRequest;
use App\Modules\Website\Models\DirectionCard;
use App\Modules\Website\Models\SiteSetting;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DirectionCardController extends Controller
{
    public function index(): View
    {
        return view('admin.direction-cards.index', [
            'items' => DirectionCard::query()->orderBy('id')->get(),
            'sectionSettings' => SiteSetting::query()
                ->whereIn('key', ['direction_eyebrow', 'direction_title'])
                ->pluck('value', 'key'),
        ]);
    }

    public function create(): View
    {
        return view('admin.direction-cards.form', ['item' => new DirectionCard()]);
    }

    public function store(DirectionCardRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'direction-cards');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) DirectionCard::query()->max('sort_order') + 1;
        DirectionCard::create($data);

        return redirect()->route('admin.direction-cards.index')->with('success', 'Direction card created.');
    }

    public function edit(DirectionCard $directionCard): View
    {
        return view('admin.direction-cards.form', ['item' => $directionCard]);
    }

    public function update(DirectionCardRequest $request, DirectionCard $directionCard): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'direction-cards', $directionCard->image_path);
        $data['is_active'] = $request->boolean('is_active');
        $directionCard->update($data);

        return redirect()->route('admin.direction-cards.index')->with('success', 'Direction card updated.');
    }

    public function destroy(DirectionCard $directionCard): RedirectResponse
    {
        HandlesImages::delete($directionCard->image_path);
        $directionCard->delete();

        return back()->with('success', 'Direction card deleted.');
    }
}
