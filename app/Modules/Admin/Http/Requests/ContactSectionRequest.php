<?php

namespace App\Modules\Admin\Http\Requests;

use App\Modules\Website\Models\ContactSection;
use App\Rules\ImageAspect;
use App\Support\GoogleMapsEmbed;
use Illuminate\Validation\Validator;
use InvalidArgumentException;

class ContactSectionRequest extends AdminFormRequest
{
    private ?string $mapUrlError = null;

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $mapUrl = $this->input('map_embed_url');

        if (! is_string($mapUrl) || $mapUrl === '') {
            return;
        }

        try {
            $this->merge(['map_embed_url' => GoogleMapsEmbed::normalize($mapUrl)]);
        } catch (InvalidArgumentException $exception) {
            $this->mapUrlError = $exception->getMessage();
        }
    }

    public function withValidator(Validator $validator): void
    {
        if ($this->mapUrlError === null) {
            return;
        }

        $validator->after(function (Validator $validator): void {
            $validator->errors()->add('map_embed_url', $this->mapUrlError);
        });
    }

    public function rules(): array
    {
        $contact = ContactSection::query()->first();
        $iconRules = fn (string $column): array => [
            ...$this->imageRules(blank($contact?->{$column}), 2048),
            ImageAspect::ratio(1, 1, 'The contact image must be square (1:1). Any pixel dimensions are accepted.'),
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
            'map_embed_url' => 'Google Maps link',
            'address_icon' => 'address image',
            'phone_icon' => 'phone image',
            'email_icon' => 'email image',
            'hours_icon' => 'business hours image',
        ];
    }
}
