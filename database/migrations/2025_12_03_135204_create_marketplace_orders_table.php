<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('marketplace_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('marketplace_items')->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->decimal('item_price', 10, 2);
            $table->decimal('total_amount', 10, 2);
            $table->enum('delivery_method', ['self_meetup', 'delivery_service'])->default('self_meetup');
            $table->foreignId('delivery_order_id')->nullable()->constrained('orders')->onDelete('set null');
            $table->string('meetup_location')->nullable();
            $table->dateTime('meetup_time')->nullable();
            $table->string('payment_method', 50);
            $table->enum('payment_status', ['pending', 'paid', 'refunded'])->default('pending');
            $table->enum('status', ['pending', 'confirmed', 'in_delivery', 'completed', 'cancelled'])->default('pending');
            $table->text('buyer_notes')->nullable();
            $table->text('seller_notes')->nullable();
            $table->timestamps();

            $table->index(['buyer_id', 'seller_id', 'item_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_orders');
    }
};
