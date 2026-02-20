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
        Schema::create('marketplace_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained('marketplace_categories')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->enum('condition', ['new', 'like_new', 'used', 'poor'])->default('used');
            $table->integer('stock_quantity')->default(1);
            $table->string('location')->nullable()->comment('campus/block location');
            $table->json('images')->nullable();
            $table->json('tags')->nullable();
            $table->enum('status', ['active', 'sold', 'pending', 'removed'])->default('active');
            $table->boolean('delivery_available')->default(false);
            $table->boolean('meetup_only')->default(true);
            $table->integer('views_count')->default(0);
            $table->integer('favorites_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'category_id', 'status']);
            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_items');
    }
};
