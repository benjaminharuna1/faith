<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'title',
        'category',
        'image',
        'alt',
        'featured',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        return media_url($this->image);
    }

    public function getCategoryLabelAttribute(): string
    {
        return ucfirst($this->category);
    }

    public static function categories(): array
    {
        return ['education' => 'Education', 'events' => 'Events', 'activities' => 'Activities'];
    }
}
