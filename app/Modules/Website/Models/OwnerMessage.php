<?php

namespace App\Modules\Website\Models;

use App\Support\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class OwnerMessage extends Model
{
    use HasImageUrl;

    protected $fillable = ['eyebrow', 'title', 'quote', 'description', 'owner_name', 'owner_designation', 'image_path', 'image_alt'];
    protected $appends = ['image_url'];
}
