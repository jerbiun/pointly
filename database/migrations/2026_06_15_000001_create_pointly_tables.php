<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_emoji', 10)->nullable()->after('avatar');
            $table->string('locale', 10)->default('fr')->after('avatar_emoji');
        });

        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('referral_code', 32)->unique();
            $table->foreignId('referred_by_household_id')->nullable()->constrained('households')->nullOnDelete();
            $table->boolean('streak_enabled')->default(true);
            $table->boolean('bonus_chore_enabled')->default(true);
            $table->boolean('onboarding_completed')->default(false);
            $table->timestamps();
        });

        Schema::create('household_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20)->default('parent');
            $table->string('display_name')->nullable();
            $table->string('avatar_emoji', 10)->nullable();
            $table->timestamps();

            $table->unique(['household_id', 'user_id']);
        });

        Schema::create('household_invites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->string('token', 64)->unique();
            $table->string('role', 20)->default('parent');
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('kids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('avatar_emoji', 10)->default('🧒');
            $table->string('age_group', 20)->nullable();
            $table->string('public_token', 64)->unique();
            $table->unsignedInteger('points_balance')->default(0);
            $table->unsignedInteger('current_streak')->default(0);
            $table->date('last_completion_date')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        Schema::create('household_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('emoji', 10)->default('✅');
            $table->unsignedSmallInteger('points')->default(5);
            $table->boolean('recurring')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        Schema::create('task_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('household_task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kid_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['household_task_id', 'kid_id']);
        });

        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('emoji', 10)->default('🎁');
            $table->unsignedSmallInteger('point_cost')->default(10);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        Schema::create('completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kid_id')->constrained()->cascadeOnDelete();
            $table->foreignId('household_task_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('points_earned');
            $table->foreignId('logged_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('bonus_type', 30)->default('none');
            $table->timestamp('completed_at');
            $table->timestamp('reversed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kid_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reward_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('points_spent');
            $table->timestamp('redeemed_at');
            $table->timestamp('reversed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('task_bonuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kid_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('household_task_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('bonus_type', 30);
            $table->date('date');
            $table->boolean('pinned')->default(false);
            $table->foreignId('claimed_completion_id')->nullable()->constrained('completions')->nullOnDelete();
            $table->timestamps();

            $table->unique(['household_id', 'kid_id', 'date', 'bonus_type']);
        });

        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_household_id')->constrained('households')->cascadeOnDelete();
            $table->foreignId('referee_household_id')->constrained('households')->cascadeOnDelete();
            $table->string('status', 20)->default('pending');
            $table->timestamp('signup_at');
            $table->timestamp('credited_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
        Schema::dropIfExists('task_bonuses');
        Schema::dropIfExists('redemptions');
        Schema::dropIfExists('completions');
        Schema::dropIfExists('rewards');
        Schema::dropIfExists('task_assignments');
        Schema::dropIfExists('household_tasks');
        Schema::dropIfExists('kids');
        Schema::dropIfExists('household_invites');
        Schema::dropIfExists('household_members');
        Schema::dropIfExists('households');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar_emoji', 'locale']);
        });
    }
};
