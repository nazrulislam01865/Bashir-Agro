<?php

namespace App\Modules\Admin\Http\Requests;

class HeroSlideRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('hero_slide');
        $imageRequired = $this->isMethod('post') || blank($item?->image_path);

        return [
            'image' => [...$this->imageRules($imageRequired), 'dimensions:min_width=1200,min_height=600,max_width=6000,max_height=4000'],
            'image_alt' => ['required', 'string', 'max:160'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['image' => 'background image', 'image_alt' => 'image alt text'];
    }
}
