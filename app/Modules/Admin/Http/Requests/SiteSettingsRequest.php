<?php

namespace App\Modules\Admin\Http\Requests;

use App\Modules\Website\Models\SiteSetting;

class SiteSettingsRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'logo' => [
                ...$this->imageRules(
                    blank(SiteSetting::query()->where('key', 'logo_path')->value('value')),
                    3072
                ),
                'dimensions:min_width=120,min_height=40,max_width=4000,max_height=2000',
            ],
            'favicon' => [
                'nullable',
                'file',
                'mimes:ico,png,jpg,jpeg,webp',
                'max:1024',
            ],
            'settings' => ['required', 'array'],
            'settings.brand_name' => ['required', 'string', 'max:80'],
            'settings.logo_alt' => ['required', 'string', 'max:120'],
            'settings.meta_title' => ['required', 'string', 'max:70'],
            'settings.meta_description' => ['required', 'string', 'max:160'],
            'settings.hero_primary_button' => ['required', 'string', 'max:40'],
            'settings.hero_secondary_button' => ['required', 'string', 'max:40'],
            'settings.focus_eyebrow' => ['required', 'string', 'max:80'],
            'settings.focus_title' => ['required', 'string', 'max:160'],
            'settings.focus_description' => ['required', 'string', 'max:800'],
            'settings.direction_eyebrow' => ['required', 'string', 'max:80'],
            'settings.direction_title' => ['required', 'string', 'max:160'],
            'settings.gallery_eyebrow' => ['required', 'string', 'max:80'],
            'settings.gallery_title' => ['required', 'string', 'max:160'],
            'settings.gallery_description' => ['required', 'string', 'max:800'],
            'settings.footer_summary' => ['required', 'string', 'max:500'],
            'settings.copyright_text' => ['required', 'string', 'max:160'],
            'settings.footer_note' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function attributes(): array
    {
        return [
            'logo' => 'website logo',
            'favicon' => 'browser favicon',
            'settings.brand_name' => 'brand name',
            'settings.logo_alt' => 'logo alt text',
            'settings.meta_title' => 'browser title',
            'settings.meta_description' => 'meta description',
        ];
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'favicon.mimes' => 'The browser favicon must be an ICO, PNG, JPG, JPEG or WebP file.',
            'favicon.max' => 'The browser favicon may not be larger than 1 MB.',
            'logo.dimensions' => 'Use a logo between 120 × 40 and 4000 × 2000 pixels.',
        ]);
    }
}
