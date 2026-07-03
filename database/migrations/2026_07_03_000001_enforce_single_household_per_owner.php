<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        // Remove any duplicate households before adding the unique constraint.
        // Keep the oldest household per owner and delete the rest.
        \Illuminate\Support\Facades\DB::statement(<<<'SQL'
            DELETE h1 FROM households h1
            INNER JOIN households h2
            ON h1.owner_user_id = h2.owner_user_id
            AND h1.id > h2.id
        SQL);

        Schema::table('households', function (Blueprint $table) {
            $table->unique('owner_user_id', 'households_owner_user_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('households', function (Blueprint $table) {
            $table->dropUnique('households_owner_user_id_unique');
        });
    }
};