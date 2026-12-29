<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Date of birth, city, emergency contact and guardian from the booking form. Encrypted with APP_KEY, like the session notes. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->mediumText('intake')->nullable();
            // set only for clients aged 14-17: the address of the guardian's consent form
            $t->char('guardian_token', 40)->nullable()->unique();
            $t->dateTime('guardian_consent_at')->nullable();
        });
    }

    /* Not dropped on rollback: these are client records. */
    public function down(): void {}
};
