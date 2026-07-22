<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class CtaSection extends Model
{
    protected $fillable = ['eyebrow', 'title', 'description', 'button_label', 'button_url'];
}
