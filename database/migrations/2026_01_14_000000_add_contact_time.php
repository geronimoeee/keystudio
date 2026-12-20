<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Contacts made before this count from the moment the migration runs.
        Schema::table('service_contacts', fn (Blueprint $t) => $t->timestamp('created_at')->useCurrent());
    }

    public function down(): void
    {
        Schema::table('service_contacts', fn (Blueprint $t) => $t->dropColumn('created_at'));
    }
};
