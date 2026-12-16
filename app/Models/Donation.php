<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'reference',
        'name',
        'email',
        'phone',
        'amount',
        'currency',
        'channel',
        'status',
        'purpose',
        'message',
        'paystack_reference',
        'paystack_transaction_id',
        'paid_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'metadata' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public static function statuses(): array
    {
        return [
            'pending' => 'Pending',
            'completed' => 'Completed',
            'failed' => 'Failed',
            'abandoned' => 'Abandoned',
        ];
    }

    public static function channels(): array
    {
        return [
            'paystack' => 'Paystack',
            'bank_transfer' => 'Bank Transfer',
        ];
    }

    public static function purposes(): array
    {
        return [
            'General Fund' => 'General Fund',
            'Child Sponsorship' => 'Child Sponsorship',
            'Education & Life Skills' => 'Education & Life Skills',
            'Family Resilience & Parenting' => 'Family Resilience & Parenting',
            'Safeguarding & Well-Being' => 'Safeguarding & Well-Being',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return static::statuses()[$this->status] ?? ucfirst($this->status);
    }

    public function getChannelLabelAttribute(): string
    {
        return static::channels()[$this->channel] ?? ucfirst($this->channel);
    }

    public function getUrlAttribute(): string
    {
        return route('donations.show', $this->reference);
    }

    public function getFormattedAmountAttribute(): string
    {
        return $this->currency.' '.number_format((float) $this->amount, 2);
    }
}
