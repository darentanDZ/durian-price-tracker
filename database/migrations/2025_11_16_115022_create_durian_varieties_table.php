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
        Schema::create('durian_varieties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('chinese_name')->nullable();
            $table->text('description')->nullable();
            $table->json('characteristics')->nullable(); // flavor notes, texture, etc.
            $table->decimal('average_price', 10, 2)->default(0); // calculated field
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('durian_varieties');
    }
};
