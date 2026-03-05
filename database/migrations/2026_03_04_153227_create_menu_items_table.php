<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();

            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();

            // rupiah integer (tanpa desimal)
            $table->unsignedBigInteger('price');

            $table->string('category', 80)->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['merchant_id', 'is_active']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};