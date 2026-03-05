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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();

            // denormalisasi biar filter cepat
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();

            $table->string('method', 30)->default('transfer'); // transfer/cash
            $table->unsignedBigInteger('amount'); // integer rupiah
            $table->string('status', 20)->default('submitted'); // submitted/approved/rejected

            $table->string('proof_path')->nullable();
            $table->string('payer_name', 120)->nullable();
            $table->string('reference', 100)->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reject_reason')->nullable();

            $table->timestamps();

            $table->index(['invoice_id','status']);
            $table->index(['merchant_id','status']);
            $table->index(['customer_id','status']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
