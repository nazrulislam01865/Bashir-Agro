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
        ];
    }
}
