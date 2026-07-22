<?php

namespace App\Modules\Admin\Http\Requests;

use App\Modules\Website\Models\OwnerMessage;

class OwnerMessageRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'eyebrow' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:180'],
            'quote' => ['required', 'string', 'max:1200'],
            'description' => ['required', 'string', 'max:1000'],
            'owner_name' => ['required', 'string', 'max:120'],
            'owner_designation' => ['required', 'string', 'max:160'],
            'image' => [...$this->imageRules(! OwnerMessage::query()->whereNotNull('image_path')->exists()), 'dimensions:min_width=600,min_height=700,max_width=5000,max_height=6000'],
            'image_alt' => ['required', 'string', 'max:160'],
        ];
    }

    public function attributes(): array
    {
        return ['owner_name' => 'owner name', 'owner_designation' => 'owner designation', 'image_alt' => 'image alt text'];
    }
}
