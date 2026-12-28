<?php

namespace App\Models;

use App\Support\Catalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    public const USES_SESSION = ['confirmed', 'completed', 'no_show'];

    protected $guarded = ['id'];

    protected $casts = ['starts_at' => 'datetime', 'hold_expires_at' => 'datetime'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function note(): HasOne
    {
        return $this->hasOne(SessionNote::class);
    }

    /** Notes are private to the therapist giving the session. Admins can't open them. */
    public function notesOpenTo(User $user): bool
    {
        return ! $user->isAdmin() && $this->therapist_slug === $user->therapist_slug;
    }

    public function scopeVisibleTo(Builder $q, User $user): void
    {
        if (! $user->isAdmin()) {
            $q->where('therapist_slug', $user->therapist_slug);
        }
    }

    /** Dashboard lists. A session in progress stays under upcoming for an hour. */
    public function scopeInView(Builder $q, string $view): void
    {
        $since = now()->subHour();
        match ($view) {
            'nolink' => $q->where('status', 'confirmed')->where('starts_at', '>=', $since)->where('meeting_link', ''),
            'tomark' => $q->where('status', 'confirmed')->where('starts_at', '<', $since),
            'past' => $q->whereIn('status', self::USES_SESSION)->where('starts_at', '<', $since),
            'cancelled' => $q->where('status', 'cancelled'),
            default => $q->where('status', 'confirmed')->where('starts_at', '>=', $since),
        };
    }

    public function when(): string
    {
        return Catalog::when($this->starts_at);
    }

    public function therapistName(): string
    {
        return Catalog::name($this->therapist_slug);
    }

    public function label(): string
    {
        return ['confirmed' => 'Confirmed', 'completed' => 'Completed', 'no_show' => 'Missed', 'cancelled' => 'Cancelled'][$this->status] ?? $this->status;
    }

    /** Free changes close 24 hours before the start. */
    public function canChange(): bool
    {
        return $this->status === 'confirmed' && now()->addHours(config('healtalks.change_hours'))->lte($this->starts_at);
    }
}
