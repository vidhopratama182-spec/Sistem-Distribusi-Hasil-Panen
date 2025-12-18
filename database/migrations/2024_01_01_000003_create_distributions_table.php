<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('harvest_id')->constrained('harvests')->onDelete('cascade');
            $table->foreignId('collector_id')->constrained('users')->onDelete('cascade');
            $table->decimal('quantity_distributed', 10, 2);
            $table->dateTime('distribution_date');
            $table->string('location_pickup');
            $table->string('location_delivery');
            $table->enum('status', ['pending', 'in_transit', 'delivered'])->default('pending');
            $table->text('notes')->nullable();
            $table->decimal('price_per_unit', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
