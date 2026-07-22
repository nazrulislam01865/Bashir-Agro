<?php

namespace App\Modules\Admin\Http\Requests;

use App\Modules\Website\Models\NavigationItem;
use Illuminate\Validation\Rule;

class NavigationItemRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $item = $this->route('navigation_item');

        return [
            'label' => ['required', 'string', 'max:50'],
            'section_key' => [
                'required',
                Rule::in(array_keys(NavigationItem::sectionOptions())),
                Rule::unique('navigation_items', 'section_key')->ignore($item?->id),
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['section_key' => 'website section'];
    }
}
