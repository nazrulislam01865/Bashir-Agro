<?php

namespace App\Modules\Admin\Http\Requests;

class StatisticRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('statistic');
        $imageRequired = $this->isMethod('post') || blank($item?->image_path);

        return [
            'image' => [...$this->imageRules($imageRequired, 3072), 'dimensions:min_width=64,min_height=64,max_width=2400,max_height=2400'],
            'value' => ['required', 'integer', 'min:0', 'max:999999999'],
            'suffix' => ['nullable', 'string', 'max:10'],
            'label' => ['required', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['image' => 'statistic image', 'value' => 'counter value'];
    }
}
