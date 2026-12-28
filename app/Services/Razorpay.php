<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class Razorpay
{
    /** Simulated payments: only outside production and only from this computer. */
    public function isDemo(): bool
    {
        return config('healtalks.demo_payments') && ! app()->isProduction() && in_array(request()->ip(), ['127.0.0.1', '::1'], true);
    }

    public function createOrder(int $rupees, string $receipt): string
    {
        return $this->http()->post('orders', ['amount' => $rupees * 100, 'currency' => 'INR', 'receipt' => $receipt])->throw()->json('id');
    }

    /** Accounts without auto-capture leave the payment only authorised. */
    public function captureIfNeeded(string $paymentId): void
    {
        $path = 'payments/'.rawurlencode($paymentId);
        $p = $this->http()->get($path)->throw()->json();
        if ($p['status'] === 'authorized') {
            $this->http()->post($path.'/capture', ['amount' => $p['amount'], 'currency' => $p['currency']])->throw();
        }
    }

    public function validPayment(string $orderId, string $paymentId, string $signature): bool
    {
        return $orderId !== '' && $paymentId !== '' && $this->matches($orderId.'|'.$paymentId, config('healtalks.razorpay.secret'), $signature);
    }

    public function validWebhook(string $body, string $signature): bool
    {
        return $this->matches($body, config('healtalks.razorpay.webhook_secret'), $signature);
    }

    private function matches(string $data, ?string $secret, string $signature): bool
    {
        return $secret && hash_equals(hash_hmac('sha256', $data, $secret), $signature);
    }

    private function http()
    {
        if (! config('healtalks.razorpay.key') || ! config('healtalks.razorpay.secret')) {
            throw new RuntimeException('Razorpay keys are not set in .env');
        }

        return Http::baseUrl('https://api.razorpay.com/v1/')->timeout(20)->withBasicAuth(config('healtalks.razorpay.key'), config('healtalks.razorpay.secret'));
    }
}
