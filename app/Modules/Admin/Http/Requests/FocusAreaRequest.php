<?php

namespace App\Modules\Admin\Http\Requests;

use App\Rules\ImageAspect;

class FocusAreaRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('focus_area');
        $imageRequired = $this->isMethod('post') || blank($item?->image_path);

        return [
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:700'],
            'tagline' => ['required', 'string', 'max:60'],
            'image' => [...$this->imageRules($imageRequired), ImageAspect::ratio(16, 9, 'The image must have a 16:9 aspect ratio. Any pixel dimensions are accepted.')],
            'image_alt' => ['required', 'string', 'max:160'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['image_alt' => 'image alt text'];
    }
}
