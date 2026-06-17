<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('households', function (Blueprint $table) {
            $table->string('referral_page_name', 150)->nullable()->after('referral_code');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('setup_checklist_dismissed_at')->nullable()->after('locale');
        });
    }

    public function down(): void
    {
        Schema::table('households', function (Blueprint $table) {
            $table->dropColumn('referral_page_name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('setup_checklist_dismissed_at');
        });
    }
};
