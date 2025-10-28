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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // Product name
            $table->string('code')->unique();            // Barcode / SKU (e.g. P001)
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('unit_id')->constrained()->onDelete('cascade');
            $table->decimal('purchase_price', 10, 2)->default(0);  // Price from supplier
            $table->decimal('sale_price', 10, 2)->default(0);      // Price to customer
            $table->integer('stock')->default(0);        // Current stock quantity
            $table->string('image')->nullable();         // Optional image path
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
