<?php

namespace App\Modules\Admin\Http\Requests;

use App\Modules\Website\Models\ContactSection;

class ContactSectionRequest extends AdminFormRequest
{
    public function rules(): array
    {
        $contact = ContactSection::query()->first();
        $iconRules = fn (string $column): array => [
            ...$this->imageRules(blank($contact?->{$column}), 2048),
            'dimensions:min_width=48,min_height=48,max_width=1600,max_height=1600',
        ];

        return [
            'eyebrow' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:800'],
            'address' => ['required', 'string', 'max:255'],
            'phone_primary' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'phone_secondary' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'business_hours' => ['required', 'string', 'max:160'],
            'address_icon' => $iconRules('address_icon_path'),
            'phone_icon' => $iconRules('phone_icon_path'),
            'email_icon' => $iconRules('email_icon_path'),
            'hours_icon' => $iconRules('hours_icon_path'),
            'map_embed_url' => ['required', 'url', 'max:2000', 'regex:/^https:\/\//i'],
            'note' => ['nullable', 'string', 'max:700'],
        ];
    }

    public function attributes(): array
    {
        return [
            'phone_primary' => 'primary phone',
            'phone_secondary' => 'secondary phone',
            'business_hours' => 'business hours',
            'map_embed_url' => 'Google Maps embed URL',
            'address_icon' => 'address image',
            'phone_icon' => 'phone image',
            'email_icon' => 'email image',
            'hours_icon' => 'business hours image',
        ];
    }
}
