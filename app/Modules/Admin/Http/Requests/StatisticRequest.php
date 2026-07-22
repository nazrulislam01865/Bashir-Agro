<?php

namespace App\Modules\Admin\Http\Requests;

use App\Rules\ImageAspect;

class StatisticRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('statistic');
        $imageRequired = $this->isMethod('post') || blank($item?->image_path);

        return [
            'image' => [...$this->imageRules($imageRequired, 3072), ImageAspect::ratio(1, 1, 'The statistic image must be square (1:1). Any pixel dimensions are accepted.')],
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
