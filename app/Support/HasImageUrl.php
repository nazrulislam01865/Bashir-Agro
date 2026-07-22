<?php

namespace App\Support;

trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        return HandlesImages::url($this->image_path);
    }
}
