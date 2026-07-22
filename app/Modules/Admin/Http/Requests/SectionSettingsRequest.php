<?php

namespace App\Modules\Admin\Http\Requests;

class SectionSettingsRequest extends AdminFormRequest
{
    private const SECTION_RULES = [
        'focus' => [
            'focus_eyebrow' => ['required', 'string', 'max:80'],
            'focus_title' => ['required', 'string', 'max:160'],
            'focus_description' => ['required', 'string', 'max:800'],
        ],
        'direction' => [
            'direction_eyebrow' => ['required', 'string', 'max:80'],
            'direction_title' => ['required', 'string', 'max:160'],
        ],
        'gallery' => [
            'gallery_eyebrow' => ['required', 'string', 'max:80'],
            'gallery_title' => ['required', 'string', 'max:160'],
            'gallery_description' => ['required', 'string', 'max:800'],
        ],
    ];

    public function rules(): array
    {
        $section = (string) $this->route('section');

        abort_unless(array_key_exists($section, self::SECTION_RULES), 404);

        return self::SECTION_RULES[$section];
    }

    public function attributes(): array
    {
        return [
            'focus_eyebrow' => 'eyebrow text',
            'focus_title' => 'main heading',
            'focus_description' => 'description',
            'direction_eyebrow' => 'eyebrow text',
            'direction_title' => 'main heading',
            'gallery_eyebrow' => 'eyebrow text',
            'gallery_title' => 'main heading',
            'gallery_description' => 'description',
        ];
    }
}
