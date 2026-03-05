<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            // boleh nullable agar invoice/order tetap aman walau menu dihapus
            $table->foreignId('menu_item_id')->nullable()->constrained('menu_items')->nullOnDelete();

            // snapshot
            $table->string('menu_name_snapshot', 150);
            $table->unsignedBigInteger('price_snapshot');

            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('line_total');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};