<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitemapEntry extends Model
{
    protected $fillable = [
        'path',
        'label',
        'priority',
        'changefreq',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'float',
            'is_enabled' => 'boolean',
        ];
    }

    public static function changeFrequencies(): array
    {
        return ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'];
    }
}
