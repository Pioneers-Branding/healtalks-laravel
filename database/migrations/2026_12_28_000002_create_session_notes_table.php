<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* A therapist's notes on one session. The content is encrypted with APP_KEY: without that key it can't be read. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_notes', function (Blueprint $t) {
            $t->increments('id');
            $t->unsignedInteger('appointment_id')->unique();
            $t->mediumText('content');
            $t->string('author', 120);
            $t->dateTime('created_at');
            $t->dateTime('updated_at');
            $t->foreign('appointment_id')->references('id')->on('appointments');
        });
    }

    /* Not dropped on rollback: these are clinical records. */
    public function down(): void {}
};
