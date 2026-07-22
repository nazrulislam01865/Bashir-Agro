<?php

namespace App\Modules\Admin\Http\Requests;

class HeroSectionRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'eyebrow' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:800'],
            'hero_primary_button' => ['required', 'string', 'max:40'],
            'hero_secondary_button' => ['required', 'string', 'max:40'],
        ];
    }
}
