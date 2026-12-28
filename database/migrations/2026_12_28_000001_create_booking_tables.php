<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* The site had these tables before it moved to Laravel. Any that already exist are kept with their data. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'password_hash')) {
            Schema::table('users', fn (Blueprint $t) => $t->renameColumn('password_hash', 'password'));
        }

        $this->make('users', function (Blueprint $t) {
            $t->increments('id');
            $t->enum('role', ['admin', 'doctor']);
            $t->string('therapist_slug', 60)->nullable();
            $t->string('name', 120);
            $t->string('email', 190)->unique();
            $t->string('password');
            $t->dateTime('created_at');
        });

        // one row per therapist, locked while a slot is being booked
        $this->make('therapists', fn (Blueprint $t) => $t->string('slug', 60)->primary());

        $this->make('availability', function (Blueprint $t) {
            $t->increments('id');
            $t->string('therapist_slug', 60)->index();
            $t->tinyInteger('weekday')->comment('0 = Sunday');
            $t->time('start_time');
            $t->time('end_time');
        });

        $this->make('time_off', function (Blueprint $t) {
            $t->increments('id');
            $t->string('therapist_slug', 60);
            $t->dateTime('starts_at');
            $t->dateTime('ends_at');
            $t->string('note', 190)->default('');
            $t->index(['therapist_slug', 'ends_at']);
        });

        $this->make('orders', function (Blueprint $t) {
            $t->increments('id');
            $t->char('token', 40)->unique();
            $t->enum('kind', ['session', 'discovery']);
            $t->string('therapist_slug', 60);
            $t->string('plan_id', 20);
            $t->string('plan_name', 80);
            $t->unsignedTinyInteger('sessions');
            $t->unsignedSmallInteger('valid_days')->default(0);
            $t->date('valid_until')->nullable();
            $t->string('format', 20);
            $t->string('client_name', 120);
            $t->string('client_email', 190)->index();
            $t->string('client_phone', 20)->index();
            $t->unsignedInteger('unit_fee')->comment('rupees');
            $t->unsignedInteger('amount')->comment('rupees');
            $t->string('coupon', 30)->default('');
            $t->enum('status', ['pending', 'paid', 'refunded'])->default('pending');
            $t->string('razorpay_order_id', 60)->nullable()->unique();
            $t->string('razorpay_payment_id', 60)->nullable();
            $t->dateTime('consent_at');
            $t->char('ip_hash', 64);
            $t->dateTime('created_at');
            $t->dateTime('paid_at')->nullable();
            $t->dateTime('refund_requested_at')->nullable();
            $t->dateTime('refunded_at')->nullable();
            $t->unsignedInteger('refund_amount')->nullable();
            $t->index(['status', 'created_at']);
        });

        $this->make('appointments', function (Blueprint $t) {
            $t->increments('id');
            $t->unsignedInteger('order_id');
            $t->string('therapist_slug', 60);
            $t->dateTime('starts_at');
            $t->enum('status', ['held', 'released', 'confirmed', 'completed', 'no_show', 'cancelled']);
            $t->dateTime('hold_expires_at')->nullable();
            $t->string('meeting_link', 500)->default('');
            $t->string('cancelled_by', 20)->default('');
            $t->dateTime('created_at');
            $t->dateTime('updated_at');
            $t->index(['therapist_slug', 'starts_at']);
            $t->foreign('order_id')->references('id')->on('orders');
        });
    }

    private function make(string $table, Closure $columns): void
    {
        if (! Schema::hasTable($table)) {
            Schema::create($table, $columns);
        }
    }

    /* Nothing is dropped on rollback: these tables hold client bookings and payments. */
    public function down(): void {}
};
