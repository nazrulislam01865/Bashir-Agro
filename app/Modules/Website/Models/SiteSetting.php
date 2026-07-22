<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'label', 'group_name', 'value', 'input_type', 'sort_order'];

    public static function values(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }
}
