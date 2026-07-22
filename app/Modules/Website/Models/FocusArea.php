<?php

namespace App\Modules\Website\Models;

use App\Support\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class FocusArea extends Model
{
    use HasImageUrl;

    protected $fillable = ['title', 'description', 'tagline', 'image_path', 'image_alt', 'sort_order', 'is_active'];
    protected $appends = ['image_url'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
}
