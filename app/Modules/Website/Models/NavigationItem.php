<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class NavigationItem extends Model
{
    protected $fillable = ['label', 'section_key', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public static function sectionOptions(): array
    {
        return [
            'about' => 'About story',
            'focus' => 'Focus areas',
            'mission' => 'Mission, vision and values',
            'message' => "Owner's message",
            'gallery' => 'Gallery',
            'contact' => 'Contact',
        ];
    }

    public function getSectionNameAttribute(): string
    {
        return self::sectionOptions()[$this->section_key] ?? ucfirst($this->section_key);
    }

    public function getUrlAttribute(): string
    {
        return '#'.$this->section_key;
    }
}
