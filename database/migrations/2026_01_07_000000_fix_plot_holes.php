<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $t) {
            $t->json('screenshots')->nullable();
            $t->string('youtube_url')->nullable();
        });
        Schema::table('redemptions', fn (Blueprint $t) => $t->boolean('active')->default(true));
        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('url');
            $t->string('title', 200);
            $t->string('reason', 500);
            $t->timestamps();
            $t->unique(['user_id', 'url']);
        });
        DB::table('users')->where('role', 'owner')->whereNull('email_verified_at')->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
        Schema::table('redemptions', fn (Blueprint $t) => $t->dropColumn('active'));
        Schema::table('services', fn (Blueprint $t) => $t->dropColumn(['screenshots', 'youtube_url']));
    }
};
