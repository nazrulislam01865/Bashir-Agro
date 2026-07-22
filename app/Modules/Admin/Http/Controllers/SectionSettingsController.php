<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\SectionSettingsRequest;
use App\Modules\Website\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class SectionSettingsController extends Controller
{
    private const LABELS = [
        'focus' => 'Focus Areas section heading',
        'direction' => 'Mission, Vision & Values section heading',
        'gallery' => 'Gallery section heading',
    ];

    private const SETTING_META = [
        'focus_eyebrow' => ['Focus eyebrow', 'Focus Areas', 'text', 20],
        'focus_title' => ['Focus heading', 'Focus Areas', 'text', 21],
        'focus_description' => ['Focus description', 'Focus Areas', 'textarea', 22],
        'direction_eyebrow' => ['Direction eyebrow', 'Mission Section', 'text', 30],
        'direction_title' => ['Direction heading', 'Mission Section', 'text', 31],
        'gallery_eyebrow' => ['Gallery eyebrow', 'Gallery', 'text', 40],
        'gallery_title' => ['Gallery heading', 'Gallery', 'text', 41],
        'gallery_description' => ['Gallery description', 'Gallery', 'textarea', 42],
    ];

    public function update(SectionSettingsRequest $request, string $section): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            foreach ($request->validated() as $key => $value) {
                [$label, $group, $type, $sortOrder] = self::SETTING_META[$key];

                SiteSetting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'label' => $label,
                        'group_name' => $group,
                        'value' => $value,
                        'input_type' => $type,
                        'sort_order' => $sortOrder,
                    ]
                );
            }
        });

        return back()->with('success', (self::LABELS[$section] ?? 'Section content').' updated successfully.');
    }
}
