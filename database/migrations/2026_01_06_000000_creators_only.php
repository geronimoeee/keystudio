<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** The hub has one owner and its creators: no school fields or roles. */
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role', 20)->default('kreator')->change());
        DB::table('users')->where('role', 'student')->update(['role' => 'kreator']);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['student_id', 'institution', 'major']));
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('student_id', 40)->nullable();
            $t->string('institution', 150)->nullable();
            $t->string('major', 100)->nullable();
        });
        DB::table('users')->where('role', 'kreator')->update(['role' => 'student']);
        Schema::table('users', fn (Blueprint $t) => $t->string('role', 20)->default('student')->change());
    }
};
