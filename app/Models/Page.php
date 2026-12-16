<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'content',
        'is_published',
        'show_in_sitemap',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'show_in_sitemap' => 'boolean',
        ];
    }

    public function getUrlAttribute(): string
    {
        return url('/'.$this->slug);
    }
}
