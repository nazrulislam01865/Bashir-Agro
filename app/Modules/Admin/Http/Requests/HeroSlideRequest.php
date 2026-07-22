<?php

namespace App\Modules\Admin\Http\Requests;

use App\Rules\ImageAspect;

class HeroSlideRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('hero_slide');
        $imageRequired = $this->isMethod('post') || blank($item?->image_path);

        return [
            'image' => [...$this->imageRules($imageRequired), ImageAspect::ratio(16, 9, 'The background image must have a 16:9 aspect ratio. Any pixel dimensions are accepted.')],
            'image_alt' => ['required', 'string', 'max:160'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['image' => 'background image', 'image_alt' => 'image alt text'];
    }
}
