<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BookingException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\Catalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Money is refunded in Razorpay. This page records it. */
class PaymentController extends Controller
{
    public const VIEWS = ['all' => 'All payments', 'requests' => 'Refund requests', 'refunded' => 'Refunded'];

    public function index(Request $request)
    {
        $month = [now()->startOfMonth(), now()->endOfMonth()];

        return view('admin.payments', [
            'orders' => $this->list($request)->withUsed()->paginate(50)->withQueryString(),
            'views' => self::VIEWS, 'view' => $this->view($request), 'search' => $request->string('q')->trim()->toString(),
            'requests' => Order::where('status', 'paid')->whereNotNull('refund_requested_at')->count(),
            'received' => (int) Order::where('status', '<>', 'pending')->whereBetween('paid_at', $month)->sum('amount'),
            'refunded' => (int) Order::where('status', 'refunded')->whereBetween('refunded_at', $month)->sum('refund_amount'),
        ]);
    }

    /** The list on screen, as a spreadsheet. */
    public function export(Request $request)
    {
        $orders = $this->list($request)->withUsed();
        // a name typed by a client must never run as a spreadsheet formula
        $safe = fn ($v) => is_string($v) && preg_match('/^\s*[=+\-@]/', $v) ? "'".$v : $v;

        return response()->streamDownload(function () use ($orders, $safe) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\u{FEFF}"); // so Excel reads names in any script
            $row = fn (array $r) => fputcsv($out, array_map($safe, $r), ',', '"', '');
            $row(['Paid on', 'Client', 'Email', 'Phone', 'Therapist', 'Booked', 'Coupon', 'Amount (INR)', 'Sessions', 'Used or booked', 'Valid to', 'Status', 'Refunded (INR)', 'Refunded on', 'Razorpay ID']);
            foreach ($orders->lazy(200) as $o) {
                $row([$o->paid_at?->format('Y-m-d H:i'), $o->client_name, $o->client_email, $o->client_phone, Catalog::name($o->therapist_slug), $o->plan_name, $o->coupon, $o->amount,
                    $o->sessions, $o->sessionsUsed(), $o->valid_until?->toDateString(), $o->status === 'refunded' ? 'Refunded' : ($o->feeDue() ? 'Not collected' : ($o->refund_requested_at ? 'Refund requested' : 'Paid')),
                    $o->refund_amount, $o->refunded_at?->format('Y-m-d H:i'), $o->razorpay_payment_id]);
            }
            fclose($out);
        }, 'healtalks-payments-'.today()->toDateString().'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function view(Request $request): string
    {
        return array_key_exists($request->string('view')->toString(), self::VIEWS) ? $request->query('view') : 'all';
    }

    private function list(Request $request): Builder
    {
        $list = Order::where('status', '<>', 'pending')->where('amount', '>', 0)->search($request->string('q')->toString());
        match ($this->view($request)) {
            'requests' => $list->where('status', 'paid')->whereNotNull('refund_requested_at'),
            'refunded' => $list->where('status', 'refunded'),
            default => null,
        };

        return $list->orderByRaw("CASE WHEN status = 'paid' AND refund_requested_at IS NOT NULL THEN 0 ELSE 1 END")->orderByDesc('paid_at')->orderByDesc('id');
    }

    public function update(Request $request, Order $order)
    {
        $decline = $request->input('action') === 'decline';
        DB::transaction(function () use ($request, $order, $decline) {
            $o = Order::whereKey($order->id)->where('status', 'paid')->lockForUpdate()->first() ?? throw new BookingException('That payment is not open any more.');
            if (! $o->paid_at) {
                throw new BookingException('No payment was received on the website for this booking.');
            }
            if ($decline) {
                $o->update(['refund_requested_at' => null]);

                return;
            }
            $amount = $request->integer('amount');
            if ($amount < 1 || $amount > $o->amount) {
                throw new BookingException('Enter the amount you refunded, up to '.Catalog::inr($o->amount).'.');
            }
            if ($o->appointments()->where('status', 'confirmed')->where('starts_at', '>', now())->exists()) {
                throw new BookingException('This booking still has an upcoming appointment. Cancel it first under Appointments.');
            }
            $o->update(['status' => 'refunded', 'refunded_at' => now(), 'refund_amount' => $amount]);
        });

        return back(303)->with('status', $decline ? 'Request closed. The client can schedule their sessions again.' : 'Refund recorded.');
    }
}
