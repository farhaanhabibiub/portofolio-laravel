<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');

            $table->string('product_id', 100);
            $table->string('color', 50)->nullable();
            $table->string('size', 20)->nullable();

            // Optional metadata biar mirip cart (buat ditampilin)
            $table->string('name')->nullable();
            $table->integer('price')->nullable();
            $table->string('img')->nullable();
            $table->string('href')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'product_id', 'color', 'size']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
