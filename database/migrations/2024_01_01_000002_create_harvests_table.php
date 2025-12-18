<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harvests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained('users')->onDelete('cascade');
            $table->string('product_type');
            $table->decimal('quantity', 10, 2);
            $table->string('unit');
            $table->dateTime('harvest_date');
            $table->string('location');
            $table->text('description')->nullable();
            $table->enum('status', ['ready', 'distributed', 'sold'])->default('ready');
            $table->decimal('price_per_unit', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harvests');
    }
};
