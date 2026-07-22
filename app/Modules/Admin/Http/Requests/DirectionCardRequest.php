<?php

namespace App\Modules\Admin\Http\Requests;

use App\Rules\ImageAspect;

class DirectionCardRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('direction_card');
        $imageRequired = $this->isMethod('post') || blank($item?->image_path);

        return [
            'image' => [...$this->imageRules($imageRequired, 3072), ImageAspect::ratio(1, 1, 'The card image must be square (1:1). Any pixel dimensions are accepted.')],
            'number' => ['required', 'string', 'max:10', 'regex:/^[0-9A-Za-z-]+$/'],
            'title' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:700'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['image' => 'card image', 'number' => 'card number'];
    }
}
