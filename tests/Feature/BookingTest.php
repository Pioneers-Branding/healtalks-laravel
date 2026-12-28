<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\SampleHoursSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['healtalks.online_payments' => true, 'healtalks.demo_payments' => true, 'healtalks.razorpay.secret' => 'sec', 'healtalks.razorpay.webhook_secret' => 'whsec']);
        $this->seed(SampleHoursSeeder::class);
    }

    private function book(array $with = [])
    {
        return $this->postJson('/api/book', $with + [
            'who' => 'tanya-chadha', 'plan' => 'single', 'format' => 'Video', 'date' => $this->day(), 'time' => '10:00', 'name' => 'Asha Rao',
            'email' => 'asha@example.com', 'phone' => '+91 98765 43210', 'consent' => true, 'expected' => 1499, 'coupon' => '', 'replace' => '',
        ]);
    }

    private function paid(array $with = []): Order
    {
        $r = $this->book($with)->assertOk();
        $this->postJson('/api/verify', ['razorpay_order_id' => $r['order'], 'razorpay_payment_id' => 'demo'])->assertOk();

        return Order::firstWhere('token', $r['token']);
    }

    private function day(int $ahead = 5): string
    {
        return today()->addDays($ahead)->toDateString();
    }

    public function test_every_page_opens_and_old_addresses_redirect(): void
    {
        foreach (['/', '/about', '/book', '/contact', '/corporate-inquiry', '/faqs', '/fees', '/first-session', '/founder', '/join', '/online-therapy', '/privacy', '/resources', '/services', '/therapists', '/what-we-help-with', '/therapists/saachi-arora', '/therapists/tanya-chadha', '/therapists/pavitra-somaiya', '/therapists/gaurav-ramani'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/therapists/nobody')->assertNotFound();
        $this->get('/fees.html')->assertRedirect('/fees');
        $this->get('/index.php')->assertRedirect('/');
        $this->get('/book.php?t=discovery')->assertRedirect('/book?t=discovery');
        $token = str_repeat('a', 40);
        $this->get("/booking.php?ref=$token")->assertRedirect("/booking/$token");
    }

    public function test_profiles_show_the_calendar_and_the_configured_fee(): void
    {
        foreach (config('healtalks.public.therapists') as $t) {
            $this->get('/therapists/'.$t['slug'])->assertOk()->assertSee($t['name'])
                ->assertSee(\App\Support\Catalog::inr($t['fee']).' per 50-minute session')
                ->assertSee('data-cal="'.$t['slug'].'"', false)->assertSee('Therapeutic approaches');
        }
    }

    public function test_booking_is_confirmed_once_paid_and_the_slot_disappears(): void
    {
        $order = $this->paid();
        $this->assertSame('confirmed', $order->appointments()->sole()->status);
        $this->assertNotContains('10:00', $this->getJson('/api/slots?t=tanya-chadha')->json('days')[$this->day()]);
        $this->book(['email' => 'b@example.com'])->assertStatus(409);
        $this->get("/booking/$order->token")->assertOk()->assertSee('Confirmed');
    }

    public function test_without_online_payments_a_booking_is_confirmed_at_once_and_not_counted_as_money(): void
    {
        config(['healtalks.online_payments' => false, 'healtalks.demo_payments' => false, 'healtalks.razorpay.secret' => null]);
        $this->get('/book')->assertOk()->assertSee('Confirm booking')->assertDontSee('Razorpay')->assertDontSee('secure payment')->assertSee('pay anything now');

        $r = $this->book(['plan' => 'p4', 'expected' => 5396])->assertOk()->assertJsonMissing(['order' => null]);
        $order = Order::firstWhere('token', $r['token']);
        $this->assertSame("booking/$order->token", $r['url']);
        $this->assertSame('confirmed', $order->appointments()->sole()->status);
        $this->assertSame([3, null, null], [$order->sessionsLeft(), $order->paid_at, $order->razorpay_order_id]);
        $this->assertSame(today()->addDays(45)->toDateString(), $order->valid_until->toDateString());
        $this->book(['email' => 'b@example.com'])->assertStatus(409);

        $url = "/booking/$order->token";
        $this->get($url)->assertOk()->assertSee('Confirmed')->assertSee('Nothing has been charged yet')->assertDontSee('Paid')->assertDontSee('refund');
        $this->post("$url/refund")->assertSessionHas('error');
        $this->post("$url/schedule", ['date' => $this->day(6), 'time' => '12:00'])->assertSessionHas('status');

        $this->flushSession();
        $this->actingAs($this->staff('admin'));
        $this->get('/admin')->assertOk()->assertDontSee('5,396');
        $this->get('/admin/payments')->assertOk()->assertSee('Fee not collected')->assertDontSee('Record a refund');
        $this->get("/admin/clients/$order->id")->assertOk()->assertSee('not collected');
        $this->put("/admin/payments/$order->id", ['amount' => 100, 'action' => 'refunded'])->assertSessionHas('error');
        $this->assertStringContainsString('Not collected', $this->get('/admin/payments/export')->streamedContent());

        // switched back on: new bookings need payment again, earlier ones stay as they were
        config(['healtalks.online_payments' => true, 'healtalks.demo_payments' => true]);
        $this->get('/book')->assertSee('Razorpay');
        $this->assertSame('pending', Order::firstWhere('token', $this->book(['time' => '15:00'])->assertOk()['token'])->status);
        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_unpaid_bookings_are_limited_per_connection(): void
    {
        config(['healtalks.online_payments' => false]);
        foreach (['10:00', '11:00', '12:00', '14:00', '15:00'] as $time) {
            $this->book(['time' => $time])->assertOk();
        }
        $this->book(['time' => '16:00'])->assertStatus(429);
        $this->travel(61)->minutes();
        $this->book(['time' => '16:00'])->assertOk();
    }

    public function test_bad_requests_are_refused(): void
    {
        $this->book(['expected' => 1])->assertStatus(422);
        $this->book(['consent' => false])->assertStatus(422);
        $this->book(['time' => '03:00'])->assertStatus(409);
        $this->book(['date' => '2020-01-01'])->assertStatus(409);
        $this->book(['who' => 'nobody'])->assertStatus(422);
        $this->assertSame(0, Order::count());
    }

    public function test_welcome_code_is_for_new_clients_only(): void
    {
        $this->book(['coupon' => 'WELCOME20', 'expected' => 1199])->assertOk()->assertJson(['amount' => 119900]);
        $this->paid(['time' => '12:00']);
        $this->book(['coupon' => 'WELCOME20', 'expected' => 1199, 'time' => '15:00'])->assertStatus(422);
    }

    public function test_forged_payments_are_refused_and_the_signed_webhook_works(): void
    {
        $order = Order::firstWhere('token', $this->book()['token']);
        $order->update(['razorpay_order_id' => 'order_X']);
        $this->postJson('/api/verify', ['razorpay_order_id' => 'order_X', 'razorpay_payment_id' => 'pay_1', 'razorpay_signature' => 'bad'])->assertStatus(400);

        $body = json_encode(['event' => 'payment.captured', 'payload' => ['payment' => ['entity' => ['id' => 'pay_1', 'order_id' => 'order_X']]]]);
        $send = fn ($sig) => $this->call('POST', '/api/webhook', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_RAZORPAY_SIGNATURE' => $sig], $body);
        $send('bad')->assertStatus(400);
        $this->assertSame('pending', $order->fresh()->status);
        $send(hash_hmac('sha256', $body, 'whsec'))->assertOk();
        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_demo_payments_never_work_in_production(): void
    {
        $order = $this->book()['order'];
        $this->app['env'] = 'production';
        $this->postJson('/api/verify', ['razorpay_order_id' => $order, 'razorpay_payment_id' => 'demo'])->assertStatus(400);
    }

    public function test_late_payer_keeps_their_session_without_a_double_booking(): void
    {
        $late = $this->book();
        Appointment::query()->update(['hold_expires_at' => now()->subMinute()]);
        $this->paid(['email' => 'b@example.com']);
        $this->postJson('/api/verify', ['razorpay_order_id' => $late['order'], 'razorpay_payment_id' => 'demo'])->assertOk();

        $this->assertSame(1, Appointment::where('status', 'confirmed')->count());
        $url = '/booking/'.$late['token'];
        $this->get($url)->assertSee('1 session to schedule');
        $this->post("$url/schedule", ['date' => $this->day(), 'time' => '10:00'])->assertSessionHas('error');
        $this->post("$url/schedule", ['date' => $this->day(), 'time' => '12:00'])->assertSessionHas('status', 'Your session is booked.');
        $this->post("$url/schedule", ['date' => $this->day(), 'time' => '15:00'])->assertSessionHas('error');
    }

    public function test_client_can_reschedule_cancel_and_ask_for_a_refund(): void
    {
        $order = $this->paid();
        $a = $order->appointments()->sole();
        $url = "/booking/$order->token";
        $this->post("$url/schedule", ['id' => $a->id, 'date' => $this->day(7), 'time' => '15:00'])->assertSessionHas('status');
        $this->assertSame($this->day(7).' 15:00', $a->fresh()->starts_at->format('Y-m-d H:i'));

        $other = $this->paid(['email' => 'b@example.com', 'time' => '11:00']);
        $this->post("/booking/$other->token/cancel", ['id' => $a->id])->assertSessionHas('error');

        $a->update(['starts_at' => now()->addHours(20)]);
        $this->post("$url/cancel", ['id' => $a->id])->assertSessionHas('error');
        $a->update(['starts_at' => now()->addHours(30)]);
        $this->post("$url/cancel", ['id' => $a->id])->assertSessionHas('status');
        $this->post("$url/refund")->assertSessionHas('status');
        $this->post("$url/schedule", ['date' => $this->day(), 'time' => '12:00'])->assertSessionHas('error');
    }

    public function test_package_and_discovery_call(): void
    {
        $order = $this->paid(['plan' => 'p4', 'expected' => 5396]);
        $this->assertSame(3, $order->sessionsLeft());
        $this->assertSame(today()->addDays(45)->toDateString(), $order->valid_until->toDateString());

        $call = ['who' => 'discovery', 'plan' => 'discovery', 'expected' => 199, 'date' => $this->day(8)];
        $this->book($call)->assertOk();
        $this->book($call)->assertOk();
        $this->book($call)->assertStatus(409);
        $this->assertSame(2, Appointment::where('status', 'held')->distinct()->count('therapist_slug'));
    }

    public function test_doctors_only_reach_their_own_data(): void
    {
        $a = $this->paid()->appointments()->sole();
        $make = fn ($role, $slug) => User::create(['role' => $role, 'therapist_slug' => $slug, 'name' => $role.$slug, 'email' => "$role$slug@example.com", 'password' => 'password123']);
        $tanya = $make('doctor', 'tanya-chadha');
        $pavitra = $make('doctor', 'pavitra-somaiya');
        $admin = $make('admin', null);

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs($tanya)->get('/admin')->assertOk()->assertSee('Asha Rao');
        $this->get('/admin/payments')->assertForbidden();
        $this->get('/admin/team')->assertForbidden();
        $this->put("/admin/appointments/$a->id", ['action' => 'link', 'link' => 'javascript:alert(1)'])->assertSessionHasErrors('link');
        $this->put("/admin/appointments/$a->id", ['action' => 'link', 'link' => 'https://meet.google.com/abc'])->assertSessionHas('status');

        $this->flushSession();
        $this->actingAs($pavitra)->get('/admin')->assertOk()->assertDontSee('Asha Rao');
        $this->put("/admin/appointments/$a->id", ['action' => 'cancel'])->assertNotFound();
        $this->get('/admin/hours/tanya-chadha')->assertNotFound();
        $this->put('/admin/hours/tanya-chadha')->assertNotFound();

        $this->flushSession();
        $this->actingAs($admin);
        foreach (['/admin', '/admin/appointments', '/admin/appointments?view=nolink', '/admin/appointments?view=tomark', '/admin/appointments?view=past', '/admin/appointments?view=cancelled', '/admin/clients', '/admin/hours', '/admin/payments', '/admin/team', '/admin/account'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    private function staff(string $role, ?string $slug = null): User
    {
        return User::create(['role' => $role, 'therapist_slug' => $slug, 'name' => $role.$slug, 'email' => "$role$slug@example.com", 'password' => 'password123']);
    }

    public function test_doctors_only_see_their_own_clients(): void
    {
        $asha = $this->paid();
        $ravi = $this->paid(['who' => 'pavitra-somaiya', 'expected' => 1999, 'name' => 'Ravi Shah', 'email' => 'ravi@example.com', 'phone' => '9000000002']);

        $this->actingAs($this->staff('doctor', 'tanya-chadha'));
        $this->get('/admin')->assertOk()->assertSee('Asha Rao')->assertDontSee('Ravi Shah')->assertDontSee('Received this month');
        $this->get('/admin/clients')->assertSee('Asha Rao')->assertDontSee('Ravi Shah');
        $this->get('/admin/clients?q=ravi')->assertDontSee('Ravi Shah');
        $this->get('/admin/appointments?q=ravi&t=pavitra-somaiya')->assertDontSee('Ravi Shah');
        $this->get("/admin/clients/$asha->id")->assertOk()->assertDontSee('1,499')->assertDontSee($asha->token);
        $this->get("/admin/clients/$ravi->id")->assertNotFound();
        $this->get('/admin/payments/export')->assertForbidden();
    }

    public function test_doctor_does_not_see_a_shared_clients_other_therapy(): void
    {
        $mine = $this->paid();
        $this->paid(['who' => 'pavitra-somaiya', 'expected' => 1999]);
        $this->actingAs($this->staff('doctor', 'tanya-chadha'))->get("/admin/clients/$mine->id")->assertOk()->assertDontSee('Pavitra');
    }

    public function test_search_overview_and_export(): void
    {
        $asha = $this->paid(['name' => '=HYPERLINK("x")', 'plan' => 'p4', 'expected' => 5396]);
        $this->paid(['time' => '12:00', 'name' => 'Ravi Shah', 'email' => 'ravi@example.com', 'phone' => '9000000002']);
        $asha->update(['refund_requested_at' => now()]);
        Appointment::where('order_id', $asha->id)->update(['starts_at' => now()->subHours(3)]);
        $this->actingAs($this->staff('admin'));

        $this->get('/admin')->assertOk()->assertSee('6,895')->assertSee('refund request to answer')->assertSee('to mark completed or missed');
        $this->get('/admin/clients?q=%2B91 90000 00002')->assertSee('Ravi Shah')->assertDontSee('HYPERLINK');
        $this->get('/admin/appointments?view=tomark')->assertSee('HYPERLINK')->assertDontSee('Ravi Shah');
        $this->get('/admin/payments?view=requests')->assertSee('HYPERLINK')->assertDontSee('Ravi Shah');
        $csv = $this->get('/admin/payments/export')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString('Ravi Shah', $csv);
        $this->assertSame(3, substr_count($csv, "\n"));
    }

    public function test_therapy_notes_are_private_encrypted_and_never_lost(): void
    {
        $order = $this->paid(['plan' => 'p4', 'expected' => 5396]);
        $a = $order->appointments()->sole();
        $url = "/admin/appointments/$a->id/notes";
        $note = ['points' => ['Sleep has improved', '', '<b>x</b>'], 'observations' => 'SECRET-TEXT', 'safeguarding' => 'Concern here', 'mood_before' => 'sad', 'mood_after' => 'calm', 'dob' => '1990-05-01', 'plan' => ['Review diary']];

        $this->actingAs($this->staff('doctor', 'tanya-chadha'));
        $this->get('/admin/appointments')->assertSee('Write notes');
        $this->get($url)->assertOk()->assertSee('Asha Rao')->assertSee('Post session notes');
        $this->put($url, ['dob' => '1990-05-01'])->assertStatus(422)->assertSee('notes are empty');
        $this->put($url, ['mood_before' => 'nope'] + $note)->assertStatus(422)->assertSee('SECRET-TEXT');
        $this->put($url, $note)->assertRedirect("/admin/clients/$order->id/notes");
        $this->get("/admin/clients/$order->id/notes")->assertSee('SECRET-TEXT')->assertSee('Safeguarding concern')->assertSee('Sleep has improved')->assertDontSee('<b>x</b>', false);
        $this->assertStringNotContainsString('SECRET', \DB::table('session_notes')->value('content'));

        // a form opened before the first save must not replace it
        $this->put($url, ['observations' => 'OLD TAB'] + $note)->assertStatus(422)->assertSee('another window')->assertSee('OLD TAB');
        $this->assertSame('SECRET-TEXT', $a->note()->sole()->content['observations']);
        $this->put($url, ['observations' => 'EDITED', 'seen' => (string) $a->note()->sole()->updated_at] + $note)->assertRedirect();
        $this->assertSame('EDITED', $a->note()->sole()->content['observations']);

        // the next session starts from the last one
        $b = $order->appointments()->create(['therapist_slug' => 'tanya-chadha', 'starts_at' => $a->starts_at->copy()->addWeek(), 'status' => 'confirmed']);
        $this->get("/admin/appointments/$b->id/notes")->assertSee('1990-05-01')->assertSee('Review diary')->assertSee('<b>2</b>', false);

        foreach ([$this->staff('doctor', 'pavitra-somaiya'), $this->staff('admin')] as $other) {
            $this->flushSession();
            $this->actingAs($other)->get($url)->assertNotFound();
            $this->put($url, $note)->assertNotFound();
        }
        $this->get("/admin/clients/$order->id/notes")->assertOk()->assertSee('private to the therapist')->assertDontSee('EDITED')->assertDontSee('Concern here');
    }

    public function test_hours_and_leave_control_the_calendar(): void
    {
        $this->actingAs(User::create(['role' => 'doctor', 'therapist_slug' => 'tanya-chadha', 'name' => 'T', 'email' => 't@example.com', 'password' => 'password123']));
        $days = fn () => $this->getJson('/api/slots?t=tanya-chadha')->json('days');
        $this->assertCount(14, $days());
        $this->post('/admin/hours/tanya-chadha/leave', ['from' => $this->day().'T00:00', 'to' => $this->day().'T23:59'])->assertSessionHas('status');
        $this->assertArrayNotHasKey($this->day(), $days());

        $this->put('/admin/hours/tanya-chadha', ['s' => [1 => ['11:00']], 'e' => [1 => ['10:00']]])->assertSessionHas('error');
        $this->put('/admin/hours/tanya-chadha', ['s' => [1 => ['09:00']], 'e' => [1 => ['11:00']]])->assertSessionHas('status');
        foreach ($days() as $times) {
            $this->assertSame(['09:00', '10:00'], $times);
        }
    }

    public function test_login_locks_after_five_wrong_passwords(): void
    {
        User::create(['role' => 'admin', 'name' => 'A', 'email' => 'a@example.com', 'password' => 'password123']);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'a@example.com', 'password' => 'wrong'])->assertSessionHas('error', 'That email and password don\'t match.');
        }
        $this->post('/admin/login', ['email' => 'a@example.com', 'password' => 'password123'])->assertSessionHas('error');
        $this->assertGuest();
    }
}
