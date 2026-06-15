<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('local_payment_method_configs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->boolean('enabled')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        Schema::create('local_payment_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('plan_id');
            $table->string('payment_method');
            $table->string('billing_cycle');
            $table->decimal('amount_tnd', 10, 3);
            $table->string('payment_reference')->nullable();
            $table->string('proof_path')->nullable();
            $table->string('status')->default('pending');
            $table->text('user_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->foreign('plan_id')->references('id')->on('plans')->cascadeOnDelete();
            $table->index(['household_id', 'status']);
            $table->index(['status', 'created_at']);
        });

        (new \Database\Seeders\LocalPaymentMethodConfigSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('local_payment_orders');
        Schema::dropIfExists('local_payment_method_configs');
    }
};
