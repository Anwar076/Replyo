<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    public const SENTIMENT_POSITIVE = 'positive';
    public const SENTIMENT_NEUTRAL = 'neutral';
    public const SENTIMENT_NEGATIVE = 'negative';

    public const STATUS_NEW = 'new';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_POSTED = 'posted';

    protected $fillable = [
        'company_id',
        'external_id',
        'platform',
        'reviewer_name',
        'review_text',
        'rating',
        'sentiment',
        'confidence_score',
        'status',
        'ai_reply',
        'posted_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'confidence_score' => 'integer',
            'posted_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function qualifiesForAutoPosting(): bool
    {
        return $this->sentiment === self::SENTIMENT_POSITIVE
            && $this->confidence_score >= 80
            && (bool) $this->company?->auto_reply_enabled;
    }

    public function getIsAutoPostedAttribute(): bool
    {
        return $this->status === self::STATUS_POSTED
            && $this->posted_at !== null
            && $this->qualifiesForAutoPosting();
    }

    protected function sentimentBadgeClass(): Attribute
    {
        return Attribute::make(
            get: fn (): string => match ($this->sentiment) {
                self::SENTIMENT_POSITIVE => 'bg-success',
                self::SENTIMENT_NEGATIVE => 'bg-danger',
                default => 'bg-warning text-dark',
            },
        );
    }

    protected function statusBadgeClass(): Attribute
    {
        return Attribute::make(
            get: fn (): string => match ($this->status) {
                self::STATUS_POSTED => 'bg-success',
                self::STATUS_PENDING => 'bg-warning text-dark',
                self::STATUS_APPROVED => 'bg-primary',
                default => 'bg-secondary',
            },
        );
    }
}
