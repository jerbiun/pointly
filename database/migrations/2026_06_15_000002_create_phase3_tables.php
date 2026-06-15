<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('shortcut_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->string('label')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('kid_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_name', 80);
            $table->json('payload')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['household_id', 'event_name', 'created_at']);
        });

        Schema::table('households', function (Blueprint $table) {
            $table->string('whatsapp_number', 20)->nullable()->after('onboarding_completed');
            $table->boolean('whatsapp_notifications')->default(false)->after('whatsapp_number');
            $table->string('calendar_token', 64)->nullable()->unique()->after('whatsapp_notifications');
        });
    }

    public function down(): void
    {
        Schema::table('households', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_number', 'whatsapp_notifications', 'calendar_token']);
        });

        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('shortcut_tokens');
    }
};
