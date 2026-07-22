<?php

namespace App\Modules\Admin\Http\Requests;

class DirectionCardRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('direction_card');
        $imageRequired = $this->isMethod('post') || blank($item?->image_path);

        return [
            'image' => [...$this->imageRules($imageRequired, 3072), 'dimensions:min_width=64,min_height=64,max_width=2400,max_height=2400'],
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
