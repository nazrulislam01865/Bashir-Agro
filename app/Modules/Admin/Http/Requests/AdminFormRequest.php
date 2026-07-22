<?php

namespace App\Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class AdminFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge($this->trimStrings($this->input()));
    }

    private function trimStrings(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->trimStrings($value);
            } elseif (is_string($value)) {
                $data[$key] = trim($value);
            }
        }

        return $data;
    }

    protected function imageRules(bool $required = false, int $maxKilobytes = 5120): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'image',
            'mimes:jpg,jpeg,png,webp',
            "max:{$maxKilobytes}",
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'The :attribute field is required.',
            'string' => 'The :attribute must be valid text.',
            'max.string' => 'The :attribute may not be greater than :max characters.',
            'max.file' => 'The :attribute may not be larger than :max KB.',
            'max.numeric' => 'The :attribute may not be greater than :max.',
            'max.array' => 'The :attribute may not contain more than :max items.',
            'email' => 'Enter a valid email address.',
            'url' => 'Enter a valid URL including https://.',
            'integer' => 'The :attribute must be a whole number.',
            'min.numeric' => 'The :attribute must be at least :min.',
            'min.array' => 'The :attribute must contain at least :min item.',
            'file' => 'The :attribute must be a valid uploaded file.',
            'mimes' => 'The :attribute must be a JPG, JPEG, PNG or WebP image.',
            'image' => 'The :attribute must be a valid image.',
            'dimensions' => 'The :attribute dimensions are not suitable for this section.',
            'unique' => 'That :attribute is already in use.',
            'in' => 'Select a valid :attribute.',
            'regex' => 'Enter a valid :attribute.',
        ];
    }
}
