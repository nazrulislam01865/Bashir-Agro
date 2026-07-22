<?php

namespace App\Modules\Website\Models;

use App\Support\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class DirectionCard extends Model
{
    use HasImageUrl;

    protected $fillable = ['image_path', 'number', 'title', 'description', 'sort_order', 'is_active'];
    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
