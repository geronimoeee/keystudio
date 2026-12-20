<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
        // When a like happened, for the daily XP chart.
        Schema::table('likes', fn (Blueprint $t) => $t->timestamps());
        Schema::create('devlogs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $t->string('category', 20);
            $t->string('body', 2000);
            $t->timestamps();
        });
        Schema::create('checkins', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('day');
            $t->unsignedSmallInteger('xp');
            $t->unsignedSmallInteger('coins');
            $t->unique(['user_id', 'day']);
        });
        Schema::create('achievements', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('key', 30);
            $t->unsignedInteger('coins');
            $t->timestamps();
            $t->primary(['user_id', 'key']);
        });
        Schema::create('profile_views', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('day');
            $t->unsignedInteger('views')->default(0);
            $t->primary(['user_id', 'day']);
        });
        Schema::create('project_invites', function (Blueprint $t) {
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->timestamp('accepted_at')->nullable();
            $t->timestamps();
            $t->primary(['project_id', 'user_id']);
        });
    }

    public function down(): void
    {
        foreach (['project_invites', 'profile_views', 'achievements', 'checkins', 'devlogs', 'notifications'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('likes', fn (Blueprint $t) => $t->dropTimestamps());
    }
};
