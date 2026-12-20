<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banned_emails', fn (Blueprint $t) => $t->string('email', 190)->primary());
    }

    public function down(): void
    {
        Schema::dropIfExists('banned_emails');
    }
};
