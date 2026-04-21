<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rice_products', function (Blueprint $table) {
            $table->id();
            $table->string('rice_code')->unique();
            $table->foreignId('category_id')->constrained('rice_categories')->onDelete('cascade');
            $table->string('rice_name');
            $table->text('description')->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->decimal('price_per_kilo', 10, 2);
            $table->decimal('weight_per_sack', 10, 2)->default(50.00);
            $table->decimal('sack_price', 10, 2)->default(0.00);
            $table->enum('status', ['available', 'out_of_stock'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rice_products');
    }
};
