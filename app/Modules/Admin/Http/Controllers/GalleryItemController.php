<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\GalleryItemRequest;
use App\Modules\Website\Models\GalleryItem;
use App\Modules\Website\Models\SiteSetting;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryItemController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery.index', [
            'items' => GalleryItem::query()->orderBy('id')->get(),
            'sectionSettings' => SiteSetting::query()
                ->whereIn('key', ['gallery_eyebrow', 'gallery_title', 'gallery_description'])
                ->pluck('value', 'key'),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', ['item' => new GalleryItem()]);
    }

    public function store(GalleryItemRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'gallery');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) GalleryItem::query()->max('sort_order') + 1;
        GalleryItem::create($data);

        return redirect()->route('admin.gallery-items.index')->with('success', 'Gallery image created.');
    }

    public function edit(GalleryItem $galleryItem): View
    {
        return view('admin.gallery.form', ['item' => $galleryItem]);
    }

    public function update(GalleryItemRequest $request, GalleryItem $galleryItem): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'gallery', $galleryItem->image_path);
        $data['is_active'] = $request->boolean('is_active');
        $galleryItem->update($data);

        return redirect()->route('admin.gallery-items.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        HandlesImages::delete($galleryItem->image_path);
        $galleryItem->delete();

        return back()->with('success', 'Gallery image deleted.');
    }
}
