<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_ARRIVED = 'arrived';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_NO_SHOW = 'no_show';

    public const ACTIVE_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_ARRIVED,
    ];

    protected $fillable = [
        'reference',
        'user_id',
        'cafe_table_id',
        'booking_date',
        'starts_at',
        'ends_at',
        'guests',
        'status',
        'notes',
        'client_token',
        'cancelled_at',
        'cancelled_reason',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'guests' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cafeTable(): BelongsTo
    {
        return $this->belongsTo(CafeTable::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereIn('status', self::ACTIVE_STATUSES);
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('ends_at', '>=', now(config('cafe.timezone')));
    }

    public function scopeOverlapping(Builder $query, string $startsAt, string $endsAt): void
    {
        $query->where('starts_at', '<', $endsAt)->where('ends_at', '>', $startsAt);
    }

    public function isCancellable(): bool
    {
        if (! in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true)) {
            return false;
        }

        $windowHours = (int) config('cafe.booking.cancellation_window_hours');

        return $this->starts_at->copy()->subHours($windowHours)->isFuture();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_CONFIRMED => 'Confirmed',
            self::STATUS_ARRIVED => 'Arrived',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_NO_SHOW => 'No-show',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function statusVariant(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED, self::STATUS_ARRIVED => 'success',
            self::STATUS_PENDING => 'warning',
            self::STATUS_CANCELLED, self::STATUS_NO_SHOW => 'danger',
            default => 'neutral',
        };
    }

    public static function generateReference(): string
    {
        do {
            $reference = 'HB-'.now(config('cafe.timezone'))->format('ymd').'-'.Str::upper(Str::random(4));
        } while (self::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
