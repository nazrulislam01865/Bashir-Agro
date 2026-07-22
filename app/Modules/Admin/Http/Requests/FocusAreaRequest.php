<?php

namespace App\Modules\Admin\Http\Requests;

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
            'image' => [...$this->imageRules($imageRequired), 'dimensions:min_width=700,min_height=450,max_width=6000,max_height=5000'],
            'image_alt' => ['required', 'string', 'max:160'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['image_alt' => 'image alt text'];
    }
}
