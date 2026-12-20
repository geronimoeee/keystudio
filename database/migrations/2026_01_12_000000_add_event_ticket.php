<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $t) {
            $t->string('subtitle', 200)->nullable();
            $t->string('tags', 200)->nullable();
        });
        Schema::table('users', fn (Blueprint $t) => $t->boolean('event_alerts')->default(false));
    }

    public function down(): void
    {
        Schema::table('events', fn (Blueprint $t) => $t->dropColumn(['subtitle', 'tags']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('event_alerts'));
    }
};
