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
        Schema::create('cart_items', function ($table) {
            $table->id();
            $table->unsignedBigInteger('cart_id');
            $table->string('product_id', 100);
            $table->string('color', 50)->nullable();
            $table->string('size', 20)->nullable();
            $table->integer('qty')->default(1);

            // optional metadata biar gampang render
            $table->string('name')->nullable();
            $table->integer('price')->nullable();
            $table->string('img')->nullable();
            $table->string('href')->nullable();

            $table->timestamps();

            $table->unique(['cart_id', 'product_id', 'color', 'size']);
            $table->foreign('cart_id')->references('id')->on('carts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
