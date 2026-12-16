<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'tag',
        'date_label',
        'published_at',
        'excerpt',
        'body',
        'cover_image',
        'stats',
        'pdf_url',
        'external_url',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'stats' => 'array',
            'published_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? media_url($this->cover_image) : null;
    }

    public function getUrlAttribute(): string
    {
        return url('/'.$this->slug);
    }

    public function getPdfUrlResolvedAttribute(): ?string
    {
        return $this->pdf_url ? media_url($this->pdf_url) : null;
    }
}
