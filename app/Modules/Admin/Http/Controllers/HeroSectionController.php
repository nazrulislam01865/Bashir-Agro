<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\HeroSectionRequest;
use App\Modules\Website\Models\HeroSection;
use App\Modules\Website\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class HeroSectionController extends Controller
{
    public function update(HeroSectionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            HeroSection::query()->firstOrNew()->fill($request->safe()->only([
                'eyebrow',
                'title',
                'description',
            ]))->save();

            $buttonSettings = [
                'hero_primary_button' => ['Primary button label', 10],
                'hero_secondary_button' => ['Secondary button label', 11],
            ];

            foreach ($request->safe()->only(array_keys($buttonSettings)) as $key => $value) {
                [$label, $sortOrder] = $buttonSettings[$key];

                SiteSetting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'label' => $label,
                        'group_name' => 'Hero',
                        'value' => $value,
                        'input_type' => 'text',
                        'sort_order' => $sortOrder,
                    ]
                );
            }
        });

        return back()->with('success', 'Hero content updated.');
    }
}
