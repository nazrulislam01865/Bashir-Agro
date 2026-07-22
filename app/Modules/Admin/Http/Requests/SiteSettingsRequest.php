<?php

namespace App\Modules\Admin\Http\Requests;

use App\Modules\Website\Models\SiteSetting;
use App\Rules\ImageAspect;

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
                ImageAspect::landscape('The website logo must be landscape (wider than it is tall). Any pixel dimensions are accepted.'),
            ],
            'favicon' => [
                'nullable',
                'file',
                'mimes:ico,png,jpg,jpeg,webp',
                'max:1024',
                ImageAspect::ratio(1, 1, 'The browser favicon must be square (1:1). Any pixel dimensions are accepted.'),
            ],
            'settings' => ['required', 'array'],
            'settings.brand_name' => ['required', 'string', 'max:80'],
            'settings.logo_alt' => ['required', 'string', 'max:120'],
            'settings.meta_title' => ['required', 'string', 'max:70'],
            'settings.meta_description' => ['required', 'string', 'max:160'],
            'settings.footer_summary' => ['required', 'string', 'max:500'],
            'settings.copyright_text' => ['required', 'string', 'max:160'],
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
        ]);
    }
}
