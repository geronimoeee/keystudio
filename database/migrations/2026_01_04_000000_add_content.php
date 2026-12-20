<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('skills', 300)->nullable();
            $t->boolean('open_to_collab')->default(false);
        });
        Schema::table('projects', function (Blueprint $t) {
            $t->string('review_note', 300)->nullable();
            $t->boolean('needs_recheck')->default(false);
        });
        $owned = fn (Blueprint $t, string $column, string $table) => $t->foreignId($column)->constrained($table)->cascadeOnDelete();
        Schema::create('services', function (Blueprint $t) use ($owned) {
            $t->id();
            $owned($t, 'user_id', 'users');
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('category', 30);
            $t->string('price_type', 20);
            $t->unsignedInteger('price')->default(0);
            $t->text('description');
            $t->string('thumbnail')->nullable();
            $t->string('whatsapp', 20);
            $t->unsignedInteger('views')->default(0);
            $t->boolean('verified')->default(false);
            $t->string('review_note', 300)->nullable();
            $t->boolean('needs_recheck')->default(false);
            $t->timestamps();
        });
        Schema::create('service_reviews', function (Blueprint $t) use ($owned) {
            $t->id();
            $owned($t, 'user_id', 'users');
            $owned($t, 'service_id', 'services');
            $t->unsignedTinyInteger('rating');
            $t->string('body', 1000);
            $t->timestamps();
            $t->unique(['user_id', 'service_id']);
        });
        Schema::create('service_contacts', function (Blueprint $t) use ($owned) {
            $owned($t, 'user_id', 'users');
            $owned($t, 'service_id', 'services');
            $t->primary(['user_id', 'service_id']);
        });
        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('category', 40);
            $t->string('excerpt', 300);
            $t->text('body');
            $t->string('image')->nullable();
            $t->unsignedInteger('views')->default(0);
            $t->timestamps();
        });
        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->date('starts_on');
            $t->string('location', 150);
            $t->string('link')->nullable();
            $t->text('description');
            $t->string('image')->nullable();
            $t->timestamps();
        });
        Schema::create('photos', function (Blueprint $t) use ($owned) {
            $t->id();
            $owned($t, 'user_id', 'users');
            $t->string('path');
            $t->string('caption', 150)->nullable();
            $t->timestamps();
        });
        Schema::create('rewards', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('kind', 20);
            $t->string('value');
            $t->unsignedInteger('cost');
            $t->string('description', 300);
            $t->timestamps();
        });
        Schema::create('redemptions', function (Blueprint $t) use ($owned) {
            $t->id();
            $owned($t, 'user_id', 'users');
            $owned($t, 'reward_id', 'rewards');
            $t->unsignedInteger('cost');
            $t->timestamps();
            $t->unique(['user_id', 'reward_id']);
        });
        Schema::create('vacancies', function (Blueprint $t) use ($owned) {
            $t->id();
            $owned($t, 'user_id', 'users');
            $t->string('title', 150);
            $t->string('company', 150)->nullable();
            $t->text('description');
            $t->string('budget', 100)->nullable();
            $t->string('whatsapp', 20);
            $t->timestamps();
        });

        // Every account gets its own handle.
        User::whereNull('username')->get()->each(fn (User $u) => $u->forceFill(['username' => User::freeUsername($u->name)])->save());
    }

    public function down(): void
    {
        foreach (['vacancies', 'redemptions', 'rewards', 'photos', 'events', 'articles', 'service_contacts', 'service_reviews', 'services'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['skills', 'open_to_collab']));
        Schema::table('projects', fn (Blueprint $t) => $t->dropColumn(['review_note', 'needs_recheck']));
    }
};
