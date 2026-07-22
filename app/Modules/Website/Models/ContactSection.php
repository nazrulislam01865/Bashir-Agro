<?php

namespace App\Modules\Website\Models;

use App\Support\GoogleMapsEmbed;
use App\Support\HandlesImages;
use InvalidArgumentException;
use Illuminate\Database\Eloquent\Model;

class ContactSection extends Model
{
    protected $fillable = [
        'eyebrow', 'title', 'description', 'address', 'phone_primary', 'phone_secondary', 'email',
        'business_hours', 'address_icon_path', 'phone_icon_path', 'email_icon_path', 'hours_icon_path',
        'map_embed_url', 'note',
    ];

    protected $appends = ['address_icon_url', 'phone_icon_url', 'email_icon_url', 'hours_icon_url', 'map_display_url'];

    public function getAddressIconUrlAttribute(): ?string { return HandlesImages::url($this->address_icon_path); }
    public function getPhoneIconUrlAttribute(): ?string { return HandlesImages::url($this->phone_icon_path); }
    public function getEmailIconUrlAttribute(): ?string { return HandlesImages::url($this->email_icon_path); }
    public function getHoursIconUrlAttribute(): ?string { return HandlesImages::url($this->hours_icon_path); }

    public function getMapDisplayUrlAttribute(): string
    {
        $storedUrl = trim((string) $this->map_embed_url);
        $host = strtolower((string) parse_url($storedUrl, PHP_URL_HOST));
        $path = strtolower((string) parse_url($storedUrl, PHP_URL_PATH));
        $isShortLink = $host === 'maps.app.goo.gl'
            || ($host === 'goo.gl' && str_starts_with($path, '/maps'));

        if ($storedUrl !== '' && ! $isShortLink) {
            try {
                return GoogleMapsEmbed::normalize($storedUrl);
            } catch (InvalidArgumentException) {
                // Fall back to the saved address below.
            }
        }

        return 'https://www.google.com/maps?q='.rawurlencode((string) $this->address).'&output=embed';
    }
}
