<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('gender', 20)->nullable();
            $t->string('student_id', 40)->nullable();
            $t->string('institution')->nullable();
            $t->string('major')->nullable();
            $t->string('bio', 500)->nullable();
            $t->string('avatar')->nullable();
            $t->string('cover')->nullable();
            $t->string('username')->nullable();
            $t->string('headline')->nullable();
            $t->json('socials')->nullable();
            $t->unsignedInteger('base_xp')->default(0);
            $t->unsignedInteger('base_coins')->default(0);
            $t->unsignedInteger('base_followers')->default(0);
            $t->unsignedInteger('base_following')->default(0);
        });

        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('category');
            $t->string('type');
            $t->string('summary', 300);
            $t->text('description');
            $t->string('thumbnail')->nullable();
            $t->json('screenshots')->nullable();
            $t->json('platforms')->nullable();
            $t->json('members')->nullable();
            $t->string('youtube_url')->nullable();
            $t->string('demo_url')->nullable();
            $t->string('repo_url')->nullable();
            $t->unsignedInteger('views')->default(0);
            $t->unsignedInteger('base_likes')->default(0);
            $t->boolean('featured')->default(false);
            $t->timestamps();
        });

        Schema::create('likes', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->primary(['user_id', 'project_id']);
        });

        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->string('body', 1000);
            $t->timestamps();
            $t->unique(['user_id', 'project_id']);
        });

        Schema::create('follows', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('follower_id')->constrained('users')->cascadeOnDelete();
            $t->primary(['user_id', 'follower_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follows');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('likes');
        Schema::dropIfExists('projects');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['gender', 'student_id', 'institution', 'major', 'bio', 'avatar', 'cover', 'username', 'headline', 'socials', 'base_xp', 'base_coins', 'base_followers', 'base_following']));
    }
};
