<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\SiteSettingsRequest;
use App\Modules\Website\Models\SiteSetting;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiteSettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'groups' => SiteSetting::query()
                ->where('input_type', '!=', 'image')
                ->where('key', '!=', 'logo_icon')
                ->whereNotIn('key', [
                    'footer_note',
                    'hero_primary_button',
                    'hero_secondary_button',
                    'focus_eyebrow',
                    'focus_title',
                    'focus_description',
                    'direction_eyebrow',
                    'direction_title',
                    'gallery_eyebrow',
                    'gallery_title',
                    'gallery_description',
                ])
                ->orderBy('sort_order')
                ->get()
                ->groupBy('group_name'),
            'logoUrl' => HandlesImages::url(
                SiteSetting::query()->where('key', 'logo_path')->value('value')
            ),
            'faviconUrl' => HandlesImages::url(
                SiteSetting::query()->where('key', 'favicon_path')->value('value')
            ),
        ]);
    }

    public function update(SiteSettingsRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            foreach ($request->validated('settings') as $key => $value) {
                SiteSetting::query()->where('key', $key)->update(['value' => $value]);
            }

            if ($request->hasFile('logo')) {
                $logoSetting = SiteSetting::query()->firstOrCreate(
                    ['key' => 'logo_path'],
                    [
                        'label' => 'Website logo',
                        'group_name' => 'General',
                        'input_type' => 'image',
                        'sort_order' => 2,
                    ]
                );

                $logoSetting->update([
                    'value' => HandlesImages::store(
                        $request->file('logo'),
                        'branding/logos',
                        $logoSetting->value
                    ),
                ]);
            }

            if ($request->hasFile('favicon')) {
                $faviconSetting = SiteSetting::query()->firstOrCreate(
                    ['key' => 'favicon_path'],
                    [
                        'label' => 'Browser favicon',
                        'group_name' => 'General',
                        'input_type' => 'image',
                        'sort_order' => 3,
                    ]
                );

                $faviconSetting->update([
                    'value' => HandlesImages::store(
                        $request->file('favicon'),
                        'branding/favicons',
                        $faviconSetting->value
                    ),
                ]);
            }
        });

        return back()->with('success', 'Branding and site settings updated successfully.');
    }
}
