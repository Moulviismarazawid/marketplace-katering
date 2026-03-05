<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_promos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();

            $table->string('title', 120);
            $table->string('type', 20)->default('percent');
            $table->unsignedInteger('value');
            $table->unsignedBigInteger('min_subtotal')->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['merchant_id','is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_promos');
    }
};
