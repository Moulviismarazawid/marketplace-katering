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
        Schema::table('invoices', function (Blueprint $table) {
            $table->timestamp('paid_at')->nullable()->after('status');
            $table->string('paid_method', 30)->nullable()->after('paid_at'); // transfer/cash
            $table->string('paid_reference', 100)->nullable()->after('paid_method'); // no ref/notes
            $table->index(['status','paid_at']);
        });
    }
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['paid_at','paid_method','paid_reference']);
        });
    }
};
