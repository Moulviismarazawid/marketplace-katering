<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_no', 32)->unique();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete()->unique();

            $table->dateTime('issued_at');
            $table->date('due_date')->nullable();

            $table->string('status', 20)->default('unpaid'); // unpaid, paid, void

            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('total');

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};