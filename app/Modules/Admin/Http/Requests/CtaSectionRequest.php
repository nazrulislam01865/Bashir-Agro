<?php

namespace App\Modules\Admin\Http\Requests;

class CtaSectionRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'eyebrow' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:700'],
            'button_label' => ['required', 'string', 'max:60'],
            'button_url' => ['required', 'string', 'max:500', 'regex:/^(https?:\/\/|tel:|mailto:|#)[^\s]+$/i'],
        ];
    }

    public function attributes(): array
    {
        return ['button_label' => 'button label', 'button_url' => 'button link'];
    }
}
