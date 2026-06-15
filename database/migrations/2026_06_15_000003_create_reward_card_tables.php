<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('reward_card_products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('price_tnd', 10, 3);
            $table->unsignedSmallInteger('pro_duration_months');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('reward_card_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('recipient_name');
            $table->string('phone', 20);
            $table->string('governorate', 100);
            $table->string('city', 100);
            $table->string('address_line');
            $table->decimal('total_tnd', 10, 3);
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['household_id', 'status']);
        });

        Schema::create('reward_card_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reward_card_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reward_card_product_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('quantity');
            $table->decimal('unit_price_tnd', 10, 3);
            $table->string('product_title');
            $table->unsignedSmallInteger('pro_duration_months');
            $table->timestamps();
        });

        Schema::create('reward_card_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reward_card_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reward_card_order_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reward_card_product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('code_hash', 64)->unique();
            $table->unsignedSmallInteger('pro_duration_months');
            $table->timestamp('activated_at')->nullable();
            $table->foreignId('activated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['household_id', 'activated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reward_card_codes');
        Schema::dropIfExists('reward_card_order_items');
        Schema::dropIfExists('reward_card_orders');
        Schema::dropIfExists('reward_card_products');
    }
};
