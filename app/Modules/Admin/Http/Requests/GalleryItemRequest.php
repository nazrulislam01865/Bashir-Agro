<?php

namespace App\Modules\Admin\Http\Requests;

use App\Rules\ImageAspect;

class GalleryItemRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('gallery_item');
        $imageRequired = $this->isMethod('post') || blank($item?->image_path);

        return [
            'image' => [...$this->imageRules($imageRequired), ImageAspect::ratio(3, 2, 'The gallery image must have a 3:2 aspect ratio. Any pixel dimensions are accepted.')],
            'image_alt' => ['required', 'string', 'max:160'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['image_alt' => 'image alt text'];
    }
}
