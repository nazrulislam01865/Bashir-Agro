<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\FocusAreaRequest;
use App\Modules\Website\Models\FocusArea;
use App\Modules\Website\Models\SiteSetting;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FocusAreaController extends Controller
{
    public function index(): View
    {
        return view('admin.focus-areas.index', [
            'items' => FocusArea::query()->orderBy('id')->get(),
            'sectionSettings' => SiteSetting::query()
                ->whereIn('key', ['focus_eyebrow', 'focus_title', 'focus_description'])
                ->pluck('value', 'key'),
        ]);
    }

    public function create(): View
    {
        return view('admin.focus-areas.form', ['item' => new FocusArea()]);
    }

    public function store(FocusAreaRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'focus-areas');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) FocusArea::query()->max('sort_order') + 1;
        FocusArea::create($data);

        return redirect()->route('admin.focus-areas.index')->with('success', 'Focus area created.');
    }

    public function edit(FocusArea $focusArea): View
    {
        return view('admin.focus-areas.form', ['item' => $focusArea]);
    }

    public function update(FocusAreaRequest $request, FocusArea $focusArea): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'focus-areas', $focusArea->image_path);
        $data['is_active'] = $request->boolean('is_active');
        $focusArea->update($data);

        return redirect()->route('admin.focus-areas.index')->with('success', 'Focus area updated.');
    }

    public function destroy(FocusArea $focusArea): RedirectResponse
    {
        HandlesImages::delete($focusArea->image_path);
        $focusArea->delete();

        return back()->with('success', 'Focus area deleted.');
    }
}
