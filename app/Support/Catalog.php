<?php

namespace App\Support;

use App\Exceptions\BookingException;
use DateTimeInterface;

/** Reads config/healtalks.php: therapists, packages and prices. */
class Catalog
{
    public static function get(string $key): mixed
    {
        return config('healtalks.public.'.$key);
    }

    public static function therapist(?string $slug): ?array
    {
        return collect(self::get('therapists'))->firstWhere('slug', $slug);
    }

    public static function slugs(): array
    {
        return array_column(self::get('therapists'), 'slug');
    }

    public static function discoverySlugs(): array
    {
        return collect(self::get('therapists'))->where('discovery', true)->pluck('slug')->all();
    }

    public static function name(?string $slug): string
    {
        return self::therapist($slug)['name'] ?? (string) $slug;
    }

    public static function inr(int $rupees): string
    {
        $s = (string) $rupees;
        $head = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($s, 0, -3));

        return '₹'.($head !== '' ? $head.',' : '').substr($s, -3);
    }

    public static function when(DateTimeInterface $at): string
    {
        return $at->format('D, j M Y, g:i a').' IST';
    }

    /** What a booking costs. Never trusts a price from the browser. */
    public static function quote(string $who, string $planId, string $coupon): array
    {
        if ($who === 'discovery') {
            if ($coupon !== '') {
                throw new BookingException('Promo codes do not apply to Discovery Calls.');
            }
            $price = self::get('discovery.price');

            return ['kind' => 'discovery', 'plan_id' => 'discovery', 'plan_name' => '15-Minute Discovery Call', 'sessions' => 1, 'valid_days' => 0, 'unit_fee' => $price, 'amount' => $price];
        }

        $therapist = self::therapist($who);
        $plan = collect(self::get('packages'))->firstWhere('id', $planId);
        if (! $therapist || ! $plan) {
            throw new BookingException('Please choose a therapist and a session again.');
        }

        $off = $plan['off'];
        if ($coupon !== '') {
            if ($coupon !== self::get('coupon.code')) {
                throw new BookingException('That promo code isn\'t recognised.');
            }
            if ($planId !== 'single') {
                throw new BookingException($coupon.' applies to a first single session only.');
            }
            $off = self::get('coupon.percent');
        }

        return [
            'kind' => 'session', 'plan_id' => $plan['id'], 'plan_name' => $plan['name'], 'sessions' => $plan['sessions'], 'valid_days' => $plan['days'],
            'unit_fee' => $therapist['fee'], 'amount' => (int) round($therapist['fee'] * $plan['sessions'] * (100 - $off) / 100),
        ];
    }
}
