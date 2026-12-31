<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // The oldest account keeps a shared username; the others get a number behind it.
        $shared = DB::table('users')->whereNotNull('username')->groupBy('username')->havingRaw('count(*) > 1')->pluck('username');
        foreach ($shared as $username) {
            foreach (DB::table('users')->where('username', $username)->orderBy('id')->pluck('id')->slice(1) as $id) {
                $number = 2;
                while (DB::table('users')->where('username', Str::limit($username, 24, '').$number)->exists()) {
                    $number++;
                }
                DB::table('users')->where('id', $id)->update(['username' => Str::limit($username, 24, '').$number]);
            }
        }
        Schema::table('users', fn (Blueprint $t) => $t->unique('username'));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropUnique(['username']));
    }
};
