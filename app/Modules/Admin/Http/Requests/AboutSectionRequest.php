<?php

namespace App\Modules\Admin\Http\Requests;

use App\Modules\Website\Models\AboutSection;

class AboutSectionRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'eyebrow' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:160'],
            'description_primary' => ['required', 'string', 'max:1200'],
            'description_secondary' => ['nullable', 'string', 'max:1200'],
            'image' => [...$this->imageRules(! AboutSection::query()->whereNotNull('image_path')->exists()), 'dimensions:min_width=700,min_height=450,max_width=6000,max_height=5000'],
            'image_alt' => ['required', 'string', 'max:160'],
            'badge_title' => ['required', 'string', 'max:80'],
            'badge_text' => ['required', 'string', 'max:240'],
            'points' => ['required', 'array', 'min:1', 'max:8'],
            'points.*.id' => ['nullable', 'integer', 'exists:about_points,id'],
            'points.*.text' => ['required', 'string', 'max:240'],
            'points.*.is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'description_primary' => 'first paragraph',
            'description_secondary' => 'second paragraph',
            'image_alt' => 'image alt text',
            'badge_title' => 'image badge title',
            'badge_text' => 'image badge text',
            'points.*.text' => 'key point text',
        ];
    }
}
