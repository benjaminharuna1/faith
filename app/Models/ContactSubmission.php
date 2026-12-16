<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    protected $fillable = [
        'type',
        'name',
        'email',
        'phone',
        'organization',
        'subject',
        'message',
        'extra',
        'status',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'extra' => 'array',
        ];
    }

    public static function types(): array
    {
        return [
            'donation' => 'Donation',
            'volunteer' => 'Volunteer',
            'partnership' => 'Partner With Us',
            'sponsor' => 'Sponsor a Child',
            'enquiry' => 'General Enquiry',
        ];
    }

    public static function statuses(): array
    {
        return [
            'new' => 'New',
            'read' => 'Read',
            'replied' => 'Replied',
            'archived' => 'Archived',
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return static::types()[$this->type] ?? ucfirst($this->type);
    }

    public function getStatusLabelAttribute(): string
    {
        return static::statuses()[$this->status] ?? ucfirst($this->status);
    }
}
