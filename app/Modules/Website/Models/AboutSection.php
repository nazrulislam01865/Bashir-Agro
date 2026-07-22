<?php

namespace App\Modules\Website\Models;

use App\Support\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    use HasImageUrl;

    protected $fillable = ['eyebrow', 'title', 'description_primary', 'description_secondary', 'image_path', 'image_alt', 'badge_title', 'badge_text'];
    protected $appends = ['image_url'];
}
