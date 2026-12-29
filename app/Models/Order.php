<?php

namespace App\Models;

use App\Support\Catalog;
use App\Support\Intake;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One purchase: a single session, a package or a Discovery Call. */
class Order extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $hidden = ['intake', 'guardian_token'];

    protected $casts = [
        'intake' => 'encrypted:array', 'guardian_consent_at' => 'datetime',
        'sessions' => 'integer', 'valid_days' => 'integer', 'unit_fee' => 'integer', 'amount' => 'integer', 'refund_amount' => 'integer',
        'valid_until' => 'date:Y-m-d', 'consent_at' => 'datetime', 'paid_at' => 'datetime', 'refund_requested_at' => 'datetime', 'refunded_at' => 'datetime',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /** What a staff member may see: doctors only their own clients. */
    public function scopeVisibleTo(Builder $q, User $user): void
    {
        if (! $user->isAdmin()) {
            $slug = $user->therapist_slug;
            $q->where(fn ($q) => $q->where('orders.therapist_slug', $slug)
                ->orWhereHas('appointments', fn ($a) => $a->where('therapist_slug', $slug)->whereIn('status', [...Appointment::USES_SESSION, 'cancelled'])));
        }
    }

    /** Client name, email or phone. */
    public function scopeSearch(Builder $q, string $term): void
    {
        $term = trim($term);
        if ($term === '') {
            return;
        }
        $like = '%'.addcslashes($term, '%_\\').'%';
        $digits = preg_match('/^[\d\s()+-]+$/', $term) ? preg_replace('/\D/', '', $term) : '';
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2); // phones are saved without +91
        }
        $q->where(fn ($q) => $q->where('client_name', 'like', $like)->orWhere('client_email', 'like', $like)
            ->when(strlen($digits) >= 3, fn ($q) => $q->orWhere('client_phone', 'like', "%$digits%")));
    }

    /** Paid, still valid, and at least one session not yet scheduled (the same rule as sessionsLeft). */
    public function scopeToSchedule(Builder $q): void
    {
        $q->where('orders.status', 'paid')->whereNull('refund_requested_at')
            ->where(fn ($q) => $q->whereNull('guardian_token')->orWhereNotNull('guardian_consent_at'))
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>=', today()->toDateString()))
            ->whereRaw("sessions > (select count(*) from appointments where appointments.order_id = orders.id and appointments.status in ('confirmed', 'completed', 'no_show'))");
    }

    /** Lists load the count for every row at once; without it, it is looked up. */
    public function scopeWithUsed(Builder $q): void
    {
        $q->withCount(['appointments as used_count' => fn ($a) => $a->whereIn('status', Appointment::USES_SESSION)]);
    }

    /** wa.me address. Ten-digit numbers are Indian. */
    public function whatsappUrl(): string
    {
        return 'https://wa.me/'.(strlen($this->client_phone) === 10 ? '91' : '').$this->client_phone;
    }

    public function age(): ?int
    {
        return Intake::age($this->intake['dob'] ?? null);
    }

    /** The client is 14-17 and the guardian has not signed yet: nothing may be confirmed. */
    public function awaitingConsent(): bool
    {
        return $this->guardian_token && ! $this->guardian_consent_at;
    }

    public function scopeNeedsConsent(Builder $q): void
    {
        $q->where('orders.status', 'paid')->whereNotNull('guardian_token')->whereNull('guardian_consent_at');
    }

    public function consentUrl(): string
    {
        return rtrim(config('app.url'), '/').route('consent.show', $this->guardian_token, false);
    }

    /** Booked while online payments were off: active, but the website has not received the fee. */
    public function feeDue(): bool
    {
        return $this->status === 'paid' && ! $this->paid_at && $this->amount > 0;
    }

    public function sessionsUsed(): int
    {
        return $this->used_count ?? $this->appointments()->whereIn('status', Appointment::USES_SESSION)->count();
    }

    /** Sessions paid for and not yet scheduled. */
    public function sessionsLeft(): int
    {
        if ($this->status !== 'paid' || $this->refund_requested_at || $this->awaitingConsent() || ($this->valid_until && $this->valid_until->lt(today()))) {
            return 0;
        }

        return max(0, $this->sessions - $this->sessionsUsed());
    }

    /** Suggested refund. Single: the full amount if unused. Package: paid, less used sessions at the single rate, less 5%. */
    public function suggestedRefund(): int
    {
        $used = $this->sessionsUsed();
        if ($this->sessions === 1) {
            return $used ? 0 : $this->amount;
        }

        return max(0, (int) round(($this->amount - $used * $this->unit_fee) * .95));
    }

    /** Therapists who can deliver this order's sessions. */
    public function slugs(): array
    {
        return $this->kind === 'discovery' ? Catalog::discoverySlugs() : [$this->therapist_slug];
    }

    /** The client's private page. Uses APP_URL, so a faked Host header can't end up in an email. */
    public function manageUrl(): string
    {
        return rtrim(config('app.url'), '/').route('booking.show', $this->token, false);
    }
}
